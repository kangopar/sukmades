<?php

declare(strict_types=1);

namespace App\Domain\Feedback;

final class FeedbackText
{
    public static function filled(?string $value): bool
    {
        return self::plain($value) !== '';
    }

    public static function visible(?string $value, int $limit = 0): string
    {
        $text = self::plain($value);

        if ($limit > 0 && mb_strlen($text) > $limit) {
            return mb_substr($text, 0, $limit).'…';
        }

        return $text;
    }

    public static function note(?string $value): ?string
    {
        $text = self::plain($value);

        if ($text === '') {
            return null;
        }

        return mb_substr($text, 0, 2000);
    }

    private static function plain(?string $value): string
    {
        $text = trim(strip_tags(html_entity_decode((string) $value, ENT_QUOTES | ENT_HTML5, 'UTF-8')));
        $text = preg_replace('/\s+/u', ' ', $text) ?? '';

        return trim($text);
    }
}
