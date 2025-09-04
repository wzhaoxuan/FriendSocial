<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Like;

class LikeController extends Controller
{
    //
    public function store(Post $post)
    {
        $existingLike = $post->likes()->where('user_id', auth()->id())->first();

        if ($existingLike) {
            // If the like exists, delete it (unlike)
            $existingLike->delete();
            return back();
        }

        // Otherwise, create a new like
        $post->likes()->create([
            'user_id' => auth()->id(),
        ]);

        return back();
    }

    public function index(Post $post)
    {
        return view('post.likes', [
            'post' => $post,
            'likes' => $post->comments()->with('user')->latest()->get(),
        ]);
    }

    public function destroy(Post $post, Like $like)
    {
        // Ensure that the user is the owner of the comment or admin
        if ($like->user_id === auth()->id()) {
            $like->delete();
        }

        // Redirect back after deletion
        return back();
    }
}
