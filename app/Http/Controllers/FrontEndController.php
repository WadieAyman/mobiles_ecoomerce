<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class FrontEndController extends Controller
{
    //
    public function show_index()
    {
        $products = Product::with(['category','variations'])->latest()->get();
        return response()->view('frondend.index', compact('products'));
    }

    public function show_product($id)
    {
        $product = Product::with(['category','variations'])->findOrFail($id);
        return response()->view('frondend.show',compact('product'));
    }
}
