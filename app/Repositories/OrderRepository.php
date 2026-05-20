<?php

declare(strict_types=1);

namespace App\Repositories;

use PDO;

final class OrderRepository
{
    public function __construct(
        private readonly PDO $pdo,
    ) {
    }

    public function create(array $order): int
    {
        $statement = $this->pdo->prepare(
            '
            INSERT INTO orders (
                user_id,
                products,
                total,
                created_at
            )
            VALUES (
                :user_id,
                :products,
                :total,
                :created_at
            )
            '
        );

        $statement->execute([
            'user_id' => $order['user_id'],
            'products' => json_encode($order['products']),
            'total' => $order['total'],
            'created_at' => $order['created_at'],
        ]);

        return (int) $this->pdo->lastInsertId();
    }
}