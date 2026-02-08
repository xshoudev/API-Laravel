<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    /** @use HasFactory<\Database\Factories\ProductFactory> */

    // Estos campos pueden asignarse de forma masiva
    // (por ejemplo, cuando se recibe un request completo desde la API)
    protected $fillable = [
        'name',
        'description',
        'price',
    ];

    use HasFactory;
}
