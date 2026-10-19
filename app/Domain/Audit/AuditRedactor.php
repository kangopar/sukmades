<?php

declare(strict_types=1);

namespace App\Domain\Audit;

final class AuditRedactor
{
    /** @var list<string> */
    private const FORBIDDEN = [
        'password', 'password_confirmation', 'current_password', 'token', 'public_token',
        'remember_token', 'nik', 'nik_ciphertext', 'lookup_key', 'secret', 'credential',
        'credentials', 'authorization', 'cookie', 'comment', 'phone', 'telephone',
        'address', 'email', 'full_name', 'receipt',
    ];

    /** @var list<string> */
    private const CHANGES = [
        'status', 'priority', 'from', 'to', 'result', 'permission', 'role', 'territory_id',
        'due_on', 'category', 'assignee_id', 'verifier_id', 'subject_type', 'decision', 'reason',
    ];

    /**
     * @param  array<mixed>  $context
     * @return array<string, mixed>
     */
    public function clean(array $context): array
    {
        $clean = [];
        foreach ($context as $key => $value) {
            if (! is_string($key) || $this->forbidden($key)) {
                continue;
            }
            if ($key === 'before' || $key === 'after') {
                $clean[$key] = $this->changes(is_array($value) ? $value : []);

                continue;
            }
            $clean[$key] = $this->value($value);
        }

        return $clean;
    }

    /**
     * @param  array<mixed>  $changes
     * @return array<string, mixed>
     */
    public function changes(array $changes): array
    {
        $kept = [];
        foreach (self::CHANGES as $key) {
            if (array_key_exists($key, $changes)) {
                $kept[$key] = $this->value($changes[$key]);
            }
        }

        return $kept;
    }

    public function path(string $path): string
    {
        $parts = explode('/', trim($path, '/'));
        $safe = [];
        foreach ($parts as $part) {
            $safe[] = strlen($part) >= 20 && preg_match('/^[A-Za-z0-9_-]+$/', $part) === 1 ? '{token}' : $part;
        }

        return '/'.implode('/', array_filter($safe, fn (string $part) => $part !== ''));
    }

    private function forbidden(string $key): bool
    {
        return in_array(strtolower($key), self::FORBIDDEN, true);
    }

    private function value(mixed $value, int $depth = 0): mixed
    {
        if ($depth > 3) {
            return null;
        }
        if (is_array($value)) {
            $out = [];
            foreach ($value as $key => $item) {
                if (is_string($key) && $this->forbidden($key)) {
                    continue;
                }
                if (! is_string($key) && ! is_int($key)) {
                    continue;
                }
                $out[$key] = $this->value($item, $depth + 1);
            }

            return $out;
        }
        if (is_bool($value) || is_int($value) || $value === null) {
            return $value;
        }
        if (is_float($value)) {
            return $value;
        }
        if (! is_string($value)) {
            return null;
        }

        $text = trim(strip_tags($value));
        $text = preg_replace('/\d{16}/', '[redaksi]', $text) ?? $text;
        if (str_contains($text, '://') || str_contains(strtolower($text), 'token=')) {
            return null;
        }

        return mb_substr($text, 0, 180);
    }
}
