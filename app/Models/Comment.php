<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory; # Import the HasFactory class

class Comment extends Model
{
    //
    use HasFactory;

    protected $table = 'comments'; # Interact with the job_listings table
    protected $fillable = ['content', 'user_id', 'post_id']; # The columns that can be filled
    protected $guarded = []; # The columns that are not mass assignable

    public function user(){
        return $this->belongsTo(User::class); // A comment belongs to a user
    }

    public function post(){
        return $this->belongsTo(Post::class); // A comment belongs to a post
    }

}
