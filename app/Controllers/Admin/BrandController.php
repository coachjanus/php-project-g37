<?php

namespace App\Controllers\Admin;

use App\Core\{Request, Response};
use App\Models\Brand;

class BrandController
{
    protected $title;
    public function __construct() {
        $this->title = "Brand Page";
    }
    public function index()
    {
        $brands = (new Brand())->all();
        new Response(render('admin/brands/index', ['title' => $this->title, 'brands' => $brands], 'admin'))->send();

        // echo "Brand Index";
    }

    public function create()
    {
        $this->title = "Create Brand";
        new Response(render('admin/brands/create', ['title' => $this->title], 'admin'))->send(); 
    }

    public function store()
    {
        (new Brand())->create();
        header("Location: /admin/brands");
    }

    public function show($params)
    {
        $this->title = "Brand Details";
        extract($params);
        $brand = (new Brand())->find($id);
        new Response(render('admin/brands/show', ['title' => $this->title, 'id' => $id, 'brand' => $brand], 'admin'))->send();
        // echo "Brand Show: " . $id;
    }


    public function edit($params)
    {
        $this->title = "Edit Brand";
        extract($params);
        $brand = (new Brand())->find($id);
        new Response(render('admin/brands/edit', ['title' => $this->title, 'id' => $id, 'brand' => $brand], 'admin'))->send();
        // echo "Brand Edit: " . $id;
    }
    public function update()
    {
        (new Brand())->update();
        header("Location: /admin/brands");
    }

    public function destroy($params)
   {
       extract($params);
       (new Brand())->delete($id);
       header("Location: /admin/brands");
   }

}   