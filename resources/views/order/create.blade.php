<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Add Order') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <a href="{{ route('order.index') }}" class="text-right mb-4 block">Back to Orders</a>
                    <form action="{{ route('order.store') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label for="shoe_id" class="block text-sm font-medium text-gray-700">Shoe</label>
                            <select name="shoe_id" id="shoe_id" class="border border-gray-300 rounded-md p-2 w-full">
                                @foreach ($shoes as $shoe)
                                <option value="{{ $shoe->id }}">{{ $shoe->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="customer_id" class="block text-sm font-medium text-gray-700">Customer</label>
                            <select name="customer_id" id="customer_id" class="border border-gray-300 rounded-md p-2 w-full">
                                @foreach ($customers as $customer)
                                <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="quantity" class="block text-sm font-medium text-gray-700">Quantity</label>
                            <input type="number" name="quantity" id="quantity" class="border border-gray-300 rounded-md p-2 w-full">
                        </div>
                        <div class="mb-4">
                            <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                            <select name="status" id="status" class="border border-gray-300 rounded-md p-2 w-full">
                            <option value="pending">Pending</option>
                            <option value="processing">Processing</option>
                            <option value="shipped">Shipped</option>
                            <option value="delivered">Delivered</option>
                            </select>
                        </div>
                        <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded-md">Add Order</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>