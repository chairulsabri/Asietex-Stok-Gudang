<?php

namespace App\Models;

/** Supplier asal barang masuk. Transaksi menyimpan nama supplier sebagai teks. */
class Supplier extends MasterData
{
    protected $fillable = ['name', 'phone', 'address', 'is_active'];
}
