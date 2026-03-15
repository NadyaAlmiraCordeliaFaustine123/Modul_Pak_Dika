<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Item;

class Transaction extends Model
{
    use HasFactory;

    // Field yang boleh diisi mass assignment
    protected $fillable = [
        'user_id',
        'item_id',
        'borrow_date',
        'return_date'
    ];

    // ==========================
    // RELASI
    // ==========================

    // Transaksi milik 1 user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Transaksi milik 1 item
    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    // ==========================
    // MUTATORS / ACCESSORS (opsional)
    // ==========================

    // Bisa otomatis format tanggal jika mau
    protected $casts = [
        'borrow_date' => 'date:Y-m-d',
        'return_date' => 'date:Y-m-d',
    ];
}