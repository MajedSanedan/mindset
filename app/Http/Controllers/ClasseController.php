<?php

namespace App\Http\Controllers;

use App\Models\Classe;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ClasseController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {
        $classes = Classe::all();
        return view('classes.index', compact('classes'));
    }

    public function delete(Classe $classe)
    {
      
        $classe->delete();

        return redirect()->route('classes.index')->with('success', 'Class deleted successfully.');
    }
}
