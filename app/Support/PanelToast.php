<?php

namespace App\Support;

use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

final class PanelToast
{
    public static function success(string $message): void
    {
        self::send('success', $message);
    }

    public static function warning(string $message): void
    {
        self::send('warning', $message);
    }

    public static function danger(string $message): void
    {
        self::send('danger', $message);
    }

    public static function error(string $message): void
    {
        self::send('error', $message);
    }

    public static function reject(string $field, string $message): never
    {
        self::warning($message);

        throw ValidationException::withMessages([$field => $message]);
    }

    private static function send(string $type, string $message): void
    {
        Inertia::flash('toast', [
            'type' => $type,
            'message' => $message,
        ]);
    }
}
