<?php

namespace App\Http\Controllers;

use App\Models\Product; // ambil model produk

class HomeController extends Controller
{
    public function index()
    {
        // ambil semua produk dari database
        $products = Product::all();

        // kirim ke view
        return view('home', compact('products'));
    }
}
