<?php

namespace App\Core;

use App\Core\View;

class Controller
{
    public View $view;
 
    public function __construct(protected string $layout)
    {
        $this->view = new View($this->layout);
    }   
    
    public function render($content, $params = [])
    {
        return $this->view->renderView($content, $params);
    }
    
}