<?php

declare(strict_types=1);

namespace App\Validators;

use App\Exceptions\ValidationException;

final class CheckoutValidator
{
    public function validate(array $payload): void
    {
        $errors = [];

        if (!isset($payload['cart'])) {
            $errors['cart'][] = 'Cart field is required.';
        }

        if (
            isset($payload['cart']) &&
            !is_array($payload['cart'])
        ) {
            $errors['cart'][] = 'Cart must be an array.';
        }

        if (!empty($errors)) {
            throw new ValidationException(
                'Validation failed.',
                $errors
            );
        }

        foreach ($payload['cart'] as $index => $item) {

            if (!isset($item['product_id'])) {
                $errors["cart.$index.product_id"][] =
                    'Product ID is required.';
            }

            if (!isset($item['quantity'])) {
                $errors["cart.$index.quantity"][] =
                    'Quantity is required.';
            }

            if (
                isset($item['quantity']) &&
                (int)$item['quantity'] <= 0
            ) {
                $errors["cart.$index.quantity"][] =
                    'Quantity must be greater than 0.';
            }
        }

        if (!empty($errors)) {
            throw new ValidationException(
                'Validation failed.',
                $errors
            );
        }
    }
}