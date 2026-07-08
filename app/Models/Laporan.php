<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Laporan extends Model
{
    /**
     * Kolom yang dapat diisi secara massal (mass assignment).
     * Pastikan kolom-kolom ini sudah ada di file migrasi.
     */
    protected $fillable = [
        'user_id', 
        'judul', 
        'deskripsi', 
        'foto', 
        'upvotes', 
        'status',
        'balasan', // Menggunakan 'balasan' agar sinkron dengan Controller
    ];

    /**
     * Mendefinisikan relasi: Satu laporan dimiliki oleh satu user.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}