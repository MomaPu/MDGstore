<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        $products = Product::active()->limit(6)->get();
        $reviews = Review::approved()->limit(3)->get();

        return view('home', compact('products', 'reviews'));
    }
}
