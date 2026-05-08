<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Payment') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <a href="{{ route('payment.index') }}" class="text-right mb-4 block">Back to Payments</a>
                    <form action="{{ route('payment.update', $payment->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-4">
                            <label for="order_id" class="block text-sm font-medium text-gray-700">Order</label>
                            <select name="order_id" id="order_id" class="border border-gray-300 rounded-md p-2 w-full">
                                @foreach ($orders as $order)
                                <option value="{{ $order->id }}" {{ $payment->order_id == $order->id ? 'selected' : '' }}>
                                    Order #{{ $order->id }} — {{ $order->shoe->name }} (${{ number_format($order->total_price, 2) }})
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="amount_paid" class="block text-sm font-medium text-gray-700">Amount Paid</label>
                            <input type="number" name="amount_paid" id="amount_paid" step="0.01" class="border border-gray-300 rounded-md p-2 w-full" value="{{ $payment->amount_paid }}">
                        </div>
                        <div class="mb-4">
                            <label for="payment_method" class="block text-sm font-medium text-gray-700">Payment Method</label>
                            <select name="payment_method" id="payment_method" class="border border-gray-300 rounded-md p-2 w-full">
                                <option value="cash" {{ $payment->payment_method == 'cash' ? 'selected' : '' }}>Cash</option>
                                <option value="card" {{ $payment->payment_method == 'card' ? 'selected' : '' }}>Card</option>
                                <option value="gcash" {{ $payment->payment_method == 'gcash' ? 'selected' : '' }}>GCash</option>
                            </select>
                        </div>
                        <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded-md">Update Payment</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>