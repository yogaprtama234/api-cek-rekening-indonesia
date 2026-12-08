<?php

namespace CekRekening;

use RuntimeException;

/**
 * Official PHP SDK for CekRekening.cloud REST API
 * Docs: https://cekrekening.cloud/docs
 */
class Client
{
    private string $apiKey;
    private string $baseUrl;
    private int $timeout;

    public function __construct(string $apiKey, string $baseUrl = 'https://cekrekening.cloud/api', int $timeout = 30)
    {
        $apiKey = trim($apiKey);
        if ($apiKey === '') {
            throw new RuntimeException('CekRekening\Client requires a valid X-API-KEY.');
        }
        $this->apiKey = $apiKey;
        $this->baseUrl = rtrim($baseUrl, '/');
        $this->timeout = $timeout;
    }

    /**
     * @param array<string, mixed> $payload
     * @return array<string, mixed>
     */
    public function check(array $payload): array
    {
        $ch = curl_init($this->baseUrl . '/check.php');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'X-API-KEY: ' . $this->apiKey,
            ],
            CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        ]);
        $raw = curl_exec($ch);
        $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err = curl_error($ch);
        curl_close($ch);

        if ($raw === false || $raw === '') {
            throw new RuntimeException('Request failed: ' . ($err ?: 'empty response'));
        }
        $decoded = json_decode((string)$raw, true);
        if (!is_array($decoded)) {
            throw new RuntimeException("Invalid JSON response (HTTP {$httpCode})");
        }
        return $decoded;
    }

    public function checkBank(string $bank, string $accountNumber): array
    {
        return $this->check(['type' => 'bank', 'bank' => $bank, 'account_number' => $accountNumber]);
    }

    public function checkEwallet(string $product, string $phone): array
    {
        return $this->check(['type' => 'ewallet', 'product' => $product, 'phone' => $phone]);
    }

    public function checkAllEwallet(string $phone): array
    {
        return $this->check(['type' => 'all_ewallet', 'phone' => $phone]);
    }

    public function checkGetcontact(string $phone): array
    {
        return $this->check(['type' => 'getcontact', 'phone' => $phone]);
    }

    public function checkResi(string $courier, string $waybill): array
    {
        return $this->check(['type' => 'resi', 'courier' => $courier, 'waybill' => $waybill]);
    }

    public function checkBill(string $product, string $customerId): array
    {
        return $this->check(['type' => 'bill', 'product' => $product, 'phone' => $customerId]);
    }

    public function checkGame(string $product, string $userId): array
    {
        return $this->check(['type' => 'game', 'product' => $product, 'phone' => $userId]);
    }
}
