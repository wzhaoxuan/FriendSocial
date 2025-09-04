@can('show-post', $post) <!--Check if the user can update the post-->
    <x-layout>
        <div class="flex flex-col items-center space-y-6">
            <h1 class="text-3xl font-bold text-gray-800">Post</h1>
            
            <!-- Description -->
            <p class="text-lg text-gray-600 text-center w-full max-w-lg">
                {{ $post->description }}
            </p>
            
            <!-- Image -->
            <div class="w-full max-w-lg flex items-center justify-center">
                <img src="{{ asset($post->image) }}" 
                    alt="Post Image" 
                    class="w-full h-auto object-cover rounded-lg shadow-lg">
            </div>
            
            <!-- Edit Button -->
            @can('update-post', $post) <!--Check if the user can update the post-->
                <div class="mt-6">
                    <x-button href="/posts/{{ $post->id }}/edit"> <!--Accessing the id as object property-->
                        Edit Post
                    </x-button>
                </div>
            @endcan
        </div>
    </x-layout>
@endcan
