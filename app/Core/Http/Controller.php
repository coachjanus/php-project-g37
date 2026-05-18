<?php

namespace App\Core\Http;

use App\Core\View;
use App\Core\Http\{ResponseFactory, Emitter};

class Controller
{
    public View $view;
    protected ResponseFactory $factory;
    protected Emitter $emitter;
 
    public function __construct(protected string $layout)
    {
        $this->view = new View($this->layout);
        $this->factory = new ResponseFactory();
        $this->emitter = new Emitter();
    }   
    
    public function render($content, $params = [])
    {
        return $this->view->renderView($content, $params);
    }
    
}