<?php

declare(strict_types=1);

namespace App\Http;

use App\Exceptions\BadRequestException;
use JsonException;

final class Request
{
    public function json(): array
    {
        $content = file_get_contents('php://input');

        if ($content === false || trim($content) === '') {
            throw new BadRequestException('Request body cannot be empty.');
        }

        try {
            $decoded = json_decode(
                $content,
                true,
                512,
                JSON_THROW_ON_ERROR
            );
        } catch (JsonException) {
            throw new BadRequestException('Invalid JSON payload.');
        }

        if (!is_array($decoded)) {
            throw new BadRequestException('JSON payload must be an object.');
        }

        return $decoded;
    }

    public function userId(): int
    {
        /**
         * Replace with:
         * - JWT auth
         * - Session auth
         * - OAuth2
         * - API token auth
         */

        return 1;
    }
}