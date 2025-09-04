<x-layout>
    <form method="POST" action="/posts/{{$post->id}}"> <!-- Persist a job update -->
        @csrf   
        @method('PATCH') <!-- Use PATCH method to update the resource -->
        <div class="space-y-12">
            <div class="border-b border-gray-900/10 pb-12">
                <!-- Post Description -->
                <div class="col-span-full">
                    <label for="description" class="block text-sm font-medium text-gray-900">Description</label>
                    <div class="mt-2">
                        <textarea 
                            name="description" 
                            id="description" 
                            rows="3" 
                            class="text-black block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline outline-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:outline-indigo-600 sm:text-sm"
                            value="{{$post->description}}"
                            required>{{$post->description}}</textarea>
                    </div>
                    @error('description')
                        <p class="text-xs text-red-500 font-semibold mt-1">{{$message}}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="mt-6 flex items-center justify-between gap-x-6 ml-4 mr-4">
            <div class="flex items-center">
                <!-- Delete Button -->
                <button form="delete-job-form" class="text-red-500 font-bold">Delete</button>
            </div>
            <div class="flex items-center gap-x-6">
                <!-- Cancel Button -->
                <a href="/posts/{{$post->id}}" class="text-sm font-semibold text-gray-900">Cancel</a>
                <!-- Update Button -->
                <div>
                    <button type="submit" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                        Update
                    </button>
                </div>
            </div>
        </div>
    </form>

    <!-- Hidden Delete Form -->
    <form action="/posts/{{$post->id}}" method="POST" class="hidden" id="delete-job-form">
        @csrf
        @method('DELETE')
    </form>
</x-layout>
