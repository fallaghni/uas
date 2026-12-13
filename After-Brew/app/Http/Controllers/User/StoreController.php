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

        $query = Product::with('category');

        if ($search) {
            $query->where('name', 'LIKE', '%' . $search . '%');
        }

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        $products = $query->latest()->get();
        $categories = Category::all();

        return view('user.store.index', compact('products', 'categories', 'search', 'categoryId'));
    }
}