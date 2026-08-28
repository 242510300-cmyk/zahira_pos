<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisMakanan extends Model
{
    protected $fillable = ['nama'];

    public function produk()
    {
        return $this->hasMany(Produk::class);
    }
}