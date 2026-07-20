<?php

namespace App\Exceptions;

use Exception;

class InsufficientStockException extends Exception
{
    public function __construct(
        string $productName,
        int $available,
        int $requested,
    ) {
        $message = "Insufficient stock for product '{$productName}'. Available: {$available}, requested: {$requested}";
        parent::__construct($message);
    }
}
