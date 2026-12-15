<?php

namespace App\Exceptions;

/** Opname ditolak karena stok sebagian barang berubah setelah halaman opname dibuka. */
class OpnameOutdatedException extends StockException
{
    /** @param  list<int>  $itemIds */
    public function __construct(string $message, public readonly array $itemIds)
    {
        parent::__construct($message);
    }
}
