<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->get('category', 'sorotan');
        
        $query = News::query();
        
        if ($category !== 'sorotan') {
            $query->where('category', $category);
        }
        
        $news = $query->orderBy('published_at', 'desc')->get();
        
        return view('news.index', compact('news', 'category'));
    }
    
    public function show(News $news)
    {
        $news->load(['comments.user']);
        return view('news.show', compact('news'));
    }
}
