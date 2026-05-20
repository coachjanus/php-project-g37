<?php
namespace App\Controllers;

use App\Core\Http\{Controller};
class CatalogController extends Controller {
    public string $title;
    protected string $layout = 'app';
    public function __construct() {
        parent::__construct($this->layout);
        $this->title = "Catalog Page";
    }
    public function index() {

        $response = $this->factory->html(
            $this->render('catalog', ['title' => $this->title])
        );

        $this->emitter->emit($response);
    }
}