<?php

namespace App\Services;

use App\Exceptions\KhaltiApiException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class KhaltiService
{
    protected function headers(): array
    {
        return [
            'Authorization' => 'Key '.config('khalti.secret_key'),
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ];
    }

    public function initiate(array $payload): array
    {
        $this->assertConfigured();

        $endpoint = config('khalti.initiate_url');

        $response = $this->post($endpoint, $payload, 'initiate');

        if ($response->successful()) {
            $data = $response->json();

            if (! empty($data['pidx']) && ! empty($data['payment_url'])) {
                Log::info('Khalti payment initiated', [
                    'endpoint' => $endpoint,
                    'pidx' => $data['pidx'],
                    'purchase_order_id' => $payload['purchase_order_id'] ?? null,
                    'amount_paisa' => $payload['amount'] ?? null,
                ]);

                return $data;
            }
        }

        throw $this->apiError($endpoint, $response, 'initiate', $payload);
    }

    public function lookup(string $pidx): array
    {
        $this->assertConfigured();

        $endpoint = config('khalti.lookup_url');

        $response = $this->post($endpoint, ['pidx' => $pidx], 'lookup');

        if ($response->successful()) {
            return $response->json();
        }

        throw $this->apiError($endpoint, $response, 'lookup', ['pidx' => $pidx]);
    }

    protected function assertConfigured(): void
    {
        $secret = (string) config('khalti.secret_key');

        $isPlaceholder = $secret === ''
            || str_starts_with(strtolower($secret), 'your_')
            || str_starts_with(strtolower($secret), 'test_secret_key_your');

        if ($isPlaceholder) {
            Log::error('KHALTI_SECRET_KEY is NOT a valid Khalti secret key.', [
                'hint' => 'Add a real sandbox "live_secret_key" from https://test-admin.khalti.com into KHALTI_SECRET_KEY in .env. Sandbox keys look like live_secret_key_<40+ chars>, not YOUR_... or test_secret_key_YOUR...',
                'secret_length' => strlen($secret),
            ]);
        }
    }

    protected function post(string $endpoint, array $payload, string $action): Response
    {
        try {
            return Http::withHeaders($this->headers())
                ->timeout(30)
                ->post($endpoint, $payload);
        } catch (\Throwable $e) {
            Log::error('Khalti '.$action.' network error', [
                'endpoint' => $endpoint,
                'error' => $e->getMessage(),
            ]);

            throw new KhaltiApiException('Khalti payment request could not be sent.', $endpoint, null, null, null, null, $e);
        }
    }

    protected function apiError(string $endpoint, Response $response, string $action, array $payload): KhaltiApiException
    {
        $body = $this->redact($response->body());

        Log::error('Khalti '.$action.' API error', [
            'endpoint' => $endpoint,
            'http_status' => $response->status(),
            'error_key' => $response->json('error_key'),
            'error_message' => $response->json('error') ?? $response->json('detail'),
            'response_body' => $body,
            'request' => [
                'amount' => $payload['amount'] ?? null,
                'purchase_order_id' => $payload['purchase_order_id'] ?? null,
                'pidx' => $payload['pidx'] ?? null,
            ],
        ]);

        return new KhaltiApiException(
            'Khalti API request failed.',
            $endpoint,
            $response->status(),
            $response->json('error_key'),
            $response->json('error') ?? $response->json('detail'),
            $body,
        );
    }

    protected function redact(string $value): string
    {
        $secret = (string) config('khalti.secret_key');

        return $secret !== '' ? str_replace($secret, '[REDACTED]', $value) : $value;
    }

    public function rupeesToPaisa(float $amount): int
    {
        return (int) round($amount * 100);
    }
}
