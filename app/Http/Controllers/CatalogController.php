<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
{
    $query = Product::with(['category', 'user', 'reviews']);

    if ($request->filled('search')) {
        $query->where(function($q) use ($request) {
            $q->where('title', 'like', '%' . $request->search . '%')
              ->orWhere('description', 'like', '%' . $request->search . '%');
        });
    }

    if ($request->filled('category')) {
        $query->where('category_id', $request->category);
    }

    switch ($request->sort) {
        case 'price_asc':  $query->orderBy('price', 'asc'); break;
        case 'price_desc': $query->orderBy('price', 'desc'); break;
        case 'oldest':     $query->orderBy('created_at', 'asc'); break;
        default:           $query->orderBy('created_at', 'desc');
    }

    $products   = $query->paginate(9);
    $categories = Category::all();

    // Réponse AJAX
    if ($request->ajax()) {
        $html = view('catalog.partials.products', compact('products'))->render();
        return response()->json([
            'html'  => $html,
            'count' => $products->total(),
        ]);
    }

    return view('catalog.index', compact('products', 'categories'));
}

    public function show(Product $product)
    {
        $product->load(['category', 'user', 'reviews.user']);
        return view('catalog.show', compact('product'));
    }
}