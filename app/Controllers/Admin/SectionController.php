<?php

namespace App\Controllers\Admin;

use App\Core\{QueryBuilder, Response, Controller};

class SectionController extends Controller {
    protected string $title;
    protected string $layout = 'admin';
    protected QueryBuilder $query;

    public function __construct() {
        parent::__construct($this->layout);
        $this->title = "Sections";
        $this->query = new QueryBuilder();
    }
    public function index() {
        $sections = $this->query->table('sections')->get();
        new Response($this->render('admin/sections/index', ['title' => $this->title, 'sections' => $sections]))->send();
    }

    public function create() {
        $this->title = "Create Section";
        new Response($this->render('admin/sections/create', ['title' => $this->title]))->send();
    }   

    public function store() {
        $this->query->table('sections')->insert($_POST);
        header("Location: /admin/sections");
    }

    public function show($params) {
        $this->title = "Section Details";
        extract($params);
        $section = $this->query->table('sections')->where('id', '=', $id)->first();
        new Response($this->render('admin/sections/show', ['title' => $this->title, 'id' => $id, 'section' => $section]))->send();
    }

    public function edit($params) {
        $this->title = "Edit Section";
        extract($params);
        $section = $this->query->table('sections')->where('id', '=', $id)->first();
        new Response($this->render('admin/sections/edit', ['title' => $this->title, 'id' => $id, 'section' => $section]))->send();
    }

    public function update() {
        $this->query->table('sections')->where('id', '=', $_POST['id'])->update($_POST);
        header("Location: /admin/sections");
    }   

    public function destroy($params) {
        extract($params);
        $this->query->table('sections')->where('id', '=', $id)->delete();
        header("Location: /admin/sections");
    }
}
