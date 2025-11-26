<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

use function Pest\Laravel\post;

class PostController extends Controller
{
    function index(){
        // Eloquent ORM -> Get all data from database
       $data = Post::cursorPaginate(  5);
       //pass the data to view and return
         return view('post.index', ['posts' => $data, 'pageTitle' => 'Blog ']);
    }

    function show($id){
        $post = Post::find($id);
        return view('post.show', ['post' => $post, 'pageTitle' => $post->title]);
    }

    function create(){
        // $post = Post::create([
        //     'title' => 'My first unique post',
        //     'body' => 'This is the bodyto of my first post.',
        //     'author' => 'Ahmed',
        //     'published' => true,
        // ]);
        post::factory(100)->create();
        return redirect('/blog');
    }

    function delete(){
        Post::destroy(2);
    }
}
