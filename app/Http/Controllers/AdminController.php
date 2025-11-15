<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $products = Product::paginate(5); // show 10 records per page
        return view('admin.dashboard', compact('products'));
    }
}
