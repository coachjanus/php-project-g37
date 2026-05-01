<?php
namespace App\Controllers;

use App\Core\{Request, Response};
class AboutController {
    public $title;
    public function __construct() {
        
        $this->title = "About Page";
    }
    public function index() {
        new Response(render('about', ['title' => $this->title]))->send();
    }
}
