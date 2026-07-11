<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index()
    {
        // Mengambil semua artikel dari database
        $articles = Article::latest()->get();
        
        // Mengirim data ke view berita
        return view('berita', compact('articles'));
    }
}