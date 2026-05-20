<?php

declare(strict_types=1);

namespace App\Services;

use App\Exceptions\ValidationException;
use App\Repositories\OrderRepository;
use App\Validators\CheckoutValidator;

final class CheckoutService
{
    public function __construct(
        private readonly CheckoutValidator $validator,
        private readonly OrderRepository $orders,
    ) {
    }

    public function checkout(int $userId, array $payload): array
    {
        $this->validator->validate($payload);

        $cart = $payload['cart'];

        $total = $this->calculateTotal($cart);

        $order = [
            'user_id' => $userId,
            'products' => $cart,
            'total' => $total,
            'created_at' => date('Y-m-d H:i:s'),
        ];

        $orderId = $this->orders->create($order);

        return [
            'order_id' => $orderId,
            'total' => $total,
            'items_count' => count($cart),
        ];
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
}