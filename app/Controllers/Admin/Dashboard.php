<?php 

namespace App\Controllers\Admin;

use App\Core\{Request, Response};

class Dashboard {
    protected $title;
    public function __construct() {
        $this->title = "Dashboard Page";
    }
    public function index() {
        new Response(render('admin/index', ['title' => $this->title], 'admin'))->send();
    }
}