<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nama_barang', 'kategori', 'deskripsi', 'harga', 'stok', 'gambar'])]
class Furniture extends Model
{
    // Tambahkan baris ini untuk memberitahu Laravel nama tabel yang benar
    protected $table = 'furnitures'; 

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}