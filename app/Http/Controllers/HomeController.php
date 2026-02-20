<?php
namespace App\Http\Controllers;

use App\Models\{Product, Category};

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts  = Product::active()->featured()->inStock()->with('category')->take(8)->get();
        $newArrivals       = Product::active()->where('is_new_arrival', true)->take(8)->get();
        $categories        = Category::where('is_active', true)->whereNull('parent_id')->take(6)->get();
        $saleProducts      = Product::active()->whereNotNull('sale_price')->take(4)->get();

        return view('frontend.home', compact('featuredProducts', 'newArrivals', 'categories', 'saleProducts'));
    }
}
