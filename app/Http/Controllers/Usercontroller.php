<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class Usercontroller extends Controller
{

    public function index()
    {
        $user = User::get();
        return view('user', );
    }

    public function show($id)
    {
          $user = User::findOrFail($id);
        return dd($user);
    }
}
