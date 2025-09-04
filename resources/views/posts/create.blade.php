<x-layout>
    <form method="POST" action="/posts" enctype="multipart/form-data"> <!-- Persist a new job to the database -->
        @csrf        
    <div class="space-y-12">
    <div class="border-b border-gray-900/10 pb-12">
      <h2 class="text-4xl font-medium text-gray-900 text-center">New Post</h2>
      <p class="mt-1 text-sm text-gray-600 text-center">This information will be displayed publicly so be careful what you share.</p>

      <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">
                <!-- About Field -->
                <x-form-field>
                    <div class="mt-2">
                           <x-form-textarea name="description" id="description" rows="3" placeholder="Write down your feelings..."></x-form-textarea>
                    </div>                      
                    <x-form-error name="description" />
                </x-form-field>
        <div class="col-span-full">
            <label for="cover-photo" class="block text-sm/6 font-medium text-gray-900">Cover photo</label>
            <div class="mt-2 flex justify-center rounded-lg border border-dashed border-gray-900/25 px-6 py-10">
                <div class="text-center">
                    <svg class="mx-auto size-12 text-gray-300" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon">
                        <path fill-rule="evenodd" d="M1.5 6a2.25 2.25 0 0 1 2.25-2.25h16.5A2.25 2.25 0 0 1 22.5 6v12a2.25 2.25 0 0 1-2.25 2.25H3.75A2.25 2.25 0 0 1 1.5 18V6ZM3 16.06V18c0 .414.336.75.75.75h16.5A.75.75 0 0 0 21 18v-1.94l-2.69-2.689a1.5 1.5 0 0 0-2.12 0l-.88.879.97.97a.75.75 0 1 1-1.06 1.06l-5.16-5.159a1.5 1.5 0 0 0-2.12 0L3 16.061Zm10.125-7.81a1.125 1.125 0 1 1 2.25 0 1.125 1.125 0 0 1-2.25 0Z" clip-rule="evenodd" />
                    </svg>
                    <div class="mt-4 flex text-sm/6 text-gray-600">
                        <x-form-label for="file_upload">
                            <span>Upload a file</span>
                            <input id="file_upload" name="file_upload" type="file" class="sr-only">
                        </x-form-label>
                        <p class="pl-1">or drag and drop</p>
                    </div>
                    <p class="text-xs/5 text-gray-600">PNG, JPG, GIF up to 10MB</p>
                </div>
            </div>
            @error('file_upload')
                    <p class="text-xs text-red-500 font-semibold mt-1">{{$message}}</p>
                @enderror
        </div>
      </div>
    </div>

        <!-- Form Actions -->
        <div class="mt-6 flex items-center justify-end gap-x-6">
            <a href="/posts" class="text-sm font-semibold text-gray-900">Cancel</a>
            <x-form-button>Upload</x-form-button>
        </div>
    </form>
</x-layout>
