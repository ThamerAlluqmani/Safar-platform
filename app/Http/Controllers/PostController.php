<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class PostController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except('show', 'index');
    }

    public function index(){

        return view('posts.index', [
            'posts' => Post::with('category')->latest()->filter(request([
                'search',
                'category'
            ]))->paginate(6)->withQueryString(),
            'categories' => Category::get(),
        ]);
    }

    public function create()
    {
        return view('posts.create', [
            'categories' => Category::get()
        ]);
    }
    public function store(){
        $attributes = request()->validate([
            'title' => ['required', 'string'],
            'description' => ['required', 'string'],
            'category_id' => ['required' , Rule::exists('categories' , 'id')],
            'thumbnail' => ['image']
        ]);

        $attributes['user_id'] = Auth::id();
        if (request()->hasFile('thumbnail')){
            $path = request()->file('thumbnail')->store('public/thumbnails');
            $path = str_replace('public/', '', $path);
            $attributes['thumbnail'] =  $path;
        }
        Post::create($attributes);
        return redirect('/')->with('success', 'التجربة بنجاح');
    }

    public function show(Post $post){
        return view('posts.show' , [
            'post' => $post,
            'comments' =>  $post->comments
        ]);
    }

    public function edit(Post $post){
        if (Auth::id() != $post->user_id) {
            return abort(Response::HTTP_UNAUTHORIZED);
        }
        return view('posts.edit', [
            'post' => $post,
            'categories' => Category::get()
        ]);
    }
    public function update(Post $post){
        if (Auth::id() != $post->user_id) {
            return abort(Response::HTTP_UNAUTHORIZED);
        }
        $attributes = request()->validate([
            'title' => ['required', 'string'],
            'description' => ['required', 'string'],
            'category_id' => ['required' , Rule::exists('categories' , 'id')],
            'thumbnail' => ['image']
        ]);
        if (request()->hasFile('thumbnail')){
            $path = request()->file('thumbnail')->store('public/thumbnails');
            $path = str_replace('public/', '', $path);
            $attributes['thumbnail'] =  $path;
        }

        $post->update($attributes);

        return view('posts.show', [
            'post' => $post,
            'categories' => Category::get(),
            'comments' =>  $post->comments
        ]);
    }

    public function destroy(Post $post){
        $post->delete();
        return back()->with('success' , 'حذف المقالة بنجاح');
    }
}
