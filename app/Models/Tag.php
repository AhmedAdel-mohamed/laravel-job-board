<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    
    protected $primaryKey = 'id'; // Specify the primary key if it's not 'id'
    protected $keyType = 'string';//
    public $incrementing = false;
    protected $table = 'tag'; // Specify the table name if it doesn't follow Laravel's naming convention
   protected $fillable = ['title']; // Mass assignable attributes

   protected $guarded = ['id']; // Prevent mass assignment of the 'id' field

   public function posts(){
       return $this->belongsToMany(Post::class);
   }
}
