<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    // All products
    public function index()
    {
        $products = Product::where('is_active', 1)->get();
        return view('front.products.index', compact('products'));
    }

    // Products by category
    public function category($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        $products = $category->products()->where('is_active', 1)->get();
        return view('front.products.index', compact('products', 'category'));
    }

    // Product detail page
    public function show($slug)
    {
        $product = Product::where('slug', $slug)->with('images', 'category', 'brand')->firstOrFail();
        return view('front.products.show', compact('product'));
    }
}
