<?php
namespace App\Controllers\Admin;

use App\Core\{QueryBuilder};
use App\Core\Http\{Controller};

use App\Core\{Upload};

class CategoryController extends Controller {
    use Upload;
    protected string $title;
    protected string $layout = 'admin';
    protected QueryBuilder $query;

    public function __construct() {
        parent::__construct($this->layout);
        $this->query = new QueryBuilder();
    }
   
    public function index() {
        $this->title = "Categories List";
        $categories = $this->query->table('categories')->get();

        $response = $this->factory->html(
            $this->render('admin/categories/index', ['title' => $this->title, 'categories' => $categories])
        );

        $this->emitter->emit($response);
    }

    public function create() {
        $this->title = "Create Category";
        $sections = $this->query->table('sections')->get();
        $response = $this->factory->html(
            $this->render('admin/categories/create', ['title' => $this->title, 'sections' => $sections])
        );

        $this->emitter->emit($response);
    }   

    public function store() {
        
        $lastInsertId = $this->query->table('categories')->insert($_POST);
        
        $cover = $_FILES['cover'];
        $cover_url = $this->upload($cover, 'uploads/categories/');
        
        $this->query->table('categories')->where('id', '=', $lastInsertId)->update(['cover' => $cover_url]);     

        $this->emitter->emit($this->factory->redirect("/admin/categories"));
    }
    public function show($params) {
        $this->title = "Category Details";
        extract($params);
        $category = $this->query->table('categories')->where('id', '=', $id)->first();
        $response = $this->factory->html(
            $this->render('admin/categories/show', ['title' => $this->title, 'category' => $category])
        );

        $this->emitter->emit($response);
    }

    public function edit($params) {
        $this->title = "Edit Category";
        $sections = $this->query->table('sections')->get();
        extract($params);
        $category = $this->query->table('categories')->where('id', '=', $id)->first();
        $response = $this->factory->html(
            $this->render('admin/categories/edit', ['title' => $this->title, 'category' => $category, 'sections' => $sections])
        );

        $this->emitter->emit($response);
    }

    public function update() {
        $this->query->table('categories')->where('id', '=', $_POST['id'])->update($_POST);
        $old_cover = $this->query->table('categories')->select('cover')->where('id', '=', $_POST['id'])->first()['cover'];
        
        if (isset($_FILES['cover']) && $_FILES['cover']['error'] === UPLOAD_ERR_OK) {
                $this->deleteFile($old_cover);
                $cover = $_FILES['cover'];
                $cover_url = $this->upload($cover, 'uploads/categories/');
                $this->query->table('categories')->where('id', '=', $_POST['id'])->update(['cover' => $cover_url]);
        }

        $this->emitter->emit($this->factory->redirect("/admin/categories"));
    }   
    protected function deleteFile($fileUrl) {
        $filePath = $_SERVER['DOCUMENT_ROOT'] . parse_url($fileUrl, PHP_URL_PATH);
        if (file_exists($filePath)) {
            unlink($filePath);
        }
    } 

    public function destroy($params) {
        extract($params);
        $this->query->table('categories')->where('id', '=', $id)->delete();

        $this->emitter->emit($this->factory->redirect("/admin/categories"));
    }
}