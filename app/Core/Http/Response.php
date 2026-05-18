<?php

declare(strict_types=1);

namespace App\Core\Http;

use App\Core\Http\Contracts\ResponseInterface;

final class Response implements ResponseInterface
{
    /**
     * @param array<string, string> $headers
     */
    public function __construct(
        private readonly string $body,
        private readonly StatusCode $statusCode = StatusCode::OK,
        private readonly string $contentType = 'text/html; charset=UTF-8',
        private readonly array $headers = [],
    ) {
    }

    public function getBody(): string
    {
        return $this->body;
    }

    public function getStatusCode(): StatusCode
    {
        return $this->statusCode;
    }

    public function getContentType(): string
    {
        return $this->contentType;
    }

    /**
     * @return array<string, string>
     */
    public function getHeaders(): array
    {
        return $this->headers;
    }
}