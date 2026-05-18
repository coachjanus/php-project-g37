<?php

declare(strict_types=1);

namespace App\Core\Http\Contracts;

use App\Core\Http\StatusCode;

interface ResponseInterface
{
    public function getBody(): string;

    public function getStatusCode(): StatusCode;

    public function getContentType(): string;

    /**
     * @return array<string, string>
     */
    public function getHeaders(): array;
}