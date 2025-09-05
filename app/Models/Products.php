<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Products extends Model
{
    use HasFactory;

    protected $table = 'products'; // Nama tabel di database
    protected $fillable = ['code', 'name', 'unit_code', 'category_code', 'price'];
}

