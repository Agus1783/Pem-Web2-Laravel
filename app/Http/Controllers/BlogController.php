<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BlogController extends Controller
{
    //
    public function index(){
        return view('blog.pages.home');
    }

    public function about() {
        return view('blog.pages.about');
    }
}
