<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $products = Product::latest()->take(4)->get();

        $cartItems = session()->get('cart', []);

        $cartCount = count($cartItems);

        return view('welcome', compact('products', 'cartItems', 'cartCount'));
    }


    public function all()
    {
        $products = Product::latest()->paginate(8);
        return view('all-products', compact('products'));
    }

    public function create()
    {
        return view('register');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6'
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'user',
        ]);

        return redirect()->back()->with('success', 'Registration successful!');
    }
}
