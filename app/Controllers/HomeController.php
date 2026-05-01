<?php
namespace App\Controllers;

use App\Core\{Request, Response};


class HomeController {
    public $title;
    public function __construct() {
        // You can add any initialization code here if needed
        // echo '<h1>The class "' . __CLASS__ . '" was initiated!</h1>';
        $this->title = "Home Page";
    }
    public function index() {
        $request = Request::createFromGlobals();
        new Response(render('index', ['title' => $this->title]))->send();
        // echo "<h1>Welcome to the {$this->title}!</h1>";
    }
}