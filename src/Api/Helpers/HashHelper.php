<?php

namespace YG\Payten\Api\Helpers;

final class HashHelper
{
    /**
     * Payten Hash Version 3 için hash üretir.
     *
     * Kurallar:
     * - Tüm parametreler alfabetik sıralanır
     * - "hash" ve "encoding" dahil edilmez
     * - Değerler "|" ile birleştirilir
     * - En sona "|storeKey" eklenir
     * - SHA512 uygulanır ve sonuç base64 encode edilir
     */
    public static function createHash(array $params, string $storeKey): string
    {
        $filtered = self::filterHashParams($params);

        // Parametre isimlerini A-Z sırala (case-insensitive)
        uksort($filtered, 'strcasecmp');

        $values = [];
        foreach ($filtered as $value) {
            $values[] = self::escapeValue((string)($value ?? ''));
        }

        $plainText = implode('|', $values) . '|' . self::escapeValue($storeKey);

        return base64_encode(hash('sha512', $plainText, true));
    }

    /**
     * Gelen hash ile hesaplanan hash eşleşiyor mu kontrol eder.
     */
    public static function verifyHash(array $params, string $storeKey, string $incomingHash): bool
    {
        $calculatedHash = self::createHash($params, $storeKey);

        return hash_equals(trim($calculatedHash), trim($incomingHash));
    }

    /**
     * Hash hesabına dahil edilmeyecek alanları çıkarır.
     */
    private static function filterHashParams(array $params): array
    {
        $result = [];

        foreach ($params as $key => $value) {
            $lowerKey = mb_strtolower((string)$key);

            if ($lowerKey === 'hash' || $lowerKey === 'encoding') {
                continue;
            }

            $result[$key] = $value ?? '';
        }

        return $result;
    }

    /**
     * Dökümana göre:
     * "\" => "\\"
     * "|" => "\|"
     */
    private static function escapeValue(string $value): string
    {
        $value = str_replace('\\', '\\\\', $value);
        $value = str_replace('|', '\|', $value);

        return $value;
    }

    /**
     * Debug için plaintext üretir.
     * Hash uyuşmazlığında çok işine yarar.
     */
    public static function createPlainText(array $params, string $storeKey): string
    {
        $filtered = self::filterHashParams($params);

        uksort($filtered, 'strcasecmp');

        $values = [];
        foreach ($filtered as $value) {
            $values[] = self::escapeValue((string)($value ?? ''));
        }

        return implode('|', $values) . '|' . self::escapeValue($storeKey);
    }
}