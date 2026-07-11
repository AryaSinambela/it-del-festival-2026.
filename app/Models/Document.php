<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    Schema::create('documents', function (Blueprint $table) {
    $table->id();
    $table->string('name'); // Judul Panduan/Booklet
    $table->string('file_path'); // Tempat menyimpan file berkasnya
    $table->string('category'); // Kategori (Panduan, Surat Resmi, dll)
    $table->timestamps();
});
}
