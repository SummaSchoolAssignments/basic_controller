<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function about()
    {
        return view('about_us');
    }

    public function contact()
    {
        return view('contact');
    }

    public function team()
    {
        return view('our_team');
    }
}
