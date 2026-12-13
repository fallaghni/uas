<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $categoryId = $request->query('category');

        $products = Product::with('category')
            ->when($search, fn($q) => $q->where('name', 'LIKE', "%{$search}%"))
            ->when($categoryId, fn($q) => $q->where('category_id', $categoryId))
            ->latest()
            ->get();

        $categories = Category::all();

        return view('user.store.index', compact('products', 'categories', 'search', 'categoryId'));
    }
}