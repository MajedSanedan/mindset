<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;

use Illuminate\Http\Request;

use function Laravel\Prompts\alert;

class PostController extends Controller
{
  public function __construct()
  {
    $this->middleware('auth');
  }
  public function index()
  {
    $posts = Post::all();
    return view('posts.index', compact('posts'));
  }
    public function create()
    {
       $categories = Category::all();
        return view('posts.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|min:3',
            'content' => 'required|min:10',
            'category_id' => 'required|exists:categories,id',
        ]);

        Post::create([
            'title'=>$request->title,
            'content'=>$request->content,
            'category_id'=>$request->category_id,

        ]);

        return redirect()->route('posts.index')->with('success', 'Post created successfully.');
    }

    

}
