<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Product;
use App\Models\Category;
use App\Models\CategoryClick;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class Categoryfront extends Controller
{
    public function show(Request $request, $slug)
    {
        $category = Category::where('slug', $slug)
            ->firstOrFail();

        // Track category clicks
        CategoryClick::create([
            'category_id' => $category->id,
            'ip_address' => $request->ip(),
        ]);

        $products = Product::with('images')
            ->where('category_id', $category->id);

        /*
        |--------------------------------------------------------------------------
        | SEARCH
        |--------------------------------------------------------------------------
        */

        if ($request->filled('search')) {

            $products->where('name', 'LIKE', '%' . $request->search . '%');
        }

        /*
        |--------------------------------------------------------------------------
        | SORTING
        |--------------------------------------------------------------------------
        */

        switch ($request->sort) {

            case 'popular':
                $products->orderBy('views', 'desc');
                break;

            case 'price_low':
                $products->orderBy('price', 'asc');
                break;

            case 'price_high':
                $products->orderBy('price', 'desc');
                break;

            default:
                $products->latest();
                break;
        }

        /*
        |--------------------------------------------------------------------------
        | PAGINATION
        |--------------------------------------------------------------------------
        */

        $products = $products->paginate(8);

        return view('frontend.category-products', compact(
            'category',
            'products'
        ));
    }
}