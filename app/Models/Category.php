<?php

namespace App\Models;

/** Kategori barang, misalnya Kertas atau Alat Tulis. */
class Category extends MasterData
{
    protected $fillable = ['name', 'is_active'];
}
