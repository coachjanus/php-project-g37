<?php

namespace App\Controllers\Admin;

use App\Core\{QueryBuilder, Controller, Response};
use App\Core\{Upload};

class ProductController extends Controller 
{
    use Upload;
    protected string $title;
    protected string $layout = 'admin';
    protected QueryBuilder $query;

    public function __construct() {
        parent::__construct($this->layout);
        $this->query = new QueryBuilder();
    }

    public function index() {
        $this->title = "Products List";
        $products = $this->query->table('products')->get();
        
        new Response($this->render('admin/products/index', ['title' => $this->title, 'products' => $products]))->send();
    }

    public function create() {
        $this->title = "Create Product";

        $categories = $this->query->table('categories')->get();
        $badges = $this->query->table('badges')->get();
        $brands = $this->query->table('brands')->get();
        
        new Response( $this->render('admin/products/create', ['title' => $this->title, 'categories' => $categories, 'badges' => $badges, 'brands' => $brands]))->send();
    }

    public function store() {
        $lastInsertId = $this->query->table('products')->insert($_POST);
        
        $cover = $_FILES['cover'];
        $cover_url = $this->upload($cover, 'uploads/products/');
        
        $this->query->table('products')->where('id', '=', $lastInsertId)->update(['cover' => $cover_url]);     
        header("Location: /admin/products");
    }   

    public function show($params) {
        $this->title = "Product Details";
        extract($params);
        $product = $this->query->table('products')->where('id', '=', $id)->first();
        new Response($this->render('admin/products/show', ['title' => $this->title, 'id' => $id, 'product' => $product]))->send();
    }

    public function edit($params) {
        $this->title = "Edit Product";
        $categories = $this->query->table('categories')->get();
        $badges = $this->query->table('badges')->get();
        $brands = $this->query->table('brands')->get();
        extract($params);
        $product = $this->query->table('products')->where('id', '=', $id)->first();
        new Response($this->render('admin/products/edit', ['title' => $this->title, 'id' => $id, 'product' => $product, 'categories' => $categories, 'badges' => $badges, 'brands' => $brands]))->send();
    }

    public function update() {
        $this->query->table('products')->where('id', '=', $_POST['id'])->update($_POST);
        $old_cover = $this->query->table('products')->select('cover')->where('id', '=', $_POST['id'])->first()['cover'];
        
        if (isset($_FILES['cover']) && $_FILES['cover']['error'] === UPLOAD_ERR_OK) {
                $this->deleteFile($old_cover);
                $cover = $_FILES['cover'];
                $cover_url = $this->upload($cover, 'uploads/products/');
                $this->query->table('products')->where('id', '=', $_POST['id'])->update(['cover' => $cover_url]);
        }
        header("Location: /admin/products");
    }

    protected function deleteFile($fileUrl) {
        if (file_exists($fileUrl)) {
            unlink($fileUrl);
        }
    }

    public function destroy($params) {
        extract($params);
        $this->query->table('products')->where('id', '=', $id)->delete();
        header("Location: /admin/products");
    }
    
}