<?php
namespace App\Core;

class View
{
    // Додаємо властивість для базового шляху
    protected string $viewsPath;

    public function __construct(protected string $layout)
    {
        // шлях до перегляду папки відносно корня проекту
        $this->viewsPath = dirname(__DIR__, 2) . "/views";
    }

    public function renderView(string $view, array $params = []): string
    {
        $viewContent = $this->renderOnlyView($view, $params);
        $layoutContent = $this->layoutContent();
        
        // Замінюємо плейсхолдер на контент
        return str_replace('{{ content }}', $viewContent, $layoutContent);
    }

    private function renderOnlyView(string $view, array $params): string
    {
        // Витягуємо змінні: ['name' => 'John'] перетвориться в $name = 'John'
        extract($params);
        
        ob_start();
        $path = "{$this->viewsPath}/{$view}.php";
        
        if (file_exists($path)) {
            include $path; 
        } else {
            return "View file [{$view}] not found.";
        }
        
        return ob_get_clean();
    }

    private function layoutContent(): string
    {
        ob_start();
        $path = "{$this->viewsPath}/layouts/{$this->layout}.php";
        
        if (file_exists($path)) {
            include $path;
        } else {
            return "Layout [{$this->layout}] not found. {{ content }}";
        }
        
        return ob_get_clean();
    }

}   