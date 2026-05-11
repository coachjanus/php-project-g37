<?php 

namespace App\Controllers\Admin;

use App\Core\{Request, Response, Controller};

class Dashboard extends Controller {
    protected string $title;
    protected string $layout = 'admin';
    public function __construct() {
        parent::__construct($this->layout);
        $this->title = "Dashboard Page";
    }
    public function index() {
        new Response($this->render('admin/index', ['title' => $this->title]))->send();
    }
}