<?php
declare(strict_types=1);

namespace App\Validation;

/**
 * Central validator. Controllers build rules as an array and receive
 * either the cleaned data or an error map — never trust client-side
 * validation, every rule runs again on the server.
 *
 * Usage:
 *   $v = Validator::make($request->all(), [
 *       'email' => 'required|email|max:190',
 *       'password' => 'required|min:10',
 *   ]);
 *   if ($v->fails()) { ...$v->errors()... }
 */
final class Validator
{
    /** @var array<string,string> */
    private array $errors = [];

    /** @var array<string,mixed> */
    private array $data = [];

    private function __construct(array $data, array $rules, array $labels = [])
    {
        $this->data = $data;
        foreach ($rules as $field => $ruleSet) {
            $value = $data[$field] ?? null;
            $label = $labels[$field] ?? ucwords(str_replace(['_', '-'], ' ', $field));
            foreach (explode('|', $ruleSet) as $rule) {
                $this->applyRule($field, $label, $value, trim($rule));
            }
        }
    }

    /** @param array<string,mixed> $data */
    public static function make(array $data, array $rules, array $labels = []): self
    {
        return new self($data, $rules, $labels);
    }

    public function fails(): bool
    {
        return $this->errors !== [];
    }

    public function passes(): bool
    {
        return !$this->fails();
    }

    /** @return array<string,string> */
    public function errors(): array
    {
        return $this->errors;
    }

    /** @return array<string,mixed> */
    public function validated(): array
    {
        return $this->data;
    }

    private function addError(string $field, string $message): void
    {
        // Keep the first error per field — cleaner for the UI.
        if (!isset($this->errors[$field])) {
            $this->errors[$field] = $message;
        }
    }

    private function applyRule(string $field, string $label, mixed $value, string $rule): void
    {
        if ($rule === '') {
            return;
        }
        [$name, $arg] = array_pad(explode(':', $rule, 2), 2, null);
        $isPresent = $value !== null && $value !== '' && $value !== false;

        // 'required' runs first; other rules skip empty optional values.
        if ($name !== 'required' && !$isPresent) {
            return;
        }

        switch ($name) {
            case 'required':
                if (!$isPresent || (is_string($value) && trim($value) === '')) {
                    $this->addError($field, "{$label} is required.");
                }
                break;

            case 'email':
                if (!is_string($value) || filter_var(trim($value), FILTER_VALIDATE_EMAIL) === false) {
                    $this->addError($field, 'Please enter a valid email address.');
                }
                break;

            case 'max':
                $max = (int) $arg;
                if (is_string($value) && mb_strlen($value) > $max) {
                    $this->addError($field, "{$label} must not exceed {$max} characters.");
                }
                break;

            case 'min':
                $min = (int) $arg;
                if (is_string($value) && mb_strlen($value) < $min) {
                    $this->addError($field, "{$label} must be at least {$min} characters.");
                }
                break;

            case 'password':
                $this->validatePassword($field, (string) $value);
                break;

            case 'phone':
                if (!preg_match('/^(\+?[0-9][0-9 \-]{6,19})$/', trim((string) $value))) {
                    $this->addError($field, 'Please enter a valid phone number.');
                }
                break;

            case 'url':
                if (filter_var($value, FILTER_VALIDATE_URL) === false) {
                    $this->addError($field, 'Please enter a valid URL.');
                }
                break;

            case 'in':
                $allowed = explode(',', (string) $arg);
                if (!in_array((string) $value, $allowed, true)) {
                    $this->addError($field, "{$label} is invalid.");
                }
                break;

            case 'numeric':
                if (!is_numeric($value)) {
                    $this->addError($field, "{$label} must be a number.");
                }
                break;

            case 'date':
                if (strtotime((string) $value) === false) {
                    $this->addError($field, "{$label} is not a valid date.");
                }
                break;

            case 'accepted':
                if (!in_array($value, ['1', 1, true, 'true', 'on', 'yes'], true)) {
                    $this->addError($field, 'Please confirm this to continue.');
                }
                break;

            case 'confirmed':
                $confirm = $this->data[$field . '_confirmation'] ?? $this->data['password_confirmation'] ?? null;
                if ($confirm === null || (string) $confirm !== (string) $value) {
                    $this->addError($field, 'The passwords do not match.');
                }
                break;

            case 'boolean':
                if (!in_array($value, [0, 1, '0', '1', true, false, 'true', 'false', 'on'], true)) {
                    $this->addError($field, "{$label} is invalid.");
                }
                break;
        }

        if ($name === 'boolean') {
            return;
        }
    }

    private function validatePassword(string $field, string $password): void
    {
        $min = PASSWORD_MIN_LENGTH;
        if (mb_strlen($password) < $min) {
            $this->addError($field, "Password must be at least {$min} characters.");
            return;
        }
        if (!preg_match('/[A-Za-z]/', $password) || !preg_match('/[0-9]/', $password)) {
            $this->addError($field, 'Password must contain letters and numbers.');
            return;
        }
        if (preg_match('/^(password|12345678|qwerty|letmein)/i', $password)) {
            $this->addError($field, 'That password is too common. Please choose another.');
        }
    }
}
