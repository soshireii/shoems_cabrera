<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Shoe') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <a href="{{ route('shoe.index') }}" class="text-right mb-4 block">Back to Menu</a>
                    <form action="{{ route('shoe.update', $shoe->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-4">
                            <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                            <input type="text" name="name" id="name" class="border border-gray-300 rounded-md p-2 w-full" value="{{ $shoe->name }}">
                        </div>
                        <div class="mb-4">
                            <label for="brand" class="block text-sm font-medium text-gray-700">Brand</label>
                            <input type="text" name="brand" id="brand" class="border border-gray-300 rounded-md p-2 w-full" value="{{ $shoe->brand }}">
                        </div>
                        <div class="mb-4">
                            <label for="category" class="block text-sm font-medium text-gray-700">Category</label>
                            <select name="category" id="category" class="border border-gray-300 rounded-md p-2 w-full">
                                <option value="sneakers" {{ $shoe->category == 'sneakers' ? 'selected' : '' }}>Sneakers</option>
                                <option value="running" {{ $shoe->category == 'running' ? 'selected' : '' }}>Running</option>
                                <option value="sandals" {{ $shoe->category == 'sandals' ? 'selected' : '' }}>Sandals</option>
                                <option value="boots" {{ $shoe->category == 'boots' ? 'selected' : '' }}>Boots</option>
                                <option value="formal" {{ $shoe->category == 'formal' ? 'selected' : '' }}>Formal</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="size" class="block text-sm font-medium text-gray-700">Size</label>
                            <select name="size" id="size" class="border border-gray-300 rounded-md p-2 w-full">
                                <option value="xs" {{ $shoe->size == 'xs' ? 'selected' : '' }}>XS</option>
                                <option value="s" {{ $shoe->size == 's' ? 'selected' : '' }}>S</option>
                                <option value="m" {{ $shoe->size == 'm' ? 'selected' : '' }}>M</option>
                                <option value="l" {{ $shoe->size == 'l' ? 'selected' : '' }}>L</option>
                                <option value="xl" {{ $shoe->size == 'xl' ? 'selected' : '' }}>XL</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="color" class="block text-sm font-medium text-gray-700">Color</label>
                            <input type="text" name="color" id="color" class="border border-gray-300 rounded-md p-2 w-full" value="{{ $shoe->color }}">
                        </div>
                        <div class="mb-4">
                            <label for="stock" class="block text-sm font-medium text-gray-700">Stock</label>
                            <input type="number" name="stock" id="stock" class="border border-gray-300 rounded-md p-2 w-full" value="{{ $shoe->stock }}">
                        </div>
                        <div class="mb-4">
                            <label for="price" class="block text-sm font-medium text-gray-700">Price</label>
                            <input type="number" name="price" id="price" step="0.01" class="border border-gray-300 rounded-md p-2 w-full" value="{{ $shoe->price }}">
                        </div>
                        <div class="mb-4">
                            <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                            <textarea name="description" id="description" class="border border-gray-300 rounded-md p-2 w-full">{{ $shoe->description }}</textarea>
                        </div>
                        <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded-md">Update Shoe</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
