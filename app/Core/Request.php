<?php
namespace App\Core;

final class Request {
    
    public function __construct(
        public array $get,
        public array $post,
        public array $server) 
    {
    }

    public function uri() {
        return trim($_SERVER['REQUEST_URI'], '/');
    }


    public static function createFromGlobals(): self {
        return new self($_GET, $_POST, $_SERVER);
    }

    public function getMethod(): string {
        return $this->server['REQUEST_METHOD'] ?? 'GET';
    }
    public function isPost(): bool {
        return $this->getMethod() === 'POST';
    }
    public function input(string $key, $default = null) {
        return $this->post[$key] ?? $this->get[$key] ?? $default;
    }
}