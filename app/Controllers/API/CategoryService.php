<?php

namespace App\Controllers\API;

use App\Core\Http\{Controller};
use App\Core\{QueryBuilder};
class CategoryService extends Controller
{
    protected string $layout = '';
    protected QueryBuilder $query;

    private array $categories;

    public function __construct() {
        parent::__construct($this->layout);
        $this->query = new QueryBuilder();
    }

    public function index() {
        $this->categories = $this->query->table('categories')->select([
            "categories.*", 
            "sections.name as section", 
            "sections.id as sectionId", 
        ])
        ->joins(
            'sections',
            'sections.id',
            '=',
            "categories.section_id"
        )->get();

        $response = $this->factory->json([
            'success' => true,
            'data' => $this->categories,
        ]);

        $this->emitter->emit($response);
        
    }
}