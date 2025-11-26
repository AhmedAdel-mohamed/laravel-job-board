<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;

use function Pest\Laravel\post;

class CommentController extends Controller
{
    function index(){
        // Eloquent ORM -> Get all data from database
       $data = Comment::all();
       //pass the data to view and return
         return view('comment.index', ['comments' => $data, 'pageTitle' => 'Blog ']);
    }

  
    function create(){
         Comment::create([
             'author' => 'Ahmed',
             'content' => 'This is the bodyto of my first post.',
            'post_id' => 2
        ]);
        return redirect('/comments');
    }
}
