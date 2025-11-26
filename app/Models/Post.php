<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;
    use HasUuids;

    protected $primaryKey = 'id'; // Specify the primary key if it's not 'id'
    protected $keyType = 'string';//

    public $incrementing = false; // Specify if the primary key is auto-incrementing
    protected $table = 'post'; // Specify the table name if it doesn't follow Laravel's naming convention
   protected $fillable = [
       'title',
       'body',
       'author',
       'published',
   ]; // Mass assignable attributes

   protected $guarded = ['id']; // Prevent mass assignment of the 'id' field

    public function comments(){
         return $this->hasMany(Comment::class);
    }

    public function tags(){
        return $this->belongsToMany(Tag::class);
    }
}
