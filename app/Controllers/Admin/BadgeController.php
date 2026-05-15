<?php

namespace App\Controllers\Admin;

use App\Core\{QueryBuilder, Response, Controller};

class BadgeController extends Controller
{
    protected string $title;
    protected string $layout = 'admin';
    protected QueryBuilder $query;
    public function __construct() {
        parent::__construct($this->layout);
        $this->title = "Badge Page";
        $this->query = new QueryBuilder();
    }
    public function index()
    {
        $this->title = "Badges List";
        $badges = $this->query->table('badges')->get();
        new Response($this->render('admin/badges/index', ['title' => $this->title, 'badges' => $badges]))->send();
    }

    public function create()
    {
        $this->title = "Create Badge";
        new Response($this->render('admin/badges/create', ['title' => $this->title]))->send(); 
    }   

    public function store()
    {
       $this->query->table('badges')->insert($_POST);
        header("Location: /admin/badges");
    }

    public function show($params)
    {
        $this->title = "Badge Details";
        extract($params);
        $badge = $this->query->table('badges')->where('id', '=', $id)->first();
        new Response($this->render('admin/badges/show', ['title' => $this->title, 'id' => $id, 'badge' => $badge]))->send();
        
    }   

    public function edit($params)
    {
        $this->title = "Edit Badge";
        extract($params);
        $badge = $this->query->table('badges')->where('id', '=', $id)->first();
        new Response($this->render('admin/badges/edit', ['title' => $this->title, 'id' => $id, 'badge' => $badge]))->send();
       
    }
    public function update()
    {
        $this->query->table('badges')->where('id', '=', $_POST['id'])->update($_POST);
        header("Location: /admin/badges");  
    }

    public function destroy($params)
    {
        extract($params);
        $this->query->table('badges')->where('id', '=', $id)->delete();
        header("Location: /admin/badges");
    }
}