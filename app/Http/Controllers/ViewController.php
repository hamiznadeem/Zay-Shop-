<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ViewController extends Controller
{
    public function view_home () {
        return view('welcome');
    }

    public function view_about () {
        return view('about');
    }

    public function view_contact () {
        return view('contact');
    }

    public function view_shop () {
        return view('shop');
    }

    public function view_product ($product = null) {
        return view('product', ['product' => $product]);
    }

    public function view_dashboard () {
        return view('admin.dashboard');
    }

}
