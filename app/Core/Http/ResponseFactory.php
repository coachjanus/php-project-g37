<?php

declare(strict_types=1);

namespace App\Core\Http;

use JsonException;
use App\Core\Http\{StatusCode, Response};

final class ResponseFactory
{
    /**
     * @param array<string, string> $headers
     */
    public function html(
        string $body,
        StatusCode $status = StatusCode::OK,
        array $headers = [],
    ): Response {
        return new Response(
            body: $body,
            statusCode: $status,
            contentType: 'text/html; charset=UTF-8',
            headers: $headers,
        );
    }

    /**
     * @param array<mixed>|object|null $data
     * @param array<string, string> $headers
     *
     * @throws JsonException
     */
    public function json(
        array|object|null $data,
        StatusCode $status = StatusCode::OK,
        array $headers = [],
        int $flags = JSON_THROW_ON_ERROR
            | JSON_UNESCAPED_UNICODE
            | JSON_UNESCAPED_SLASHES,
    ): Response {

        $json = json_encode($data, $flags);

        return new Response(
            body: $json,
            statusCode: $status,
            contentType: 'application/json; charset=UTF-8',
            headers: $headers,
        );
    }

    public function redirect(
        string $location,
        StatusCode $status = StatusCode::FOUND,
    ): Response {

        return new Response(
            body: '',
            statusCode: $status,
            contentType: 'text/html; charset=UTF-8',
            headers: [
                'Location' => $location,
            ],
        );
    }

    public function empty(
        StatusCode $status = StatusCode::NO_CONTENT,
    ): Response {
        return new Response(
            body: '',
            statusCode: $status,
        );
    }
}