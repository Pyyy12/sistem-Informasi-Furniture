<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['no_surat_jalan', 'order_id', 'tanggal_kirim', 'kurir', 'plat_nomor'])]
class SuratJalan extends Model
{
    // Menghindari error pluralisasi (SuratJalans)
    protected $table = 'surat_jalans';

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}