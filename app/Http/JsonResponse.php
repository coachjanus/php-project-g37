<?php

declare(strict_types=1);

namespace App\Http;

final class JsonResponse
{
    public static function success(
        mixed $data = null,
        string $message = 'OK',
        int $status = 200,
    ): self {
        return new self(
            [
                'success' => true,
                'message' => $message,
                'data' => $data,
            ],
            $status
        );
    }

    public static function error(
        string $message,
        int $status = 400,
        ?array $errors = null,
    ): self {
        return new self(
            [
                'success' => false,
                'message' => $message,
                'errors' => $errors,
            ],
            $status
        );
    }

    public function __construct(
        private readonly array $payload,
        private readonly int $statusCode = 200,
    ) {
    }

    public function send(): void
    {
        http_response_code($this->statusCode);

        header('Content-Type: application/json; charset=utf-8');

        echo json_encode(
            $this->payload,
            JSON_UNESCAPED_UNICODE |
            JSON_UNESCAPED_SLASHES |
            JSON_PRETTY_PRINT
        );
    }
}