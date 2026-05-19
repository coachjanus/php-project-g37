<?php
namespace App\Controllers;

use App\Core\Http\{Controller};
class CartController extends Controller {
    public string $title;
    protected string $layout = 'app';
    public function __construct() {
        parent::__construct($this->layout);
        $this->title = "Shoping Cart Page";
    }
    public function index() {

        $response = $this->factory->html(
            $this->render('cart', ['title' => $this->title])
        );

        $this->emitter->emit($response);
    }
}