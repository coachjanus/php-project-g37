<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Controllers\CartController;
use App\Http\Request;
use App\Repositories\OrderRepository;
use App\Services\CheckoutService;
use App\Validators\CheckoutValidator;
use PDO;
use App\Core\Http\{Controller};
use App\Core\Database;

class OrderController  extends Controller 
{
    protected PDO $pdo;
    public string $title;
    protected string $layout = 'app';
    public function __construct() {
        parent::__construct($this->layout);
        $this->title = "Shoping Cart Page";
        $this->pdo = Database::connect();
    }

    public function index()
    {
        $response = $this->factory->html(
            $this->render('cart', ['title' => $this->title])
        );

        $this->emitter->emit($response);
    }

    public function checkout()
    {

        $request = new Request();
        
        $validator = new CheckoutValidator();
        $repository = new OrderRepository($this->pdo);
        $service = new CheckoutService(
            validator: $validator,
            orders: $repository,
        );

        $controller = new CartController($service);
        
        $response = $controller->checkout($request);
        $response->send();
    }

}