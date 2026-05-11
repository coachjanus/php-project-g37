<?php
namespace App\Controllers;

use App\Core\{Response, Controller};
class AboutController extends Controller {
    public string $title;
    protected string $layout = 'app';
    public function __construct() {
        parent::__construct($this->layout);
        $this->title = "About Page";
    }
    public function index() {
        new Response($this->render('about', ['title' => $this->title]))->send();
    }
}
