<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class ProductController extends Controller
{
    public function index()
    {
        $response = Http::get(
            'http://127.0.0.1:8001/api/products'
        );

        $products = $response->json('data', []);

        // API data ko objects mein convert kar rahe hain
        // taake Blade mein $food->name etc. work kare.
        $foods = collect($products)->map(function ($product) {
            return (object) $product;
        });

        return view('menu', compact('foods'));
    }
}
