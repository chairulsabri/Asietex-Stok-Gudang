<?php

namespace App\Exceptions;

use RuntimeException;

/** Transaksi ditolak karena aturan stok. Pesannya ditampilkan apa adanya ke petugas. */
class StockException extends RuntimeException
{
}
