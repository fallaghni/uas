<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $query = Category::query();

        if ($search) {
            $query->where('name', 'LIKE', '%' . $search . '%');
        }

        $categories = $query->latest()->get();
        return view('admin.categories.index', compact('categories', 'search'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:100',
            'description' => 'nullable|string',
        ]);
        $data['slug'] = Str::slug($data['name']) . '-' . Str::random(4);
        Category::create($data);

        return back()->with('success', 'Kategori berhasil ditambah.');
    }

    public function destroy(Category $category)
    {
        $category->delete();
        return back()->with('success', 'Kategori dihapus.');
    }
}