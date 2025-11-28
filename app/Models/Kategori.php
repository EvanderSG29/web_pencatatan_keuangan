<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $table = 'tb_kategori';
    protected $primaryKey = 'id_kategori';
    protected $fillable = ['nama_kategori'];

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class, 'id_kategori', 'id_kategori');
    }
}
