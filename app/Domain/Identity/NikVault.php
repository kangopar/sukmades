<?php

declare(strict_types=1);

namespace App\Domain\Identity;

use Illuminate\Encryption\Encrypter;

final class NikVault
{
    private function __construct(
        private readonly string $cipherKey,
        private readonly string $hmacKey,
    ) {}

    public static function fromConfig(): self
    {
        $cipher = (string) config('identity.nik_cipher_key');
        $hmac = (string) config('identity.lookup_hmac_key');
        $appKey = (string) config('app.key');

        if ($cipher === '' || $hmac === '' || self::same($cipher, $hmac) || self::same($cipher, $appKey) || self::same($hmac, $appKey)) {
            throw new IdentityKeyMissing;
        }

        return new self($cipher, $hmac);
    }

    public function lookupKey(string $nik): string
    {
        return hash_hmac('sha256', $nik, $this->raw($this->hmacKey));
    }

    public function encrypt(string $plaintext): string
    {
        return $this->encrypter()->encryptString($plaintext);
    }

    public function decrypt(string $payload): string
    {
        return $this->encrypter()->decryptString($payload);
    }

    private static function same(string $left, string $right): bool
    {
        return strlen($left) === strlen($right) && hash_equals($left, $right);
    }

    private function encrypter(): Encrypter
    {
        return new Encrypter($this->raw($this->cipherKey), 'AES-256-CBC');
    }

    private function raw(string $key): string
    {
        if (str_starts_with($key, 'base64:')) {
            $decoded = base64_decode(substr($key, 7), true);
            $key = is_string($decoded) ? $decoded : '';
        }

        if (strlen($key) !== 32) {
            throw new IdentityKeyMissing;
        }

        return $key;
    }
}
