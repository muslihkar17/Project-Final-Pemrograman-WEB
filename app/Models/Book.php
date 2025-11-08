<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    // Nama tabel (opsional jika sesuai konvensi Laravel)
    protected $table = 'books';

    // Kolom yang dapat diisi secara massal (fillable)
    protected $fillable = [
        'title',
        'author',
        'publisher',
        'year',
        'category',
        'quantity',
    ];
}
