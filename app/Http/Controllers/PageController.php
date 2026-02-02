<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home(){
        return view('Web.home');
    }
    public function dash(){
        return view('welcome');
    }
}
