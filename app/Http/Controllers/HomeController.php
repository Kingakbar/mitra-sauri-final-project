<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Gallery;
use App\Http\Controllers\Controller;

class HomeController extends Controller
{
    public function getData()
    {
        $galleries = Gallery::latest()->get();
        $articles = Article::published()->latest()->take(12)->get();
        return view('pages.home_page', compact('articles', 'galleries'));
    }

    public function detailArtikel($slug)
    {

        $article = Article::published()
            ->where('slug', $slug)
            ->firstOrFail();


        $article->increment('views');


        $relatedArticles = Article::published()
            ->where('id', '!=', $article->id) // jangan tampilkan artikel yang sama
            ->latest()
            ->take(3)
            ->get();

        return view('pages.detail_artikel', compact('article', 'relatedArticles'));
    }
}
