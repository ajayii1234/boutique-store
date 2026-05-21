<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlist = session()->get('wishlist', []);

        return view('frontend.wishlist', compact('wishlist'));
    }

    public function add($id)
    {
        $product = Product::with('images')
            ->findOrFail($id);

        $wishlist = session()->get('wishlist', []);

        if (!isset($wishlist[$id])) {

            $wishlist[$id] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->discount_price ?? $product->price,
                'image' => optional(
                    $product->images->first()
                )->image,
            ];
        }

        session()->put('wishlist', $wishlist);

        return redirect()
            ->back()
            ->with('success', 'Added to wishlist');
    }

    public function remove($id)
    {
        $wishlist = session()->get('wishlist', []);

        if (isset($wishlist[$id])) {

            unset($wishlist[$id]);

            session()->put('wishlist', $wishlist);
        }

        return redirect()
            ->back()
            ->with('success', 'Removed from wishlist');
    }
}