<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\ShoeProduct;
use App\Models\User;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $orders = Order::with(['shoe', 'customer'])
            ->when($search, function ($query) use ($search) {
                $query->whereHas('shoe', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                })->orWhereHas('customer', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                })->orWhere('status', 'like', "%{$search}%");
            })->get();

        return view('order.index', compact('orders', 'search'));
    }

    public function create()
    {
        $shoes = ShoeProduct::all();
        $customers = User::all();
        return view('order.create', compact('shoes', 'customers'));
    }

    public function store(Request $request)
    {
        $shoe = ShoeProduct::findOrFail($request->shoe_id);

        Order::create([
            'shoe_id'     => $request->shoe_id,
            'customer_id' => $request->customer_id,
            'quantity'    => $request->quantity,
            'total_price' => $shoe->price * $request->quantity,
            'status'      => $request->status,
        ]);

        $shoe->stock -= $request->quantity;
        $shoe->save();

        return redirect()->route('order.index')->with('success', 'Order added successfully.');
    }

    public function edit($id)
    {
        $order = Order::findOrFail($id);
        $shoes = ShoeProduct::all();
        $customers = User::all();
        return view('order.edit', compact('order', 'shoes', 'customers'));
    }

    public function update(Request $request, $id)
    {
        $shoe = ShoeProduct::findOrFail($request->shoe_id);
        $order = Order::findOrFail($id);

        $order->update([
            'shoe_id'     => $request->shoe_id,
            'customer_id' => $request->customer_id,
            'quantity'    => $request->quantity,
            'total_price' => $shoe->price * $request->quantity,
            'status'      => $request->status,
        ]);

        $shoe->stock -= $request->quantity;
        $shoe->save();
        
        return redirect()->route('order.index')->with('success', 'Order updated successfully.');
    }

    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        $order->delete();

        return redirect()->route('order.index')->with('success', 'Order deleted successfully.');
    }
}
