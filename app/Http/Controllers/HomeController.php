<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $categoryFilter = $request->input('category');
        
        // دریافت مقالات با امکان جستجو و فیلتر دسته‌بندی
        $articles = Article::with('category')
            ->when($search, function($query, $search) {
                return $query->where('title', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            })
            ->when($categoryFilter, function($query, $categoryFilter) {
                return $query->where('category_id', $categoryFilter);
            })
            ->latest()
            ->paginate(9);
        
        // دریافت همه دسته‌بندی‌ها با تعداد مقالات هر دسته‌بندی
        $categories = Category::withCount('articles')->get();
        
        return view('home', compact('articles', 'categories', 'search', 'categoryFilter'));
    }
}