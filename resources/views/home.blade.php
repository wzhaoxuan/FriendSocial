<!--Always start the x DASH for unique HTML tags to avoid interfere existing one-->
<x-layout>
    <div class="ml-10 flex items-baseline space-x-4">
        <aside class="h-full w-1/5 border border-gray-200 rounded-3xl shadow-lg">
            <h2 class="text-[25px] py-2 sm:px-4 lg:px-8 font-medium text-center">Friends</h2>
            <ul class="sm:px-4 lg:px-6 space-y-4 sm:py-4 lg:px-6">
                <li>
                    Friends 1
                </li>
                <li>
                    Friends 2
                </li>
                <li>
                    Friends 3
                </li>
            </ul>
        </aside>
        <div class="h-full w-full text-center grid place-items-center">
            <h2 class="text-[25px] py-2 font-medium text-center">Recent Posts</h2> 
            <div class="grid grid-cols-1 sm:grid-cols-1 lg:grid-cols-1 gap-x-6 gap-y-6 w-full px-4">
                @foreach ($posts as $post)
                    <div class="bg-gray-800 text-white px-4 py-6 border border-gray-200 rounded-3xl shadow-lg">
                        <div class="flex flex-col justify-between h-full">
                            <!-- Username Section -->
                            <div class="text-left mb-4">
                                <h2 class="text-2xl font-semibold text-blue-500">
                                    {{ $post->user->name }}
                                </h2>
                            </div>
                            
                            <!-- Post Description -->
                            <div class="flex-1 text-left mb-4">
                                <p>{{ $post['description'] }}</p> 
                            </div>

                            <!-- Image Section -->
                            <div class="flex-1 flex items-center justify-center">
                                <img src="{{ asset($post['image']) }}" 
                                    alt="Post Image" 
                                    class="w-full h-auto object-cover rounded-lg">
                            </div>

                            <!-- Action Section -->
                            <div class="grid grid-cols-3 gap-x-6 gap-y-6 mt-4 ">
                                <form method="POST" action="{{ route('likes.store', $post->id) }}">
                                        @csrf
                                        <x-interact-button type="submit" onclick="this.style.color = this.style.color === 'red' ? '' : 'red'">
                                            Like {{ $post->likes->count() }}
                                        </x-interact-button>
                                </form>

                                <x-interact-button onclick="clickComment({{$post->id}})">
                                    Comment
                                </x-interact-button>

                                <x-interact-button>
                                    Share
                                </x-interact-button>
                            </div>

                            <!-- Comments Section -->
                            <div class="text-left mt-4">
                                <h3 class="font-semibold mb-2">Comments</h3>
                                <ul>
                                    @foreach ($post->comments as $comment)
                                        <li class="flex justify-between text-sm">
                                            <button onclick="deleteComment({{$comment->id}}, {{$comment->user_id}})">{{ $comment->content }} - by {{ $comment->user->name }}</button>
                                            @if($comment->user_id === auth()->id())
                                                <button form="delete-comment-{{ $comment->id }}" id="del-comment-{{$comment->id}}" class="text-red-500" style="display: none;">
                                                    DELETE
                                                </button>
                                                <!-- Delete comment form -->
                                                <form action="{{ route('comments.delete', ['post' => $post->id, 'comment' => $comment->id]) }}" method="POST" class="hidden" id="delete-comment-{{ $comment->id }}">
                                                    @csrf
                                                    @method('DELETE')
                                                </form>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                                
                            </div>

                            <div class="mt-2" id="comment-{{$post->id}}" style="display: none;">
                                <form method="POST" action="{{ route('comments.store', $post->id) }}">
                                    @csrf
                                    <x-form-textarea name="content" id="comment" rows="3" placeholder="Comments"></x-form-textarea>
                                    <x-form-button>Send</x-form-button>
                                </form>
                            </div>    
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <script>
        function clickComment(postId) {
            var x = document.getElementById("comment-" + postId);
            if (x.style.display === "none") {
                console.log(postId)
                x.style.display = "block";
            } else {
                x.style.display = "none";
            }
        }

        function deleteComment(commentId, commentUserId) {
            var currentUserId = {{ auth()->id() }};
            
            if (commentUserId === currentUserId) {
                var x = document.getElementById("del-comment-" + commentId);
                if (x.style.display === "none") {
                    x.style.display = "block";
                } else {
                    x.style.display = "none";
                }
            }
        }  
    </script>
</x-layout>