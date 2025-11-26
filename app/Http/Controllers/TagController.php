<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\Request;

use function Pest\Laravel\post;

class TagController extends Controller
{
    function index(){
        // Eloquent ORM -> Get all data from database
       $data = Tag::all();
       //pass the data to view and return
         return view('tag.index', ['tags' => $data, 'pageTitle' => 'tags ']);
    }



    function create(){
             Tag::create([
            'title' => 'aaaa',
           
        ]);
        return redirect('/tags');
    }

    function testManyToMany(){
    //     $post1 = post::find(1);
    //     $post4 = post::find(4);


    //     $post1->tags()->attach([1]);
    //     $post4->tags()->attach([1,2]);

    //     return response()->json([
    //         'post15' => $post1->tags,
    //         'post4' => $post4->tags,
    //     ]);

     $tag = Tag::find(1);
     $tag->posts()->attach(5); // get all posts related to this tag
    return response()->json([
        'tag' => $tag,
        'posts' => $tag->posts,
    ]);
    }

   
}
