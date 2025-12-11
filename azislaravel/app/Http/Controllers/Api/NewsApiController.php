<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;

class NewsApiController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->get('category');
        
        $query = News::query();
        
        if ($category && $category !== 'sorotan') {
            $query->where('category', $category);
        }
        
        $news = $query->orderBy('published_at', 'desc')->get();
        
        return response()->json([
            'status' => 'success',
            'data' => $news
        ]);
    }
    
    public function show($id)
    {
        $news = News::with(['comments.user'])->find($id);
        
        if (!$news) {
            return response()->json([
                'status' => 'error',
                'message' => 'News not found'
            ], 404);
        }
        
        return response()->json([
            'status' => 'success',
            'data' => $news
        ]);
    }
    
    public function byCategory($category)
    {
        $query = News::query();
        
        if ($category !== 'sorotan') {
            $query->where('category', $category);
        }
        
        $news = $query->orderBy('published_at', 'desc')->get();
        
        return response()->json([
            'status' => 'success',
            'data' => $news
        ]);
    }
}
