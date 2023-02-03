<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use App\Models\Comment;
use Illuminate\Http\Request;

class PostController extends Controller
{
    //
    public function index(){

        return view('posts.index', [
            'posts' => Post::with('category')->latest()->filter(request([
                'search',
                'category'
            ]))->paginate(6)->withQueryString(),
            'categories' => Category::get(),
        ]);
    }

    public function show(Post $post){
        return view('posts.show' , [
            'post' => $post,
            'comments' =>  $post->comments
        ]);
    }
}
