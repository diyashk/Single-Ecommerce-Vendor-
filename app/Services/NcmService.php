<?php

namespace App\Services;

use App\Exceptions\NcmApiException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class NcmService
{
    public function getBranches(): array
    {
        return $this->get('/v2/branches', [], 'get-branches');
    }

    public function getVendorAssignedBranches(): array
    {
        return $this->get('/v2/vendor/assigned-branches', [], 'get-vendor-assigned-branches');
    }

    public function getShippingRate(array $query): array
    {
        return $this->get('/v1/shipping-rate', $query, 'get-shipping-rate');
    }

    public function createOrder(array $payload): array
    {
        return $this->post('/v1/order/create', $payload, 'create-order');
    }

    public function getOrderDetails(int $orderId): array
    {
        return $this->get('/v1/order', ['id' => $orderId], 'get-order-details');
    }

    public function getOrderStatusHistory(int $orderId): array
    {
        return $this->get('/v1/order/status', ['id' => $orderId], 'get-order-status');
    }

    public function getBulkOrderStatuses(array $orderIds): array
    {
        return $this->post('/v1/orders/statuses', ['orders' => $orderIds], 'get-bulk-order-statuses');
    }

    public function getOrderComments(int $orderId): array
    {
        return $this->get('/v1/order/comment', ['id' => $orderId], 'get-order-comments');
    }

    public function addOrderComment(int $orderId, string $comment): bool
    {
        try {
            $this->post('/v1/order/comment', [
                'orderid' => $orderId,
                'comments' => $comment,
            ], 'add-order-comment');

            return true;
        } catch (NcmApiException) {
            return false;
        }
    }

    public function returnOrder(int $orderId, ?string $reason = null): bool
    {
        $this->post('/v2/vendor/order/return', [
            'pk' => $orderId,
            'comment' => $reason,
        ], 'return-order');

        return true;
    }

    public function redirectOrder(array $payload): bool
    {
        $this->post('/v2/vendor/order/redirect', $payload, 'redirect-order');

        return true;
    }

    public function createExchangeOrder(int $orderId): bool
    {
        $this->post('/v2/vendor/order/exchange-create', [
            'pk' => $orderId,
        ], 'create-exchange-order');

        return true;
    }

    public function getOrderLabel(int $orderId): Response
    {
        $this->assertConfigured();

        $url = $this->url('/v2/vendor/order/label/'.$orderId);

        try {
            $response = Http::withHeaders($this->headers())
                ->timeout(30)
                ->get($url);
        } catch (Throwable $e) {
            Log::error('NCM get-order-label network error', [
                'endpoint' => $url,
                'error' => $e->getMessage(),
            ]);

            throw new NcmApiException('NCM request could not be sent.', $url, null, null, null, $e);
        }

        if (! $response->successful()) {
            throw $this->apiError($url, $response, 'get-order-label');
        }

        return $response;
    }

    public function registerWebhook(string $webhookUrl): array
    {
        return $this->post('/v2/vendor/webhook', [
            'webhook_url' => $webhookUrl,
        ], 'register-webhook');
    }

    public function testWebhook(string $webhookUrl): array
    {
        return $this->post('/v2/vendor/webhook/test', [
            'webhook_url' => $webhookUrl,
        ], 'test-webhook');
    }

    protected function headers(): array
    {
        return [
            'Authorization' => 'Token '.config('services.ncm.api_token'),
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ];
    }

    protected function get(string $path, array $query, string $action): array
    {
        $this->assertConfigured();

        $url = $this->url($path);

        try {
            $response = Http::withHeaders($this->headers())
                ->timeout(30)
                ->get($url, $query);
        } catch (Throwable $e) {
            Log::error('NCM '.$action.' network error', [
                'endpoint' => $url,
                'error' => $e->getMessage(),
            ]);

            throw new NcmApiException('NCM request could not be sent.', $url, null, null, null, $e);
        }

        if ($response->successful()) {
            return $response->json() ?? [];
        }

        throw $this->apiError($url, $response, $action);
    }

    protected function post(string $path, array $payload, string $action): array
    {
        $this->assertConfigured();

        $url = $this->url($path);

        try {
            $response = Http::withHeaders($this->headers())
                ->timeout(30)
                ->post($url, $payload);
        } catch (Throwable $e) {
            Log::error('NCM '.$action.' network error', [
                'endpoint' => $url,
                'error' => $e->getMessage(),
            ]);

            throw new NcmApiException('NCM request could not be sent.', $url, null, null, null, $e);
        }

        if ($response->successful()) {
            return $response->json() ?? [];
        }

        throw $this->apiError($url, $response, $action);
    }

    protected function assertConfigured(): void
    {
        $token = (string) config('services.ncm.api_token');
        $baseUrl = (string) config('services.ncm.base_url');

        if ($token === '' || $baseUrl === '') {
            throw new NcmApiException('NCM API is not configured. Set NCM_API_TOKEN and NCM_BASE_URL in the .env file.');
        }
    }

    protected function url(string $path): string
    {
        return rtrim((string) config('services.ncm.base_url'), '/').'/'.ltrim($path, '/');
    }

    protected function apiError(string $endpoint, Response $response, string $action): NcmApiException
    {
        $body = $this->redact($response->body());

        Log::error('NCM '.$action.' API error', [
            'endpoint' => $endpoint,
            'http_status' => $response->status(),
            'response_body' => $body,
        ]);

        return new NcmApiException(
            'NCM API request failed.',
            $endpoint,
            $response->status(),
            $this->errorMessage($response),
            $body,
        );
    }

    protected function errorMessage(Response $response): ?string
    {
        foreach (['Error', 'message', 'Message', 'detail', 'error'] as $key) {
            $value = $response->json($key);

            if (is_string($value) && $value !== '') {
                return $value;
            }

            if (is_array($value) && $value !== []) {
                return collect($value)
                    ->map(fn ($message, $field) => is_string($message) ? $field.': '.$message : $field)
                    ->implode('; ');
            }
        }

        return null;
    }

    protected function redact(string $value): string
    {
        $token = (string) config('services.ncm.api_token');

        return $token !== '' ? str_replace($token, '[REDACTED]', $value) : $value;
    }
}
