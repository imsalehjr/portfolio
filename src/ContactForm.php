<?php

declare(strict_types=1);

final class ContactForm
{
    public const FIELDS = ['name', 'business', 'contact', 'message'];

    public static function clean(array $input): array
    {
        $data = [];
        foreach (self::FIELDS as $field) {
            $value = $input[$field] ?? '';
            $value = is_string($value) ? $value : '';
            $value = str_replace(["\r\n", "\r"], "\n", $value);
            $value = preg_replace('/[^\P{C}\n]/u', '', $value) ?? '';
            $data[$field] = trim($field === 'message' ? $value : preg_replace('/\s+/u', ' ', $value) ?? '');
        }
        return $data;
    }

    public static function validate(array $data): array
    {
        $errors = [];
        $len = static fn (string $v): int => mb_strlen($v, 'UTF-8');

        if ($len($data['name']) < 2) {
            $errors['name'] = 'name_required';
        } elseif ($len($data['name']) > 80) {
            $errors['name'] = 'name_long';
        }

        if ($len($data['business']) > 100) {
            $errors['business'] = 'business_long';
        }

        if ($data['contact'] === '') {
            $errors['contact'] = 'contact_required';
        } elseif (self::contactType($data['contact']) === null) {
            $errors['contact'] = 'contact_invalid';
        }

        if ($len($data['message']) < 10) {
            $errors['message'] = 'message_short';
        } elseif ($len($data['message']) > 2000) {
            $errors['message'] = 'message_long';
        }

        return $errors;
    }

    public static function contactType(string $value): ?string
    {
        if (str_contains($value, '@')) {
            return (strlen($value) <= 254 && filter_var($value, FILTER_VALIDATE_EMAIL) !== false) ? 'email' : null;
        }
        $digits = preg_replace('/[\s\-().]/', '', $value) ?? '';
        if (preg_match('/^(\+|00)[1-9]\d{7,14}$/', $digits) || preg_match('/^0[1-9]\d{8}$/', $digits)) {
            return 'phone';
        }
        return null;
    }
}
