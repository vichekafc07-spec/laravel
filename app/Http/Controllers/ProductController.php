<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ProductController extends Controller
{
    // List products with search + pagination
    public function index(Request $request)
    {
        $query = $request->input('search');

        $products = DB::table('products')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->select('products.*', 'categories.name as category_name')
            ->when($query, function ($q) use ($query) {
                $q->where('products.name', 'like', "%{$query}%")
                  ->orWhere('categories.name', 'like', "%{$query}%")
                  ->orWhere('products.price', 'like', "%{$query}%");
            })
            ->paginate(5)
            ->appends($request->all());

        return view('products.index', compact('products'));
    }

    // Show add product form
    public function create()
    {
        $categories = DB::table('categories')->get();
        return view('products.create', compact('categories'));
    }

    // Store new product
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:100',
            'category_id' => 'required|integer',
            'price'       => 'required|numeric',
            'stock'       => 'required|integer',
        ]);

        DB::table('products')->insert([
            'name'        => $request->name,
            'category_id' => $request->category_id,
            'price'       => $request->price,
            'stock'       => $request->stock,
            'created_at'  => Carbon::now(),
        ]);

        return redirect()->route('products.index')->with('success', 'Product added successfully!');
    }

    // Show edit form
    public function edit($id)
    {
        $product = DB::table('products')->where('id', $id)->first();
        $categories = DB::table('categories')->get();
        return view('products.edit', compact('product', 'categories'));
    }

    // Update product
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'        => 'required|string|max:100',
            'category_id' => 'required|integer',
            'price'       => 'required|numeric',
            'stock'       => 'required|integer',
        ]);

        DB::table('products')->where('id', $id)->update([
            'name'        => $request->name,
            'category_id' => $request->category_id,
            'price'       => $request->price,
            'stock'       => $request->stock,
        ]);

        return redirect()->route('products.index')->with('success', 'Product updated successfully!');
    }

    // Delete product
    public function destroy($id)
    {
        DB::table('products')->where('id', $id)->delete();
        return redirect()->route('products.index')->with('success', 'Product deleted successfully!');
    }
}
