<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Validate dữ liệu form phía server, trả về mảng lỗi theo tên field.
 */
final class Validator
{
    /** @var array<string,string> */
    private array $errors = [];

    public function __construct(private array $data)
    {
    }

    public function required(string $field, string $label): self
    {
        $value = trim((string) ($this->data[$field] ?? ''));

        if ($value === '') {
            $this->errors[$field] ??= "Vui lòng nhập {$label}.";
        }

        return $this;
    }

    public function maxLength(string $field, int $max, string $label): self
    {
        $value = trim((string) ($this->data[$field] ?? ''));

        if ($value !== '' && mb_strlen($value) > $max) {
            $this->errors[$field] ??= "{$label} không được vượt quá {$max} ký tự.";
        }

        return $this;
    }

    public function in(string $field, array $allowed, string $label): self
    {
        $value = $this->data[$field] ?? null;

        if (!in_array($value, $allowed, true)) {
            $this->errors[$field] ??= "{$label} không hợp lệ.";
        }

        return $this;
    }

    public function integer(string $field, int $min, int $max, string $label): self
    {
        $value = $this->data[$field] ?? null;

        if (!is_numeric($value) || (int) $value < $min || (int) $value > $max) {
            $this->errors[$field] ??= "{$label} phải là số từ {$min} đến {$max}.";
        }

        return $this;
    }

    /** Thêm lỗi thủ công cho một field. */
    public function addError(string $field, string $message): self
    {
        $this->errors[$field] ??= $message;

        return $this;
    }

    public function fails(): bool
    {
        return $this->errors !== [];
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function firstError(): ?string
    {
        return $this->errors ? reset($this->errors) : null;
    }
}
