<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Small rule-based validator.
 * Rules: required, email, int, digits, min:n, max:n (string length or int value), in:a,b,c, phone, url, slug
 */
final class Validator
{
    private array $errors = [];
    private array $clean = [];

    public function __construct(private readonly array $input) {}

    public static function make(array $input, array $rules, array $labels = []): self
    {
        $v = new self($input);
        foreach ($rules as $field => $ruleString) {
            $v->check($field, explode('|', $ruleString), $labels[$field] ?? ucfirst(str_replace('_', ' ', $field)));
        }
        return $v;
    }

    private function check(string $field, array $rules, string $label): void
    {
        $raw = $this->input[$field] ?? '';
        $value = is_string($raw) ? trim($raw) : '';
        $isInt = in_array('int', $rules, true);

        if ($value === '') {
            if (in_array('required', $rules, true)) {
                $this->errors[$field] = "$label is required.";
            }
            $this->clean[$field] = $isInt ? null : '';
            return;
        }

        foreach ($rules as $rule) {
            [$name, $param] = array_pad(explode(':', $rule, 2), 2, null);
            $error = match ($name) {
                'email' => filter_var($value, FILTER_VALIDATE_EMAIL) ? null : "$label must be a valid email address.",
                'int'   => preg_match('/^-?\d+$/', $value) ? null : "$label must be a whole number.",
                'digits' => ctype_digit($value) ? null : "$label may contain only digits.",
                'phone' => preg_match('/^[0-9+()\-\s]{6,25}$/', $value) ? null : "$label must be a valid phone number.",
                'url'   => filter_var($value, FILTER_VALIDATE_URL) && preg_match('#^https?://#i', $value) ? null : "$label must be a valid URL starting with http(s)://.",
                'slug'  => preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $value) ? null : "$label may contain only lowercase letters, numbers and dashes.",
                'in'    => in_array($value, explode(',', (string) $param), true) ? null : "Please choose a valid $label.",
                'min'   => ($isInt ? (int) $value < (int) $param : mb_strlen($value) < (int) $param)
                    ? ($isInt ? "$label must be at least $param." : "$label must be at least $param characters.") : null,
                'max'   => ($isInt ? (int) $value > (int) $param : mb_strlen($value) > (int) $param)
                    ? ($isInt ? "$label may not be more than $param." : "$label may not be longer than $param characters.") : null,
                default => null,
            };
            if ($error !== null) {
                $this->errors[$field] = $error;
                return;
            }
        }

        $this->clean[$field] = $isInt ? (int) $value : $value;
    }

    public function fails(): bool
    {
        return $this->errors !== [];
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function validated(): array
    {
        return $this->clean;
    }
}
