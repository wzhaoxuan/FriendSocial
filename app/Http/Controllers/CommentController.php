<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Comment;

class CommentController extends Controller
{
    //

    public function store(Post $post)
    {

        $post->comments()->create([
            'content' => request('content'),
            'user_id' => auth()->id(),
        ]);

        return back();
    }

    public function index(Post $post)
    {
        return view('post.comments', [
            'post' => $post,
            'comments' => $post->comments()->with('user')->latest()->get(),
        ]);
    }

    public function destroy(Post $post, Comment $comment)
    {
        // Ensure that the user is the owner of the comment or admin
        if ($comment->user_id === auth()->id()) {
            $comment->delete();
        }

        // Redirect back after deletion
        return back();
    }
}
