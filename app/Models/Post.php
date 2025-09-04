<?php

# Namespace is a way of encapsulating items so that items with the same name can coexist
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory; # Import the HasFactory class
use Illuminate\Database\Eloquent\Relations\BelongsTo;

# Make a php class into an eloquent model
class Post extends Model{
    use HasFactory; # Use the HasFactory trait

    protected $table = 'posts'; # Interact with the job_listings table

    # Allow all attributes to be mass assignable
    protected $fillable = ['description', 'image', 'user_id']; # The columns that can be filled

    protected $guarded = []; # The columns that are not mass assignable

    public function user(){
        return $this->belongsTo(User::class); // A post belongs to a user
    }

    public function comments(){
        return $this->hasMany(Comment::class); // A post can have many comments
    }

    public function likes(){
        return $this->hasMany(Like::class);
    }


}