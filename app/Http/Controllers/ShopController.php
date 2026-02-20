<?php
namespace App\Http\Controllers;

use App\Models\{Product, Category, Brand};
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::active()->with(['category', 'brand']);

        // Filter by category
        if ($request->category) {
            $category = Category::where('slug', $request->category)->firstOrFail();
            $query->where('category_id', $category->id);
        }

        // Filter by brand
        if ($request->brand) {
            $query->whereHas('brand', fn($q) => $q->where('slug', $request->brand));
        }

        // Filter by price
        if ($request->min_price) $query->where('price', '>=', $request->min_price);
        if ($request->max_price) $query->where('price', '<=', $request->max_price);

        // Filter by size
        if ($request->size) {
            $query->whereJsonContains('sizes', $request->size);
        }

        // Filter by color
        if ($request->color) {
            $query->whereJsonContains('colors', $request->color);
        }

        // Search
        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Sort
        match($request->sort) {
            'price_low'  => $query->orderBy('price', 'asc'),
            'price_high' => $query->orderBy('price', 'desc'),
            'newest'     => $query->latest(),
            'popular'    => $query->orderByDesc('views'),
            default      => $query->latest(),
        };

        $products   = $query->paginate(16)->withQueryString();
        $categories = Category::where('is_active', true)->get();
        $brands     = Brand::where('is_active', true)->get();

        return view('frontend.shop', compact('products', 'categories', 'brands'));
    }

    public function show($slug)
    {
        $product = Product::where('slug', $slug)->active()->with(['images', 'category', 'brand', 'reviews.user'])->firstOrFail();
        $product->increment('views');

        $relatedProducts = Product::active()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        return view('frontend.product-detail', compact('product', 'relatedProducts'));
    }
}
