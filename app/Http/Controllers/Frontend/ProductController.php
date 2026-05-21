<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Product;
use App\Http\Controllers\Controller;

class ProductController extends Controller
{
    public function show($slug)
    {
        $product = Product::with(['images', 'category'])
            ->where('slug', $slug)
            ->firstOrFail();

        $product->increment('views');

        $relatedProducts = Product::with('images')
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        return view('frontend.product-details', compact(
            'product',
            'relatedProducts'
        ));
    }
}