<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function toggle(Product $product)
    {
        $user = auth()->user();
        
        // toggle() metodu: Əgər favoridə varsa silir, yoxdursa əlavə edir
        $user->favoriteProducts()->toggle($product->id);

        return redirect()->back();
    }

    public function index()
{
    $products = auth()->user()->favoriteProducts()->latest()->get();
    return view('frontend.favorites', compact('products'));
}
}