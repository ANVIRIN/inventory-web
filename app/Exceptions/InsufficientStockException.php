<?php

namespace App\Exceptions;

use Exception;

class InsufficientStockException extends Exception
{
    public function __construct(string $message = 'Stok barang tidak mencukupi untuk melakukan transaksi ini.', int $code = 422)
    {
        parent::__construct($message, $code);
    }
}