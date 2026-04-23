<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class ProductApiController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'user', 'reviews']);

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        switch ($request->sort) {
            case 'price_asc':  $query->orderBy('price', 'asc'); break;
            case 'price_desc': $query->orderBy('price', 'desc'); break;
            case 'oldest':     $query->orderBy('created_at', 'asc'); break;
            default:           $query->orderBy('created_at', 'desc');
        }

        $products = $query->paginate(9);

        return response()->json([
            'total'    => $products->total(),
            'page'     => $products->currentPage(),
            'products' => $products->map(fn($p) => [
                'id'          => $p->id,
                'title'       => $p->title,
                'description' => $p->description,
                'price'       => $p->price,
                'image'       => $p->image ? asset('storage/' . $p->image) : null,
                'category'    => $p->category->name,
                'vendor'      => $p->user->name,
                'rating'      => round($p->reviews->avg('rating'), 1),
                'reviews'     => $p->reviews->count(),
            ])
        ]);
    }

    public function show($id)
    {
        $product = Product::with(['category', 'user', 'reviews.user'])->findOrFail($id);

        return response()->json([
            'id'          => $product->id,
            'title'       => $product->title,
            'description' => $product->description,
            'price'       => $product->price,
            'image'       => $product->image ? asset('storage/' . $product->image) : null,
            'category'    => $product->category->name,
            'vendor'      => $product->user->name,
            'rating'      => round($product->reviews->avg('rating'), 1),
            'reviews'     => $product->reviews->map(fn($r) => [
                'user'    => $r->user->name,
                'rating'  => $r->rating,
                'comment' => $r->comment,
                'date'    => $r->created_at->format('d/m/Y'),
            ]),
        ]);
    }

    public function categories()
    {
        $categories = Category::withCount('products')->get();
        return response()->json($categories->map(fn($c) => [
            'id'             => $c->id,
            'name'           => $c->name,
            'products_count' => $c->products_count,
        ]));
    }

    public function wishlist(Request $request)
    {
        $wishlists = $request->user()->wishlists()->with('product.category')->get();
        return response()->json($wishlists->map(fn($w) => [
            'id'    => $w->product->id,
            'title' => $w->product->title,
            'price' => $w->product->price,
            'image' => $w->product->image ? asset('storage/' . $w->product->image) : null,
        ]));
    }

    public function wishlistToggle(Request $request)
    {
        $request->validate(['product_id' => 'required|exists:products,id']);

        $existing = Wishlist::where('user_id', $request->user()->id)
                            ->where('product_id', $request->product_id)
                            ->first();

        if ($existing) {
            $existing->delete();
            return response()->json(['in_wishlist' => false, 'message' => 'Retiré des favoris.']);
        }

        Wishlist::create([
            'user_id'    => $request->user()->id,
            'product_id' => $request->product_id,
        ]);

        return response()->json(['in_wishlist' => true, 'message' => 'Ajouté aux favoris !']);
    }
}