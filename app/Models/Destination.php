<?php

namespace App\Models;

/** Tujuan barang keluar, misalnya Toko depan. Transaksi menyimpan nama tujuan sebagai teks. */
class Destination extends MasterData
{
    protected $fillable = ['name', 'note', 'is_active'];
}
