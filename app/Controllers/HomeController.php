<?php
namespace App\Controllers;

use App\Core\{Response, Controller};

class HomeController extends Controller {
    public string $title;
    protected string $layout = 'app';
    public function __construct() {
        parent::__construct($this->layout);
        $this->title = "Home Page";
    }
    public function index() {
        new Response($this->render('index', ['title' => $this->title]))->send();
    }
}