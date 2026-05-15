<?php
declare(strict_types=1);

namespace App\Core;

final class Request {
    
    public function __construct(
        public array $get,
        public array $post,
        protected array $cookies,
        protected array $files,
        public array $server) 
    {
    }

    public function uri() {
        return trim($_SERVER['REQUEST_URI'], '/');
    }

    public static function createFromGlobals(): self {
        return new self($_GET, $_POST, $_COOKIE, $_FILES, $_SERVER);
    }

    public function getMethod(): string {
        return strtoupper($this->server['REQUEST_METHOD'] ?? 'GET');
    }
    public function isPost(): bool {
        return $this->getMethod() === 'POST';
    }
    public function input(string $key, $default = null) {
        return $this->post[$key] ?? $this->get[$key] ?? $default;
    }
}