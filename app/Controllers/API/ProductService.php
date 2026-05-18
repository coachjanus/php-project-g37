<?php

namespace App\Controllers\API;

use App\Core\Http\{Controller};
use App\Core\{QueryBuilder};
class ProductService extends Controller
{
    protected string $layout = '';
    protected QueryBuilder $query;
    private array $products;

    public function __construct() {
        parent::__construct($this->layout);
        $this->query = new QueryBuilder();
    }

    public function index() {
        $this->products = $this->query->table('products')->select([
            "products.*", "categories.name as category", 
            "categories.id as categoryId", 
            "brands.name as brand", 
            "brands.id as brandId", 
            "badges.title"
        ])
        ->joins(
            'categories',
            'categories.id',
            '=',
            "products.category_id"
            )
        ->joins(
            'brands',
            'brands.id',
            '=',
            "products.brand_id"
            )
        ->joins(
            'badges',
            'badges.id',
            '=',
            "products.badge_id"
            )
        ->get();

        $response = $this->factory->json([
            'success' => true,
            'data' => $this->products,
        ]);

        $this->emitter->emit($response);
        
    }
}