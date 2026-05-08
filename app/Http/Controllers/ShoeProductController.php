<?php

namespace App\Http\Controllers;

use App\Models\ShoeProduct;
use Illuminate\Http\Request;

class ShoeProductController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $shoes = ShoeProduct::when($search, function ($query) use ($search) {
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('brand', 'like', "%{$search}%");
        })->get();

        return view('shoe.index', compact('shoes', 'search'));
    }

    public function create()
    {
        return view('shoe.create');
    }

    public function store(Request $request)
    {
        ShoeProduct::create([
            'name'        => $request->name,
            'brand'       => $request->brand,
            'category'    => $request->category,
            'size'        => $request->size,
            'color'       => $request->color,
            'stock'       => $request->stock,
            'price'       => $request->price,
            'description' => $request->description,
        ]);

        return redirect()->route('shoe.index')->with('success', 'Shoe added successfully.');
    }

    public function edit($id)
    {
        $shoe = ShoeProduct::findOrFail($id);
        return view('shoe.edit', compact('shoe'));
    }

    public function update(Request $request, $id)
    {
        $shoe = ShoeProduct::findOrFail($id);

        $shoe->update([
            'name'        => $request->name,
            'brand'       => $request->brand,
            'category'    => $request->category,
            'size'        => $request->size,
            'color'       => $request->color,
            'stock'       => $request->stock,
            'price'       => $request->price,
            'description' => $request->description,
        ]);

        return redirect()->route('shoe.index')->with('success', 'Shoe updated successfully.');
    }

    public function destroy($id)
    {
        $shoe = ShoeProduct::findOrFail($id);
        $shoe->delete();

        return redirect()->route('shoe.index')->with('success', 'Shoe deleted successfully.');
    }
}
