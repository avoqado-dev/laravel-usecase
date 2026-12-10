<?php

declare(strict_types=1);

namespace AvoqadoDev\UseCase\Support;

use Illuminate\Support\Str;

final class PayloadRedactor
{
    public const MASK = '********';

    /**
     * @return list<string>
     */
    public static function maskedKeys(): array
    {
        /** @var list<string> $keys */
        $keys = config('usecase.logging.masked_keys', []);

        return $keys;
    }

    /**
     * Replace the values of configured keys (case-insensitive, recursive) with a mask.
     *
     * @param array<array-key, mixed> $data
     *
     * @return array<array-key, mixed>
     */
    public static function redact(array $data): array
    {
        $masked = self::normalizedMaskedKeys();

        return $masked === [] ? $data : self::walk($data, $masked, remove: false);
    }

    /**
     * Remove configured keys (case-insensitive, recursive), e.g. before flashing input.
     *
     * @param array<array-key, mixed> $data
     *
     * @return array<array-key, mixed>
     */
    public static function strip(array $data): array
    {
        $masked = self::normalizedMaskedKeys();

        return $masked === [] ? $data : self::walk($data, $masked, remove: true);
    }

    public static function isMasked(string $key): bool
    {
        return self::matches($key, self::normalizedMaskedKeys());
    }

    /**
     * @return list<string>
     */
    private static function normalizedMaskedKeys(): array
    {
        return array_values(array_map(
            fn (string $key): string => strtolower($key),
            self::maskedKeys(),
        ));
    }

    /**
     * @param array<array-key, mixed> $data
     * @param list<string> $masked
     *
     * @return array<array-key, mixed>
     */
    private static function walk(array $data, array $masked, bool $remove): array
    {
        foreach ($data as $key => $value) {
            if (self::matches((string) $key, $masked)) {
                if ($remove) {
                    unset($data[$key]);
                } else {
                    $data[$key] = self::MASK;
                }
            } elseif (is_array($value)) {
                $data[$key] = self::walk($value, $masked, $remove);
            }
        }

        return $data;
    }

    /**
     * Matches "password", "PASSWORD", "Password" and "currentPassword" (as current_password).
     *
     * @param list<string> $masked
     */
    private static function matches(string $key, array $masked): bool
    {
        return in_array(strtolower($key), $masked, true)
            || in_array(strtolower(Str::snake($key)), $masked, true);
    }
}
