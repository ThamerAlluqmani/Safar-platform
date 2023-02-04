<x-layout>
    <section class="px-6 py-8 mx-auto max-w-2xl">
        <h1 class="text-lg font-bold mb-5">
            نشر تجربة جديدة
        </h1>
        <div class="border border-gray-200 p-6 rounded-xl">

            <form action="{{ route('posts.store') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="mb-6">
                    <label for="title" class="block mb-2 uppercase font-bold text-xs text-gray-700">العنوان</label>
                    <input class="border border-gray-400 p-2 w-full"
                           type="text"
                           name="title"
                           value="{{ old('title') }}"
                           id="title"
                           required
                    >
                    @error('title')
                    <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-6">
                    <label for="description"
                           class="block mb-2 uppercase font-bold text-xs text-gray-700">المحتوى</label>
                    <textarea class="border border-gray-400 p-2 w-full"
                              cols="30"
                              rows="10"
                              type="text"
                              name="description"
                              id="description"
                              required>{{ old('description') }}</textarea>
                    @error('description')
                    <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-6">
                    <label for="category" class="block mb-2 uppercase font-bold text-xs text-gray-700">التصنيف</label>
                    <select class="border border-gray-400 p-2 w-full"
                            type="text"
                            name="category_id"
                            id="category"
                            required
                    >
                        @foreach($categories as $category)
                            <option
                                value="{{ $category->id }}"
                                {{ old('category_id') == $category->id ? 'selected' : '' }}
                            >
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category')
                    <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-6">
                    <label for="thumbnail" class="block mb-2 uppercase font-bold text-xs text-gray-700">العنوان</label>
                    <input class="border border-gray-400 p-2 w-full"
                           type="file"
                           name="thumbnail"
                           value="{{ old('thumbnail') }}"
                           id="thumbnail"
                    >
                    @error('thumbnail')
                    <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>
                <x-primary-button>نشر</x-primary-button>
            </form>
        </div>
    </section>
</x-layout>
