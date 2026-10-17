<?php

declare(strict_types=1);

namespace App\Domain\Reporting;

final class CsvCell
{
    public static function plain(mixed $value): string
    {
        if ($value === null) {
            return '';
        }

        $text = (string) $value;

        if ($text !== '' && preg_match('/^[=+\-@\t\r]/', $text) === 1) {
            return "'".$text;
        }

        return $text;
    }
}
