<?php
// echo "<h1>Welcome to the about page!</h1>";
require_once dirname(__DIR__) . '/Core/Request.php';
require_once dirname(__DIR__) . '/Core/Response.php';
class AboutController {
    public $title;
    public function __construct() {
        // You can add any initialization code here if needed
        // echo '<h1>The class "' . __CLASS__ . '" was initiated!</h1>';
        $this->title = "About Page";
    }
    public function index() {
        // echo "<h1>Welcome to the {$this->title}!</h1>";

        new Response(render('about', ['title' => $this->title]))->send();
    }
}
