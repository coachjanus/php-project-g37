<?php
namespace App\Controllers\Admin;

use App\Core\{Request, Response};
use App\Models\Category;
class CategoryController {
    protected $title;

    public function __construct() {
        $this->title = "Categories";
    }
    public function index() {
        $categories = (new Category())->all();
        new Response(render('admin/categories/index', ['title' => $this->title, 'categories' => $categories], 'admin'))->send();
    }

    public function create() {
        $this->title = "Create Category";
        new Response(render('admin/categories/create', ['title' => $this->title], 'admin'))->send();
    }   

    public function store() {
        (new Category())->create();
        header("Location: /admin/categories");
    }

    public function show($params) {
        $this->title = "Category Details";
        extract($params);
        $category = (new Category())->find($id);
        new Response(render('admin/categories/show', ['title' => $this->title, 'id' => $id, 'category' => $category], 'admin'))->send();
    }

    public function edit($params) {
        $this->title = "Edit Category";
        extract($params);
        $category = (new Category())->find($id);
        new Response(render('admin/categories/edit', ['title' => $this->title, 'id' => $id, 'category' => $category], 'admin'))->send();
    }

    public function update() {
        (new Category())->update();
        header("Location: /admin/categories");
    }   

    public function destroy($params) {
        extract($params);
        (new Category())->delete($id);
        header("Location: /admin/categories");
    }
}