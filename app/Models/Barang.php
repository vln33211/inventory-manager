<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class barang extends Model
{
    protected $table = 'barang';
    protected $guarded = [];

    public function kategori() {
        return $this->belongsTo(KategoriBarang::class, 'kategori_id');
    }
    public function user() { 
        return $this->belongsTo(User::class); 
        }
    public function barang() { 
        return $this->belongsTo(Barang::class); 
        }
}
