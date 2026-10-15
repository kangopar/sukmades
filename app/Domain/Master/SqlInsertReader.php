<?php

declare(strict_types=1);

namespace App\Domain\Master;

use RuntimeException;

final class SqlInsertReader
{
    /**
     * @return list<list<string|null>>
     */
    public static function rows(string $contents, string $table): array
    {
        $rows = [];
        $needle = 'INSERT INTO `'.$table.'`';
        $offset = 0;
        $length = strlen($contents);

        while (($position = strpos($contents, $needle, $offset)) !== false) {
            $values = strpos($contents, 'VALUES', $position);
            $cursor = $values === false ? $length : strpos($contents, '(', $values);

            if ($cursor === false) {
                break;
            }

            while ($cursor < $length) {
                $character = $contents[$cursor];

                if ($character === '(') {
                    [$tuple, $cursor] = self::tuple($contents, $cursor);
                    $rows[] = $tuple;

                    continue;
                }

                if ($character === ';') {
                    break;
                }

                $cursor++;
            }

            $offset = $cursor;
        }

        return $rows;
    }

    /**
     * @return array{0: list<string|null>, 1: int}
     */
    private static function tuple(string $sql, int $open): array
    {
        $cursor = $open + 1;
        $length = strlen($sql);
        $fields = [];
        $buffer = '';
        $quoted = false;
        $escaped = false;

        while ($cursor < $length) {
            $character = $sql[$cursor];

            if ($quoted) {
                if ($escaped) {
                    $buffer .= $character;
                    $escaped = false;
                } elseif ($character === '\\') {
                    $escaped = true;
                } elseif ($character === "'") {
                    $quoted = false;
                } else {
                    $buffer .= $character;
                }

                $cursor++;

                continue;
            }

            if ($character === "'") {
                $quoted = true;
                $cursor++;

                continue;
            }

            if ($character === ',') {
                $fields[] = self::field($buffer);
                $buffer = '';
                $cursor++;

                continue;
            }

            if ($character === ')') {
                $fields[] = self::field($buffer);

                return [$fields, $cursor + 1];
            }

            $buffer .= $character;
            $cursor++;
        }

        throw new RuntimeException('Baris SQL master terputus.');
    }

    private static function field(string $buffer): ?string
    {
        $buffer = trim($buffer);

        if (strcasecmp($buffer, 'NULL') === 0 || $buffer === '') {
            return null;
        }

        return $buffer;
    }
}
