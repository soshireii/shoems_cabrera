<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Payment Management') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    @if(session('success'))
                    <div class="mb-4 text-green-600 font-medium">{{ session('success') }}</div>
                    @endif

                    <form action="{{ route('payment.index') }}" method="GET">
                        <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search by order, status, method..." class="border border-gray-300 rounded-md p-2 w-full mb-4">
                        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-md">Search</button>
                    </form>

                    <a href="{{ route('payment.create') }}" class="bg-green-500 text-white px-4 py-2 rounded-md inline-block mt-4 mb-4">Add New Payment</a>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Order ID</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Shoe</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Price</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount Paid</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Remaining Balance</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Change</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Method</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($payments as $payment)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $payment->order->id }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $payment->order->shoe->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">${{ number_format($payment->order->total_price, 2) }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">${{ number_format($payment->amount_paid, 2) }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        ${{ number_format(max(0, $payment->order->total_price - $payment->amount_paid), 2) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">${{ number_format($payment->change, 2) }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $payment->payment_method }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 py-1 rounded text-white text-xs
                                                {{ $payment->status == 'paid' ? 'bg-green-500' : '' }}
                                                {{ $payment->status == 'partial' ? 'bg-yellow-500' : '' }}
                                                {{ $payment->status == 'unpaid' ? 'bg-red-500' : '' }}">
                                            {{ ucfirst($payment->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <a href="{{ route('payment.edit', $payment->id) }}" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                                        <form action="{{ route('payment.delete', $payment->id) }}" method="POST" class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Are you sure you want to delete this payment?')">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap" colspan="9">No payments found.</td>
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