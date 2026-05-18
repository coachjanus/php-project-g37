<?php
namespace App\Controllers;

use App\Core\Http\{Controller};
class HomeController extends Controller {
    public string $title;
    protected string $layout = 'app';
    public function __construct() {
        parent::__construct($this->layout);
        $this->title = "Home Page";
    }
    public function index() {

        $response = $this->factory->html(
            $this->render('index', ['title' => $this->title])
        );

        $this->emitter->emit($response);
    }
}