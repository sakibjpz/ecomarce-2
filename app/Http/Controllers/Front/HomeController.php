<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::where('is_active', 1)->get();
        $featuredProducts = Product::where('is_active', 1)->where('is_featured', 1)->get();

        return view('front.home', compact('categories', 'featuredProducts'));
    }
}
