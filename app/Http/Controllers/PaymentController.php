<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Order;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $payments = Payment::with('order')
            ->when($search, function ($query) use ($search) {
                $query->whereHas('order', function ($q) use ($search) {
                    $q->where('id', 'like', "%{$search}%");
                })->orWhere('status', 'like', "%{$search}%")
                  ->orWhere('payment_method', 'like', "%{$search}%");
            })->get();

        return view('payment.index', compact('payments', 'search'));
    }

    public function create()
    {
        $orders = Order::all();
        return view('payment.create', compact('orders'));
    }

    public function store(Request $request)
    {
        $order = Order::findOrFail($request->order_id);
        $totalPrice = $order->total_price;
        $amountPaid = $request->amount_paid;

        $change = $amountPaid - $totalPrice;
        if ($amountPaid <= 0) {
            $status = 'unpaid';
        } elseif ($amountPaid < $totalPrice) {
            $status = 'partial';
        } else {
            $status = 'paid';
        }

        Payment::create([
            'order_id'       => $request->order_id,
            'amount_paid'    => $amountPaid,
            'payment_method' => $request->payment_method,
            'change'         => max(0, $change),
            'status'         => $status,
        ]);

        return redirect()->route('payment.index')->with('success', 'Payment added successfully.');
    }

    public function edit($id)
    {
        $payment = Payment::findOrFail($id);
        $orders = Order::all();
        return view('payment.edit', compact('payment', 'orders'));
    }

    public function update(Request $request, $id)
    {
        $payment = Payment::findOrFail($id);
        $order = Order::findOrFail($request->order_id);
        $totalPrice = $order->total_price;
        $amountPaid = $request->amount_paid;

        $change = $amountPaid - $totalPrice;
        if ($amountPaid <= 0) {
            $status = 'unpaid';
        } elseif ($amountPaid < $totalPrice) {
            $status = 'partial';
        } else {
            $status = 'paid';
        }

        $payment->update([
            'order_id'       => $request->order_id,
            'amount_paid'    => $amountPaid,
            'payment_method' => $request->payment_method,
            'change'         => max(0, $change),
            'status'         => $status,
        ]);

        return redirect()->route('payment.index')->with('success', 'Payment updated successfully.');
    }

    public function destroy($id)
    {
        $payment = Payment::findOrFail($id);
        $payment->delete();

        return redirect()->route('payment.index')->with('success', 'Payment deleted successfully.');
    }
}