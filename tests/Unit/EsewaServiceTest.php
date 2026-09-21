<?php

namespace Tests\Unit;

use App\Services\EsewaService;
use Tests\TestCase;

class EsewaServiceTest extends TestCase
{
    public function test_signature_matches_esewa_documented_example(): void
    {
        config(['esewa.secret_key' => '8gBm/:&EnhH.1/q']);

        $service = new EsewaService;

        $data = [
            'total_amount' => '110',
            'transaction_uuid' => '241028',
            'product_code' => 'EPAYTEST',
        ];

        $result = $service->sign($data, 'total_amount,transaction_uuid,product_code');

        $this->assertEquals('i94zsd3oXF6ZsSr/kGqT4sSzYQzjj1W/waxjWyRwaME=', $result);
    }

    public function test_signed_field_names_default(): void
    {
        $service = new EsewaService;
        $this->assertEquals('total_amount,transaction_uuid,product_code', $service->getSignedFieldNames());
    }

    public function test_build_payment_form_fields_contains_all_required_params(): void
    {
        $service = new EsewaService;

        $fields = $service->buildPaymentFormFields([
            'amount' => '100.00',
            'tax_amount' => '0.00',
            'total_amount' => '100.00',
            'transaction_uuid' => 'TXN-20260903-ABC123',
            'product_service_charge' => '0.00',
            'product_delivery_charge' => '0.00',
            'success_url' => 'http://localhost/customer/esewa/success',
            'failure_url' => 'http://localhost/customer/esewa/failure',
        ]);

        $expectedKeys = [
            'amount', 'tax_amount', 'total_amount', 'transaction_uuid',
            'product_code', 'product_service_charge', 'product_delivery_charge',
            'success_url', 'failure_url', 'signed_field_names', 'signature',
        ];

        foreach ($expectedKeys as $key) {
            $this->assertArrayHasKey($key, $fields);
        }

        $this->assertEquals('total_amount,transaction_uuid,product_code', $fields['signed_field_names']);
        $this->assertNotEmpty($fields['product_code']);
        $this->assertNotEmpty($fields['signature']);
    }

    public function test_verify_callback_data_rejects_invalid_signature(): void
    {
        $service = new EsewaService;

        $invalidData = base64_encode(json_encode([
            'transaction_uuid' => 'TXN-123',
            'total_amount' => '100',
            'product_code' => 'EPAYTEST',
        ]));

        $result = $service->verifyCallbackData($invalidData, 'invalid-signature');
        $this->assertNull($result);
    }

    public function test_verify_callback_data_validates_correct_signature(): void
    {
        $service = new EsewaService;

        $payload = [
            'transaction_uuid' => 'TXN-20260903-ABC123',
            'total_amount' => '100.00',
            'product_code' => 'EPAYTEST',
            'transaction_code' => 'CODE123',
            'status' => 'COMPLETE',
            'signed_field_names' => 'transaction_code,status,total_amount,transaction_uuid,product_code,signed_field_names',
        ];

        $payload['signature'] = $service->sign($payload, $payload['signed_field_names']);

        $encoded = base64_encode(json_encode($payload));

        $result = $service->verifyCallbackData($encoded);
        $this->assertNotNull($result);
        $this->assertEquals('TXN-20260903-ABC123', $result['transaction_uuid']);
    }

    public function test_verify_callback_data_accepts_signature_from_query_param(): void
    {
        $service = new EsewaService;

        $payload = [
            'transaction_uuid' => 'TXN-20260903-ABC123',
            'total_amount' => '100.00',
            'product_code' => 'EPAYTEST',
            'signed_field_names' => 'total_amount,transaction_uuid,product_code',
        ];

        $encoded = base64_encode(json_encode($payload));
        $signature = $service->sign($payload, $payload['signed_field_names']);

        $result = $service->verifyCallbackData($encoded, $signature);
        $this->assertNotNull($result);
        $this->assertEquals('TXN-20260903-ABC123', $result['transaction_uuid']);
    }

    public function test_decode_callback_data_handles_invalid_base64(): void
    {
        $service = new EsewaService;
        $this->assertNull($service->decodeCallbackData('not-valid-base64!!!'));
    }
}
