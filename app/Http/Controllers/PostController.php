<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Support\Facades\Auth;


class PostController extends Controller
{
    //
    public function home(){
        return view('home', [
            'posts' => Post::with(['user', 'comments'])->latest()->get() # Display all posts with the user relationship
        ]);
    }

    public function index(){
        return view('posts.index', [
            'posts' => Post::where('user_id', auth()->id())->with('comments')->latest()->get() # Display the posts for the currently logged-in user
        ]);
    }

    public function create(){
        return view('posts.create');
    }

    public function show(Post $post){  
        return view('posts.show', ['post' => $post]);
    }

    public function store(){
        // Validate the uploaded file and description
        request()->validate(
            [
                'file_upload' => [
                    'required', 
                    'image', 
                    'mimes:jpg,jpeg,png,gif', 
                    'max:10240', // Validate file type and size
                ],
            ],
            [
                'file_upload.required' => 'Please upload an image.', // Custom error message for file
                'file_upload.image' => 'The uploaded file must be an image.', 
                'file_upload.mimes' => 'Only JPG, JPEG, PNG, and GIF formats are allowed.',
                'file_upload.max' => 'The image size must not exceed 10MB.',
            ]
        );

        // Handle file upload
        $imagePath = null;
        if (request()->hasFile('file_upload')) {
            $imagePath = request()->file('file_upload')->store('uploads', 'public');
        }

        // Create the post, including the image path
        Post::create([
            'description' => request('description'),
            'image' => $imagePath, // Save the image path in the database
            'user_id' => Auth::id(), // Associate with the currently logged-in user
        ]);

        return redirect('/posts'); // Redirect to the posts index after creating
    }

    public function edit(Post $post){
        # Use the first() method to find the first element in the array that passes a given truth test
        return view('posts/edit', ['post' => $post]); # Pass the post to the view 'posts'
    }

    public function update(Post $post){
        $post->update([
            'description' => request('description'),
        ]);
        return redirect('/posts');
    }


    public function destroy(Post $post){
        //authorize
        $post->delete();
        //persist
        return redirect('/posts');

    }
}
