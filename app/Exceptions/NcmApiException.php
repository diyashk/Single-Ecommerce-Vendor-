<?php

namespace App\Exceptions;

use RuntimeException;
use Throwable;

class NcmApiException extends RuntimeException
{
    public function __construct(
        string $message = 'NCM API request failed.',
        public readonly ?string $endpoint = null,
        public readonly ?int $httpStatus = null,
        public readonly ?string $errorMessage = null,
        public readonly ?string $responseBody = null,
        ?Throwable $previous = null,
    ) {
        parent::__construct($message, 0, $previous);
    }

    public function logContext(): array
    {
        return [
            'endpoint' => $this->endpoint,
            'http_status' => $this->httpStatus,
            'ncm_error' => $this->errorMessage,
            'ncm_response_body' => $this->responseBody,
        ];
    }
}
