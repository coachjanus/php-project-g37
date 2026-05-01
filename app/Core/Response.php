<?php
namespace App\Core;

use App\Core\StatusCode;
// require_once dirname(__DIR__) . '/Core/StatusCode.php';
final class Response
{

    /**
    * @param array<string, string> $headers
    */
    public function __construct(
        public string $body,
        public StatusCode $statusCode = StatusCode::OK,
        public string $contentType = 'text/html',
        public array $headers = [],
    ) {
    }

    private function sendHeaders(): void
    {
        if (headers_sent($filename, $line)) {
            throw new \Exception("Cannot send headers, the headers have been already sent in {$filename} on line {$line}");
        }
        http_response_code($this->statusCode->value);

        foreach ($this->headers as $name => $value) {
            header("{$name}: {$value}");
        }
        header("Content-Type: {$this->contentType}");
    }

    public function send(): void
    {
        $this->sendHeaders();
        $this->sendBody();
    }

    private function sendBody(): void
    {
        echo $this->body;
    }
}