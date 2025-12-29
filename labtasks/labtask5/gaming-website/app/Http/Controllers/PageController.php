<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| PageController
|--------------------------------------------------------------------------
| This controller handles frontend pages
| for the Gaming Website.
|--------------------------------------------------------------------------
*/

class PageController extends Controller
{
    // Function to load Home Page
    public function home()
    {
        return view('home');
    }

    // Function to load About Page
    public function about()
    {
        return view('about');
    }

    // Function to load Contact Page
    public function contact()
    {
        return view('contact');
    }
}
