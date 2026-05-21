<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Product;
use App\Models\Category;
use App\Http\Controllers\Controller;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::latest()->get();

        $featuredProducts = Product::with('images')
            ->where('featured', true)
            ->latest()
            ->take(8)
            ->get();

        $latestProducts = Product::with('images')
            ->latest()
            ->take(8)
            ->get();

        return view('frontend.home', compact(
            'categories',
            'featuredProducts',
            'latestProducts'
        ));
    }
}