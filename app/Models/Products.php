<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Products extends Model
{
    use HasFactory;

    //set kolom apa saja yang bisa dilakukan insert secara langsung
    protected $fillable = ['products_name','products_type','products_price','expired_at'];
}
