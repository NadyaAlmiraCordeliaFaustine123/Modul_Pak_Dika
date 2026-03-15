<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Category;
use App\Models\Transactions;

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'stock',
        'image'
    ];

public function category()
{
    return $this->belongsTo(Category::class);
}

public function transactions()
{
    return $this->hasMany(Transactions::class);
}
}


