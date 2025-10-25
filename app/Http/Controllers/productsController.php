<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class productsController extends Controller
{
    public function index()
    {
        // Pastikan view 'products.index' ada di resources/views/products/index.blade.php
        return view('products.index');
    }
}
