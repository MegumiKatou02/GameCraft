/**
 * JS tối giản cho GameCraft.
 *
 * Hành vi chính (lọc, phân trang, lưu form) chạy phía server qua POST + redirect.
 * File này chỉ lo những tương tác không cần round-trip:
 * - Hiện / ẩn mật khẩu
 * - Mở / đóng hộp thoại xác nhận
 * - Popup chọn vật phẩm có ô tìm kiếm tức thì
 * - Bảng nguyên liệu công thức: thêm / xóa dòng
 */
(function () {
  'use strict';

  // ----- Sidebar quản trị: nhấn logo / tên GameCraft để thu gọn hoặc mở rộng -----
  // Trạng thái nằm ở data-collapsed trên <aside>; CSS (app.css) lo toàn bộ
  // bề rộng và căn chỉnh. Nhớ lựa chọn qua localStorage để giữ nguyên khi
  // chuyển trang, nhưng luôn chạy được nếu storage bị chặn.
  (function () {
    var sidebar = document.getElementById('admin-sidebar');
    var toggle = document.getElementById('sidebar-toggle');
    if (!sidebar || !toggle) return;

    var KEY = 'gamecraft:admin-sidebar-collapsed';

    function readSaved() {
      try {
        return window.localStorage.getItem(KEY) === 'true';
      } catch (err) {
        return false;
      }
    }

    function save(collapsed) {
      try {
        window.localStorage.setItem(KEY, collapsed ? 'true' : 'false');
      } catch (err) {
        // Không lưu được thì thôi, chỉ mất phần nhớ trạng thái.
      }
    }

    function apply(collapsed, persist) {
      // Gỡ lớp "đặt trước" của head.php, nếu không nó luôn thắng CSS và giữ
      // sidebar ở bề rộng thu gọn kể cả khi người dùng bấm mở rộng.
      document.documentElement.classList.remove('sidebar-collapsed-pending');
      sidebar.setAttribute('data-collapsed', collapsed ? 'true' : 'false');
      toggle.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
      if (persist) save(collapsed);
    }

    // Áp trạng thái đã lưu trước khi người dùng thấy trang.
    apply(readSaved(), false);

    toggle.addEventListener('click', function () {
      apply(sidebar.getAttribute('data-collapsed') !== 'true', true);
    });
  })();

  // ----- Hiện / ẩn mật khẩu -----
  document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var input = btn.parentElement.querySelector('input');
      if (!input) return;
      var showing = input.type === 'text';
      input.type = showing ? 'password' : 'text';
      var icon = btn.querySelector('.material-symbols-outlined');
      if (icon) icon.textContent = showing ? 'visibility' : 'visibility_off';
      btn.setAttribute('aria-label', showing ? 'Hiện mật khẩu' : 'Ẩn mật khẩu');
    });
  });

  // ----- Hộp thoại -----
  document.querySelectorAll('[data-dialog-open]').forEach(function (trigger) {
    trigger.addEventListener('click', function () {
      var dialog = document.getElementById(trigger.dataset.dialogOpen);
      if (!dialog) return;
      dialog.hidden = false;
      var focusable = dialog.querySelector('input, select, textarea, button');
      if (focusable) focusable.focus();
    });
  });

  function closeDialog(el) {
    var dialog = el.closest('[role="dialog"]');
    if (dialog) dialog.hidden = true;
  }

  document.querySelectorAll('[data-dialog-close]').forEach(function (btn) {
    btn.addEventListener('click', function () { closeDialog(btn); });
  });

  document.addEventListener('keydown', function (e) {
    if (e.key !== 'Escape') return;
    document.querySelectorAll('[role="dialog"]:not([hidden])').forEach(function (dialog) {
      dialog.hidden = true;
    });
  });

  // ----- Popup chọn vật phẩm -----
  document.querySelectorAll('[data-item-picker]').forEach(function (picker) {
    var search = picker.querySelector('[data-picker-search]');
    var category = picker.querySelector('[data-picker-category]');
    var buttons = Array.prototype.slice.call(picker.querySelectorAll('[data-item]'));

    function applyFilter() {
      var q = ((search && search.value) || '').toLowerCase().trim();
      var cat = (category && category.value) || '';

      buttons.forEach(function (btn) {
        var matchesName = !q || (btn.dataset.item || '').toLowerCase().indexOf(q) !== -1;
        var matchesCat = !cat || btn.dataset.cat === cat;
        btn.hidden = !(matchesName && matchesCat);
      });
    }

    if (search) search.addEventListener('input', applyFilter);
    if (category) category.addEventListener('change', applyFilter);

    buttons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        // Chế độ chọn ảnh: chỉ ghi tên tệp, không ghi ma_vp.
        var fileField = picker.dataset.fileTarget ? document.querySelector(picker.dataset.fileTarget) : null;

        if (fileField) {
          fileField.value = btn.dataset.file;
          var nameOut = picker.dataset.fileNameTarget ? document.querySelector(picker.dataset.fileNameTarget) : null;
          if (nameOut) nameOut.textContent = btn.dataset.file;

          // Chọn sprite từ thư viện thì bỏ ảnh vừa kéo thả (thao tác sau thắng).
          var uploadForm = document.querySelector('[data-image-upload]');
          if (uploadForm) {
            var fileInput = uploadForm.querySelector('[data-upload-input]');
            if (fileInput) fileInput.value = '';

            var uploadHidden = uploadForm.querySelector('#item-image-value');
            if (uploadHidden) uploadHidden.dataset.original = btn.dataset.file;

            var uploadPreview = uploadForm.querySelector('#item-image-preview');
            if (uploadPreview && uploadPreview.dataset.objectUrl) {
              URL.revokeObjectURL(uploadPreview.dataset.objectUrl);
              delete uploadPreview.dataset.objectUrl;
            }

            var uploadError = uploadForm.querySelector('[data-upload-error]');
            if (uploadError) { uploadError.textContent = ''; uploadError.hidden = true; }
          }
        } else {
          var field = document.querySelector(picker.dataset.target);
          if (field) {
            field.value = btn.dataset.id;
            field.dispatchEvent(new Event('change', { bubbles: true }));
          }

          var label = picker.dataset.labelTarget ? document.querySelector(picker.dataset.labelTarget) : null;
          if (label) {
            var text = label.querySelector('[data-label-text]') || label;
            text.textContent = btn.dataset.item;
          }
        }

        var preview = picker.dataset.previewTarget ? document.querySelector(picker.dataset.previewTarget) : null;
        if (preview && btn.dataset.file) {
          if (preview.dataset.objectUrl) {
            URL.revokeObjectURL(preview.dataset.objectUrl);
            delete preview.dataset.objectUrl;
          }
          preview.src = '/assets/img/items/' + btn.dataset.file;
          preview.hidden = false;
        }

        closeDialog(picker);
      });
    });
  });

  // ----- Ảnh vật phẩm: kéo thả / chọn tệp -----
  document.querySelectorAll('[data-image-upload]').forEach(function (form) {
    var zone = form.querySelector('[data-dropzone]');
    var input = form.querySelector('[data-upload-input]');
    var pick = form.querySelector('[data-upload-pick]');
    var preview = form.querySelector('#item-image-preview');
    var nameOut = form.querySelector('#item-image-name');
    var hidden = form.querySelector('#item-image-value');
    var errorOut = form.querySelector('[data-upload-error]');
    if (!zone || !input) return;

    var accept = ['image/png', 'image/jpeg', 'image/webp'];
    var maxBytes = 4 * 1024 * 1024;
    var dragDepth = 0;

    function showError(message) {
      if (!errorOut) return;
      errorOut.textContent = message || '';
      errorOut.hidden = !message;
    }

    function formatSize(bytes) {
      return bytes >= 1024 * 1024
        ? Math.round(bytes / (1024 * 1024)) + 'MB'
        : Math.round(bytes / 1024) + 'KB';
    }

    // Trả form về trạng thái ban đầu (ảnh cũ / ảnh đã chọn trong thư viện).
    function resetSelection() {
      input.value = '';
      showError('');
      if (hidden) hidden.value = hidden.dataset.original || '';
      var fallbackName = hidden && hidden.value ? hidden.value : '(chưa chọn)';
      if (nameOut) nameOut.textContent = fallbackName;
      if (preview) preview.src = hidden && hidden.value
        ? '/assets/img/items/' + hidden.value
        : '/assets/img/items/crafting_table.png';
    }

    function setFile(file) {
      if (!file) return;

      if (accept.indexOf(file.type) === -1) {
        showError('Chỉ chấp nhận ảnh PNG, JPG hoặc WEBP.');
        return;
      }

      if (file.size > maxBytes) {
        showError('Ảnh vượt quá dung lượng cho phép (' + formatSize(maxBytes) + ').');
        return;
      }

      showError('');

      // Gán tệp vào input file để gửi cùng form; ảnh chọn sẵn trong thư viện bị bỏ.
      try {
        var transfer = new DataTransfer();
        transfer.items.add(file);
        input.files = transfer.files;
      } catch (err) {
        // Trình duyệt cũ không hỗ trợ DataTransfer: vẫn xem trước được, nhưng
        // phải bấm lại qua nút chọn tệp để gửi đi.
      }

      if (hidden) hidden.value = '';
      if (nameOut) nameOut.textContent = file.name + ' (sẽ được tải lên khi lưu)';

      if (preview) {
        var previous = preview.dataset.objectUrl;
        if (previous) URL.revokeObjectURL(previous);
        var url = URL.createObjectURL(file);
        preview.dataset.objectUrl = url;
        preview.src = url;
      }
    }

    // Giữ giá trị ảnh ban đầu để có thể khôi phục khi người dùng hủy tệp.
    if (hidden) hidden.dataset.original = hidden.value;

    if (pick) {
      pick.addEventListener('click', function () { input.click(); });
    }

    input.addEventListener('change', function () {
      if (input.files && input.files.length > 0) {
        setFile(input.files[0]);
      } else {
        resetSelection();
      }
    });

    // Kéo thả
    ['dragenter', 'dragover'].forEach(function (eventName) {
      zone.addEventListener(eventName, function (e) {
        e.preventDefault();
        e.stopPropagation();
        if (eventName === 'dragenter') dragDepth++;
        zone.classList.add('border-emerald-action', 'bg-emerald-tint', 'border-solid');
      });
    });

    ['dragleave', 'drop'].forEach(function (eventName) {
      zone.addEventListener(eventName, function (e) {
        e.preventDefault();
        e.stopPropagation();
        if (eventName === 'dragleave') {
          dragDepth = Math.max(0, dragDepth - 1);
          if (dragDepth > 0) return;
        } else {
          dragDepth = 0;
        }
        zone.classList.remove('border-emerald-action', 'bg-emerald-tint', 'border-solid');
      });
    });

    zone.addEventListener('drop', function (e) {
      var files = e.dataTransfer && e.dataTransfer.files;
      if (files && files.length > 0) {
        setFile(files[0]);
      }
    });

    // Chặn trình duyệt mở ảnh khi thả nhầm ra ngoài vùng thả.
    ['dragover', 'drop'].forEach(function (eventName) {
      document.addEventListener(eventName, function (e) {
        if (!zone.contains(e.target)) e.preventDefault();
      });
    });
  });

  // ----- Phân trang: thanh nổi cùng vị trí/bề rộng với bản dưới danh sách -----
  (function () {
    var inlineNav = document.querySelector('[data-pagination-inline]');
    var fixedNav = document.querySelector('[data-pagination-fixed]');
    if (!inlineNav || !fixedNav) return;

    // Hiện / ẩn thanh nổi. Bản inline vào tầm nhìn => thanh nổi ẩn đi để
    // không đè lên footer.
    function setShown(shown) {
      fixedNav.setAttribute('aria-hidden', shown ? 'false' : 'true');
      fixedNav.style.opacity = shown ? '1' : '0';
      fixedNav.style.pointerEvents = shown ? '' : 'none';
      fixedNav.style.visibility = shown ? '' : 'hidden';
    }

    function inlineInView() {
      var rect = inlineNav.getBoundingClientRect();
      return rect.top < window.innerHeight && rect.bottom > 0;
    }

    // Đo trực tiếp bản inline để thanh nổi có đúng bề rộng cuối cùng ngay từ đầu,
    // đúng ở mọi kích thước màn hình (kể cả layout admin có sidebar).
    // Thanh nổi được render với style="visibility:hidden" nên không bị nháy
    // một khung hình với bề rộng sai trước khi đo xong.
    function alignFixed() {
      var rect = inlineNav.getBoundingClientRect();
      if (rect.width <= 0) return;
      fixedNav.style.left = Math.round(rect.left) + 'px';
      fixedNav.style.width = Math.round(rect.width) + 'px';
      fixedNav.style.right = 'auto';
      fixedNav.style.maxWidth = 'none';
      setShown(!inlineInView());
    }

    // Ở trang admin, việc thu gọn / mở rộng sidebar làm mép trái của bản
    // inline dịch chuyển, nhưng bề rộng của nó bị chặn bởi max-w-6xl nên
    // ResizeObserver có thể không bắn lần nào giữa transition — thanh nổi sẽ
    // kẹt lệch. Vì vậy theo dõi thêm chính sidebar và cập nhật biến bù bề
    // rộng mà CSS của thanh nổi dùng (xem .admin-pager-fixed trong app.css).
    var sidebar = document.getElementById('admin-sidebar');

    function syncSidebarOffset() {
      if (!sidebar) return;
      fixedNav.style.setProperty('--admin-sidebar-offset', sidebar.getBoundingClientRect().width + 'px');
    }

    alignFixed();
    window.addEventListener('resize', alignFixed);
    window.addEventListener('load', alignFixed);
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(alignFixed);

    if (typeof ResizeObserver !== 'undefined') {
      new ResizeObserver(function () {
        syncSidebarOffset();
        alignFixed();
      }).observe(inlineNav);

      if (sidebar) {
        new ResizeObserver(function () {
          syncSidebarOffset();
          alignFixed();
        }).observe(sidebar);
      }
    } else {
      syncSidebarOffset();
    }

    // Sidebar co giãn bằng CSS transition. ResizeObserver bắn không đều giữa
    // các khung hình nên chạy thêm theo animation frame trong lúc chuyển để
    // thanh nổi bám sát mép trái vùng nội dung.
    if (sidebar) {
      var running = false;
      var follow = function () {
        if (running) return;
        running = true;
        var start = performance.now();
        var step = function (now) {
          syncSidebarOffset();
          alignFixed();
          if (now - start < 320) {
            requestAnimationFrame(step);
          } else {
            running = false;
          }
        };
        requestAnimationFrame(step);
      };
      sidebar.addEventListener('transitionrun', follow);
      sidebar.addEventListener('transitionend', follow);
    }

    if (typeof IntersectionObserver === 'undefined') return;

    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        setShown(!entry.isIntersecting);
      });
    }, { rootMargin: '0px 0px -8px 0px', threshold: 0 });

    observer.observe(inlineNav);
  })();

  // ----- Ô "…" trong phân trang: nhập số trang để chuyển thẳng tới -----
  // Form GET tự gửi được kể cả khi JS lỗi; đây chỉ là lớp làm sạch nhập liệu
  // (server vẫn kẹp số trang về khoảng 1..tổng số trang).
  document.querySelectorAll('[data-page-jump]').forEach(function (input) {
    input.addEventListener('input', function () {
      var digits = input.value.replace(/[^0-9]/g, '');
      if (digits !== input.value) input.value = digits;
    });

    input.addEventListener('keydown', function (e) {
      if (e.key !== 'Enter') return;
      if (!parseInt(input.value, 10)) {
        e.preventDefault();
        input.value = '';
      }
    });
  });

  // ----- Dropdown tùy biến -----
  // <select data-select> được thay giao diện bằng button + listbox để danh sách
  // xổ xuống dùng đúng bảng màu của site (trình duyệt không cho style popup
  // native). Select gốc vẫn nằm trong form và giữ name/value nên việc gửi
  // form, các listener 'change' sẵn có hoạt động y như trước.
  (function () {
    var uid = 0;
    var CHEVRON = '<svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4.5 7.75 10 13.25l5.5-5.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>';
    var CHECK = '<svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4.5 10.5l3.5 3.5 7.5-8" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>';

    function cleanLabel(text) {
      return (text || '').replace(/\s+/g, ' ').trim();
    }

    function enhance(select) {
      if (select.dataset.enhanced === 'true') return;
      var options = Array.prototype.map.call(select.options, function (opt) {
        return {
          label: cleanLabel(opt.textContent),
          icon: opt.dataset.icon || '',
          rarity: opt.dataset.rarity || '',
          disabled: opt.disabled
        };
      });
      if (options.length === 0) return;
      var hasRarity = options.some(function (opt) { return opt.rarity !== ''; });
      select.dataset.enhanced = 'true';

      // Bọc select gốc để khung mới chiếm đúng ô lưới của select cũ.
      var wrapper = document.createElement('div');
      wrapper.className = 'gc-select';
      select.parentNode.insertBefore(wrapper, select);

      // Lấy lại padding / bo góc / cỡ chữ của select cũ để khung mới cao bằng
      // nhau ở mọi biến thể (py-2 ở trang quản trị, py-2.5 ở trang công khai).
      var computed = window.getComputedStyle(select);
      var trigger = document.createElement('button');
      trigger.type = 'button';
      trigger.className = 'gc-select__trigger';
      trigger.setAttribute('role', 'combobox');
      trigger.setAttribute('aria-haspopup', 'listbox');
      trigger.setAttribute('aria-expanded', 'false');
      trigger.style.paddingTop = computed.paddingTop;
      trigger.style.paddingBottom = computed.paddingBottom;
      trigger.style.paddingLeft = computed.paddingLeft;
      trigger.style.paddingRight = computed.paddingRight;
      trigger.style.fontSize = computed.fontSize;
      trigger.style.lineHeight = computed.lineHeight;
      trigger.style.borderRadius = computed.borderRadius;

      // Chấm màu độ hiếm trong trigger, ẩn khi lựa chọn không có độ hiếm.
      var triggerDot = null;
      if (hasRarity) {
        triggerDot = document.createElement('span');
        triggerDot.className = 'gc-select__dot';
        triggerDot.setAttribute('aria-hidden', 'true');
        triggerDot.hidden = true;
        trigger.appendChild(triggerDot);
      }

      var valueSpan = document.createElement('span');
      valueSpan.className = 'gc-select__value';
      trigger.appendChild(valueSpan);

      var triggerIcon = document.createElement('img');
      triggerIcon.className = 'gc-select__icon';
      triggerIcon.alt = '';
      triggerIcon.setAttribute('aria-hidden', 'true');
      triggerIcon.hidden = true;
      trigger.appendChild(triggerIcon);

      var chevron = document.createElement('span');
      chevron.className = 'gc-select__chevron';
      chevron.innerHTML = CHEVRON;
      trigger.appendChild(chevron);

      // Gắn nhãn cho trình đọc màn hình và chuyển focus từ label sang khung mới.
      var label = select.id ? document.querySelector('label[for="' + select.id + '"]') : null;
      if (label) {
        trigger.setAttribute('aria-label', cleanLabel(label.textContent));
        label.addEventListener('click', function (e) {
          e.preventDefault();
          trigger.focus();
        });
      }

      var menuId = 'gc-select-menu-' + (++uid);
      var menu = document.createElement('ul');
      menu.className = 'gc-select__menu thin-scroll';
      menu.id = menuId;
      menu.setAttribute('role', 'listbox');
      trigger.setAttribute('aria-controls', menuId);

      var optionEls = options.map(function (opt, index) {
        var li = document.createElement('li');
        li.className = 'gc-select__option';
        li.id = menuId + '-option-' + index;
        li.setAttribute('role', 'option');
        li.setAttribute('aria-selected', 'false');
        if (opt.disabled) li.setAttribute('aria-disabled', 'true');

        // Chấm màu độ hiếm đặt trước nhãn. Chỉ select có độ hiếm mới dựng
        // chấm; dòng "Tất cả" vẫn giữ chỗ để nhãn mọi dòng thẳng hàng.
        if (hasRarity) {
          var dot = document.createElement('span');
          dot.className = 'gc-select__dot';
          if (opt.rarity) {
            dot.classList.add('gc-select__dot--' + opt.rarity);
          } else {
            dot.classList.add('gc-select__dot--none');
          }
          dot.setAttribute('aria-hidden', 'true');
          li.appendChild(dot);
        }

        var text = document.createElement('span');
        text.className = 'gc-select__option-label';
        text.textContent = opt.label;
        li.appendChild(text);

        var check = document.createElement('span');
        check.className = 'gc-select__check';
        check.innerHTML = CHECK;
        li.appendChild(check);

        // Logo loại vật phẩm nằm sát mép phải của option.
        if (opt.icon) {
          var icon = document.createElement('img');
          icon.className = 'gc-select__icon';
          icon.src = opt.icon;
          icon.alt = '';
          icon.setAttribute('aria-hidden', 'true');
          icon.loading = 'lazy';
          li.appendChild(icon);
        }

        li.addEventListener('click', function () {
          choose(index);
        });

        menu.appendChild(li);
        return li;
      });

      wrapper.appendChild(select);
      wrapper.appendChild(trigger);
      wrapper.appendChild(menu);

      // select gốc chỉ còn nhiệm vụ mang dữ liệu đi gửi form.
      select.classList.add('gc-select__native');
      select.tabIndex = -1;
      select.setAttribute('aria-hidden', 'true');

      var isOpen = false;
      var activeIndex = 0;
      var typed = '';
      var typedTimer = null;

      function activeOptionLabel() {
        var opt = select.options[select.selectedIndex];
        return opt ? cleanLabel(opt.textContent) : '';
      }

      function syncSelection() {
        optionEls.forEach(function (el, index) {
          el.setAttribute('aria-selected', index === select.selectedIndex ? 'true' : 'false');
        });
        valueSpan.textContent = activeOptionLabel();

        // Icon / chấm màu trong trigger đi theo lựa chọn hiện tại.
        var current = select.options[select.selectedIndex];
        var icon = current && current.dataset ? (current.dataset.icon || '') : '';
        if (icon) {
          triggerIcon.src = icon;
          triggerIcon.hidden = false;
        } else {
          triggerIcon.removeAttribute('src');
          triggerIcon.hidden = true;
        }

        var rarity = current && current.dataset ? (current.dataset.rarity || '') : '';
        if (triggerDot) {
          triggerDot.className = 'gc-select__dot';
          if (rarity) {
            triggerDot.classList.add('gc-select__dot--' + rarity);
            triggerDot.hidden = false;
          } else {
            triggerDot.hidden = true;
          }
        }
      }

      function setActive(index) {
        if (index < 0) index = optionEls.length - 1;
        if (index >= optionEls.length) index = 0;
        if (optionEls[activeIndex]) optionEls[activeIndex].classList.remove('is-active');
        activeIndex = index;
        var el = optionEls[activeIndex];
        if (!el) return;
        el.classList.add('is-active');
        trigger.setAttribute('aria-activedescendant', el.id);
        el.scrollIntoView({ block: 'nearest' });
      }

      function openMenu() {
        if (isOpen) return;
        isOpen = true;
        wrapper.classList.add('is-open');
        trigger.setAttribute('aria-expanded', 'true');
        setActive(select.selectedIndex >= 0 ? select.selectedIndex : 0);

        // Đo sau khi menu đã hiện để chọn hướng mở.
        var rect = wrapper.getBoundingClientRect();
        var menuHeight = menu.getBoundingClientRect().height;
        if (rect.bottom + 6 + menuHeight > window.innerHeight && rect.top > menuHeight + 6) {
          wrapper.classList.add('gc-select--up');
        }
      }

      function closeMenu(refocus) {
        if (!isOpen) return;
        isOpen = false;
        wrapper.classList.remove('is-open');
        wrapper.classList.remove('gc-select--up');
        trigger.setAttribute('aria-expanded', 'false');
        trigger.removeAttribute('aria-activedescendant');
        if (optionEls[activeIndex]) optionEls[activeIndex].classList.remove('is-active');
        if (refocus) trigger.focus();
      }

      function choose(index) {
        if (!options[index] || options[index].disabled) return;
        if (select.selectedIndex !== index) {
          select.selectedIndex = index;
          select.dispatchEvent(new Event('change', { bubbles: true }));
        }
        syncSelection();
        closeMenu(true);
      }

      trigger.addEventListener('click', function () {
        if (isOpen) {
          closeMenu(true);
        } else {
          openMenu();
        }
      });

      trigger.addEventListener('keydown', function (e) {
        if (e.key === 'ArrowDown') {
          e.preventDefault();
          if (!isOpen) openMenu(); else setActive(activeIndex + 1);
        } else if (e.key === 'ArrowUp') {
          e.preventDefault();
          if (!isOpen) openMenu(); else setActive(activeIndex - 1);
        } else if (e.key === 'Home') {
          if (!isOpen) return;
          e.preventDefault();
          setActive(0);
        } else if (e.key === 'End') {
          if (!isOpen) return;
          e.preventDefault();
          setActive(optionEls.length - 1);
        } else if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          if (!isOpen) openMenu(); else choose(activeIndex);
        } else if (e.key === 'Escape') {
          if (!isOpen) return;
          e.preventDefault();
          closeMenu(true);
        } else if (e.key === 'Tab') {
          closeMenu(false);
        } else if (e.key.length === 1 && !e.ctrlKey && !e.metaKey && !e.altKey) {
          // Gõ chữ để nhảy nhanh tới lựa chọn bắt đầu bằng chữ đó.
          e.preventDefault();
          if (!isOpen) openMenu();
          typed += e.key.toLowerCase();
          window.clearTimeout(typedTimer);
          typedTimer = window.setTimeout(function () { typed = ''; }, 500);
          for (var step = 1; step <= options.length; step++) {
            var index = (activeIndex + step) % options.length;
            if (!options[index].disabled && options[index].label.toLowerCase().indexOf(typed) === 0) {
              setActive(index);
              return;
            }
          }
        }
      });

      document.addEventListener('click', function (e) {
        if (isOpen && !wrapper.contains(e.target)) closeMenu(false);
      });

      window.addEventListener('resize', function () {
        closeMenu(false);
      });

      // Đồng bộ nếu giá trị select bị đổi từ nơi khác (ví dụ reset form).
      select.addEventListener('change', syncSelection);

      syncSelection();
    }

    document.querySelectorAll('select[data-select]').forEach(enhance);
  })();

  // ----- Bảng nguyên liệu: thêm / xóa dòng (form cũ) -----
  // Form công thức mới dùng bàn chế tạo 3x3 tự quản lý trong views/admin/recipes/form.php,
  // nên khối này chỉ còn tác dụng với markup kiểu bảng cũ (nếu xuất hiện).
  var ingredientBody = document.querySelector('[data-ingredient-rows]');
  if (ingredientBody) {
    var addButton = document.querySelector('[data-add-ingredient]');
    var template = document.getElementById('ingredient-row-template');

    if (addButton && template) {
      addButton.addEventListener('click', function () {
        var clone = template.content.cloneNode(true);
        ingredientBody.appendChild(clone);
      });
    }

    ingredientBody.addEventListener('click', function (e) {
      var removeBtn = e.target.closest('[data-remove-ingredient]');
      if (!removeBtn) return;
      var row = removeBtn.closest('tr');
      if (row && ingredientBody.querySelectorAll('tr').length > 1) {
        row.remove();
      }
    });
  }
})();
