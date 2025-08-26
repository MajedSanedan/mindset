<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class colorController extends Controller
{
    protected $color;
    //
    public function index()
    {
        
        return view('index');

    }


    public function showColor($color)
    {
        return view('color', ['color' => $color]);
    }
}
