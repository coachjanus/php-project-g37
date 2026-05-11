<?php
namespace App\Controllers\Admin;

use App\Core\{QueryBuilder, Response, Controller};

class CategoryController extends Controller {
    protected string $title;
    protected string $layout = 'admin';
    protected QueryBuilder $query;

    public function __construct() {
        parent::__construct($this->layout);
        $this->title = "Categories";
        $this->query = new QueryBuilder();
    }
    public function index() {
        $categories = $this->query->table('categories')->get();
        new Response($this->render('admin/categories/index', ['title' => $this->title, 'categories' => $categories]))->send();
    }

    public function create() {
        $this->title = "Create Category";
        new Response($this->render('admin/categories/create', ['title' => $this->title]))->send();
    }   

    public function store() {
        $this->query->table('categories')->insert($_POST);
        header("Location: /admin/categories");
    }

    public function show($params) {
        $this->title = "Category Details";
        extract($params);
        $category = $this->query->table('categories')->where('id', '=', $id)->first();
        new Response($this->render('admin/categories/show', ['title' => $this->title, 'id' => $id, 'category' => $category]))->send();
    }

    public function edit($params) {
        $this->title = "Edit Category";
        extract($params);
        $category = $this->query->table('categories')->where('id', '=', $id)->first();
        new Response($this->render('admin/categories/edit', ['title' => $this->title, 'id' => $id, 'category' => $category]))->send();
    }

    public function update() {
        $this->query->table('categories')->where('id', '=', $_POST['id'])->update($_POST);
        header("Location: /admin/categories");
    }   

    public function destroy($params) {
        extract($params);
        $this->query->table('categories')->where('id', '=', $id)->delete();
        header("Location: /admin/categories");
    }
}