<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Http\{Controller};
use App\Core\{QueryBuilder};
use JsonException;
use App\Core\Auth\{UserManager};

final class CartController extends Controller
{
    private int $userId = 1;
    protected QueryBuilder $query;

    public string $title;
    protected string $layout = 'app';

    public function __construct() {
        parent::__construct($this->layout);
        $this->title = "Shoping Cart Page";
        
    }
    public function index() {

        $response = $this->factory->html(
            $this->render('cart', ['title' => $this->title])
        );

        $this->emitter->emit($response);
    }

    public static function auth():mixed  
    {
       $userManager = new UserManager();
       if ($userManager->hasUserToken()) {
           $token = $userManager->getUserToken();
           $user = $token->getUser();
           return $user;
       }
       return null;
    }

    private function calculateTotal(array $cart): float
    {
        $total = 0;

        foreach ($cart as $item) {
            $price = (float) ($item['price'] ?? 0);
            $quantity = (int) ($item['quantity'] ?? 1);

            $total += $price * $quantity;
        }

        return round($total, 2);
    }

    private function create(array $payload): array
    {
        $this->query = new QueryBuilder();
        $cart = $payload['cart'];
        $total = $this->calculateTotal($cart);
        
        // $user = self::auth();
        // if ($user) {
        //     $this->userId = $user->getId();
        // }

        $lastInsertId = $this->query->table('orders')->insert([  
                'user_id' => $this->userId,
                'products' => json_encode($cart),
                'total' => $total,
            ]);

        return [
            'order_id' => $lastInsertId,
            'total' => $total,
            'items_count' => count($cart),
        ];
    }

    public function checkout(): void
    {
        header('Content-Type: application/json; charset=utf-8');

        try {
            $rawBody = file_get_contents('php://input');

            if ($rawBody === false || trim($rawBody) === '') {
                http_response_code(400);

                echo json_encode([
                    'error' => true,
                    'message' => 'Request body is empty.',
                    'result' => null,
                ]);

                return;
            }

            $payload = json_decode(
                $rawBody,
                true,
                512,
                JSON_THROW_ON_ERROR
            );

            if (!isset($payload['cart']) || !is_array($payload['cart'])) {
                http_response_code(422);

                echo json_encode([
                    'error' => true,
                    'message' => 'Cart field is required and must be an array.',
                    'result' => null,
                ]);

                return;
            }

            $this->create($payload);

            $result = [
                'user_id' => $this->userId,
                'products' => $payload['cart'],
            ];

            http_response_code(200);

            echo json_encode([
                'error' => false,
                'message' => 'Checkout processed successfully.',
                'result' => $result,
            ], JSON_PRETTY_PRINT);

        } catch (JsonException $e) {

            http_response_code(400);

            echo json_encode([
                'error' => true,
                'message' => 'Invalid JSON payload.',
                'result' => null,
            ]);

        } catch (\Throwable $e) {

            http_response_code(500);

            echo json_encode([
                'error' => true,
                'message' => 'Internal server error.',
                'result' => null,
            ]);
        }
    }
}
