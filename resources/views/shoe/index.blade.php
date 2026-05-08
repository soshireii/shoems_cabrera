<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Shoe Products') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('shoe.index') }}" method="GET">
                        @csrf
                        <input type="text" name="search" placeholder="Search for shoes..." class="border border-gray-300 rounded-md p-2 w-full mb-4">
                        <button type="submit" class="bg-blue-500 text-white px-4 py-2 mb-4 rounded-md">Search</button>
                    </form>
                    <a href="{{ route('shoe.create') }}" class="bg-green-500 text-white mt-4 px-4 py-2 rounded-md">Add New Shoe</a>

                    <div class="overflow-x-auto mt-4">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Brand</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Size</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Color</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stock</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($shoes as $shoe)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $shoe->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $shoe->brand }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $shoe->category }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $shoe->size }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $shoe->color }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $shoe->stock }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">${{ number_format($shoe->price, 2) }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $shoe->description }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <a href="{{ route('shoe.edit', $shoe->id) }}" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                                            <form action="{{ route('shoe.delete', $shoe->id) }}" method="POST" class="inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Are you sure you want to delete this shoe?')">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap" colspan="9">No shoes found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
