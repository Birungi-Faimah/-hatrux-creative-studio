<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Lightweight form validator.
 */
class Validator
{
    private array $errors = [];
    private array $clean  = [];

    public function __construct(private array $data)
    {
    }

    public function required(string $field, string $label): self
    {
        $value = trim((string) ($this->data[$field] ?? ''));
        if ($value === '') {
            $this->errors[$field] = "{$label} is required.";
        } else {
            $this->clean[$field] = $value;
        }
        return $this;
    }

    public function email(string $field, string $label = 'Email'): self
    {
        $value = trim((string) ($this->data[$field] ?? ''));
        if ($value !== '' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field] = "Please enter a valid {$label} address.";
        }
        return $this;
    }

    public function phone(string $field, string $label = 'Phone number'): self
    {
        $value = trim((string) ($this->data[$field] ?? ''));
        if ($value !== '' && !preg_match('/^[0-9+()\s\-]{7,20}$/', $value)) {
            $this->errors[$field] = "Please enter a valid {$label}.";
        }
        return $this;
    }

    public function minLength(string $field, int $length, string $label): self
    {
        $value = trim((string) ($this->data[$field] ?? ''));
        if ($value !== '' && mb_strlen($value) < $length) {
            $this->errors[$field] = "{$label} must be at least {$length} characters.";
        }
        return $this;
    }

    public function date(string $field, string $label = 'Date'): self
    {
        $value = trim((string) ($this->data[$field] ?? ''));
        if ($value !== '' && !strtotime($value)) {
            $this->errors[$field] = "Please enter a valid {$label}.";
        }
        return $this;
    }

    public function in(string $field, array $allowed, string $label): self
    {
        $value = trim((string) ($this->data[$field] ?? ''));
        if ($value !== '' && !in_array($value, $allowed, true)) {
            $this->errors[$field] = "Please choose a valid {$label}.";
        }
        return $this;
    }

    public function maxLength(string $field, int $length, string $label): self
    {
        $value = trim((string) ($this->data[$field] ?? ''));
        if (mb_strlen($value) > $length) {
            $this->errors[$field] = "{$label} cannot exceed {$length} characters.";
        }
        return $this;
    }

    public function addError(string $field, string $message): self
    {
        $this->errors[$field] = $message;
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

    public function clean(): array
    {
        return $this->clean;
    }
}
