<?php

namespace App\Models;

/** Satuan barang, misalnya pcs, rim, atau box. Barang menyimpan nama satuannya. */
class Unit extends MasterData
{
    protected $fillable = ['name', 'is_active'];
}
