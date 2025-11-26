<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    
        protected $primaryKey = 'id'; // Specify the primary key if it's not 'id'
    protected $keyType = 'string';//

    public $incrementing = false;
    protected $table = 'comment';
    protected $fillable = [ 'author', 'content', 'post_id'];
    protected $guarded = ['id'];

    public function post(){
        return $this->belongsTo(Post::class);
    }
}


