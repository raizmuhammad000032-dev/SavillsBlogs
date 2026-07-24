<?php

namespace App\Http\Controllers;namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
class FrontController extends Controller
{
    //

    public function index()
    {
        $posts = \App\Models\Post::latest()->get();

        return view('front.index', compact('posts'));
    }
}
