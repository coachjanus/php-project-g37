<?php

namespace App\Controllers\Admin;
use App\Core\Controller;
use App\Core\{QueryBuilder, Response};

class BrandController extends Controller
{
    protected string $title;
    protected string $layout = 'admin';
    protected QueryBuilder $query;
    public function __construct() {
        parent::__construct($this->layout);
        $this->title = "Brand Page";
        $this->query = new QueryBuilder();
    }
    public function index()
    {
        $this->title = "Brands List";
        $brands = $this->query->table('brands')->get();
        new Response($this->render('admin/brands/index', ['title' => $this->title, 'brands' => $brands]))->send();
    }

    public function create()
    {
        $this->title = "Create Brand";
        new Response($this->render('admin/brands/create', ['title' => $this->title]))->send(); 
    }

    public function store()
    {
       $this->query->table('brands')->insert($_POST);
        header("Location: /admin/brands");
    }

    public function show($params)
    {
        $this->title = "Brand Details";
        extract($params);
        $brand = $this->query->table('brands')->where('id', '=', $id)->first();
        new Response($this->render('admin/brands/show', ['title' => $this->title, 'id' => $id, 'brand' => $brand]))->send();
        
    }


    public function edit($params)
    {
        $this->title = "Edit Brand";
        extract($params);
        $brand = $this->query->table('brands')->where('id', '=', $id)->first();
        new Response($this->render('admin/brands/edit', ['title' => $this->title, 'id' => $id, 'brand' => $brand]))->send();
       
    }
    public function update()
    {
        $this->query->table('brands')->where('id', '=', $_POST['id'])->update($_POST);
        header("Location: /admin/brands");
    }

    public function destroy($params)
   {
       extract($params);
       $this->query->table('brands')->where('id', '=', $id)->delete();
       header("Location: /admin/brands");
   }

}   