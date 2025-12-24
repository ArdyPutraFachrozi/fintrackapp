<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'jumlah',
        'tabungan_id',
        'tipe',
        'transaction_id',
        'card',
        'tanggal',
        'icon',
    ];

    protected $casts = [
        'jumlah' => 'decimal:2',
        'tanggal' => 'datetime',
    ];

    public function tabungan()
    {
        return $this->belongsTo(Tabungan::class);
    }
}
