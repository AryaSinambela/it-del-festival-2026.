<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    // Mengizinkan kolom-kolom ini diisi data secara massal
    protected $fillable = ['title', 'content', 'image'];
}