<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class EsewaService
{
    public const SIGNED_FIELD_NAMES = 'total_amount,transaction_uuid,product_code';

    public function getSignedFieldNames(): string
    {
        return self::SIGNED_FIELD_NAMES;
    }

    public function sign(array $data, ?string $signedFieldNames = null): string
    {
        if ($signedFieldNames === null) {
            $signedFieldNames = $this->getSignedFieldNames();
        }

        $signatureString = '';
        foreach (explode(',', $signedFieldNames) as $field) {
            $field = trim($field);
            $signatureString .= $field.'='.($data[$field] ?? '').',';
        }
        $signatureString = rtrim($signatureString, ',');

        return base64_encode(hash_hmac('sha256', $signatureString, (string) config('esewa.secret_key'), true));
    }

    public function buildPaymentFormFields(array $orderData): array
    {
        $signedFields = $this->getSignedFieldNames();

        $fields = [
            'amount' => $orderData['amount'],
            'tax_amount' => $orderData['tax_amount'],
            'total_amount' => $orderData['total_amount'],
            'transaction_uuid' => $orderData['transaction_uuid'],
            'product_code' => config('esewa.product_code'),
            'product_service_charge' => $orderData['product_service_charge'],
            'product_delivery_charge' => $orderData['product_delivery_charge'],
            'success_url' => $orderData['success_url'],
            'failure_url' => $orderData['failure_url'],
            'signed_field_names' => $signedFields,
        ];

        $fields['signature'] = $this->sign($fields, $signedFields);

        return $fields;
    }

    public function verifyCallbackData(string $encodedData, ?string $explicitSignature = null): ?array
    {
        $data = $this->decodeCallbackData($encodedData);

        if ($data === null) {
            return null;
        }

        $signature = $data['signature'] ?? $explicitSignature ?? null;

        if (! $signature) {
            return null;
        }

        $signedFieldNames = $data['signed_field_names'] ?? $this->getSignedFieldNames();

        $expectedSignature = $this->sign($data, $signedFieldNames);

        if (! hash_equals($expectedSignature, $signature)) {
            return null;
        }

        return $data;
    }

    public function checkTransactionStatus(string $transactionUuid, string $totalAmount): ?array
    {
        try {
            $response = Http::get(config('esewa.status_url'), [
                'product_code' => config('esewa.product_code'),
                'total_amount' => $totalAmount,
                'transaction_uuid' => $transactionUuid,
            ]);

            if ($response->successful()) {
                return $response->json();
            }

            return null;
        } catch (\Exception) {
            return null;
        }
    }

    public function decodeCallbackData(string $encodedData): ?array
    {
        try {
            $decoded = base64_decode($encodedData, true);
            if ($decoded === false) {
                return null;
            }

            return json_decode($decoded, true) ?: null;
        } catch (\Throwable) {
            return null;
        }
    }
}
