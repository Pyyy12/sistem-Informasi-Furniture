<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['user_id', 'furniture_id', 'jumlah', 'total_harga', 'status'])]
class Order extends Model
{
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function furniture(): BelongsTo
    {
        return $this->belongsTo(Furniture::class);
    }

    // Relasi ke Surat Jalan
    public function suratJalan(): HasOne
    {
        return $this->hasOne(SuratJalan::class);
    }
}