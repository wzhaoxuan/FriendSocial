<x-layout>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-6">
        @foreach ($posts as $post)
            <a href="/posts/{{ $post['id'] }}" 
               class="bg-gray-800 text-white hover:transform hover:scale-105 block px-4 py-6 border border-gray-200 rounded-3xl shadow-lg">
                <div class="flex flex-col h-full">
                    <!-- Description Section (2) -->
                    <div class="flex items-center justify-center flex-grow-[2]">
                        <p class="text-lg font-semibold">{{ $post['description'] }}</p>
                    </div>

                    <!-- Image Section (6) -->
                    <div class="flex items-center justify-center flex-grow-[6]">
                        <img src="{{ asset($post['image']) }}" 
                             alt="Post Image" 
                             class="w-auto h-auto object-cover mx-auto">
                    </div>

                    <!-- Action Section (1) -->
                    <div class="grid grid-cols-3 gap-x-6 gap-y-6 flex items-center flex-grow-[1] mt-4">
                        <button>
                            Like {{ $post->likes->count() }}
                        </button>
                        <button>
                            Comment
                        </button>
                        <button>
                            Share
                        </button>
                    </div>

                    <!-- Comments Section (3) -->
                    <div class="text-left flex-grow-[3] mt-4">
                        <h3 class="font-semibold mb-2">Comments</h3>
                        <ul>
                            @foreach ($post->comments as $comment)
                                <li>{{ $comment->content }} - by {{ $comment->user->name }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </a>
        @endforeach
    </div>
</x-layout>
