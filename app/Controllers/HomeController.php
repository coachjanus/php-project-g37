<?php
// echo "<h1>Welcome to the home page!</h1>";
require_once dirname(__DIR__) . '/Core/Request.php';
require_once dirname(__DIR__) . '/Core/Response.php';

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