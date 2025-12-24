<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tabungan extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'jumlah',
        'user_id',
        'icon',
    ];

    protected $casts = [
        'jumlah' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class);
    }

    public function sharedUsers()
    {
        return $this->belongsToMany(User::class, 'tabungan_user')
                    ->withPivot('role')
                    ->withTimestamps();
    }
}
