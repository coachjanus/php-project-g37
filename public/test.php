<?php

// echo __DIR__;
// echo __FILE__;
// echo __LINE__;
// echo __FUNCTION__;
// echo __CLASS__;
// echo __METHOD__;
// echo __NAMESPACE__;
// echo $_SERVER['REQUEST_METHOD'];

// var_dump($_SERVER);

// echo realpath(__DIR__);
// echo getcwd();
// echo dirname(__FILE__);
// echo dirname(__DIR__);
echo phpinfo();

class HomeController {
    // protected $title;
    public function __construct(protected $title = "Home Page") {
        // You can add any initialization code here if needed
        $this->title = $title;
        // echo '<h1>The class "' . __CLASS__ . '" was initiated!</h1>';
    }
    public function index() {
        echo "<h1>Welcome to the home page!</h1>";
    }
    public function getTitle() {
        return $this->title;
    }
}

// $page = new HomeController("Welcome to the Home Page!");
// // echo $page->title;
// echo $page->getTitle();
// $page->index();

//  print_r(PDO::getAvailableDrivers());