<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Auth;
use App\Core\Session;

final class LoginController extends Controller
{
    public function showLogin(): void
    {
        if (Auth::check()) {
            $this->redirect('/admin');
        }

        $this->render('auth/login', [
            'title' => 'Đăng nhập quản trị',
        ], 'layouts/guest');
    }

    public function login(): void
    {
        $this->guardCsrf();

        $username = $this->input('ten_dang_nhap');
        $password = (string) ($_POST['mat_khau'] ?? '');

        if ($username === '' || $password === '') {
            $this->flashError('Vui lòng nhập tên đăng nhập và mật khẩu.');
            $this->withErrors([], ['ten_dang_nhap' => $username]);
            $this->redirect('/admin/login');
        }

        if (!Auth::attempt($username, $password)) {
            $this->flashError('Thông tin đăng nhập không chính xác hoặc tài khoản đã bị khóa.');
            $this->withErrors([], ['ten_dang_nhap' => $username]);
            $this->redirect('/admin/login');
        }

        Session::forget('_old');
        $this->flashSuccess('Đăng nhập thành công. Chào mừng trở lại!');
        $this->redirect('/admin/items');
    }

    public function logout(): void
    {
        $this->guardCsrf();
        Auth::logout();
        $this->flashSuccess('Bạn đã đăng xuất.');
        $this->redirect('/admin/login');
    }
}
