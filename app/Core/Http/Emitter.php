<?php

declare(strict_types=1);

namespace App\Core\Http;

use App\Core\Http\Contracts\ResponseInterface;
use RuntimeException;

final class Emitter
{
    public function emit(ResponseInterface $response): void
    {
        $this->sendHeaders($response);

        echo $response->getBody();
    }

    private function sendHeaders(ResponseInterface $response): void
    {
        if (headers_sent($file, $line)) {
            throw new RuntimeException(
                sprintf(
                    'Headers already sent in %s on line %d',
                    $file,
                    $line
                )
            );
        }

        http_response_code(
            $response->getStatusCode()->value
        );

        header(
            sprintf(
                'Content-Type: %s',
                $response->getContentType()
            )
        );

        foreach ($response->getHeaders() as $name => $value) {

            if (
                str_contains($name, "\r") ||
                str_contains($name, "\n") ||
                str_contains($value, "\r") ||
                str_contains($value, "\n")
            ) {
                throw new RuntimeException(
                    'Invalid header detected.'
                );
            }

            header(sprintf('%s: %s', $name, $value));
        }
    }
}