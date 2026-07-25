<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{

    /* ================= INDEX ================= */

    public function index()
    {
        $drinks = Product::where('category', 'drink')->get();
        $foods  = Product::where('category', 'food')->get();

        return view('products', compact('drinks', 'foods'));
    }


    /* ================= ADD PRODUCT PAGE ================= */

    public function addProduct()
    {
        if (auth()->user()->role !== 'admin') {
            return redirect('/products')->with('error', 'Anda tidak punya akses ke halaman ini');
        }

        return view('addproduct');
    }


    /* ================= STORE (via fetch/JSON) ================= */

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'price'    => 'required|numeric|min:0',
            'stock'    => 'required|integer|min:0',
            'category' => 'required|in:drink,food',
            'image'    => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $imagePath = $request->file('image')->store('products', 'public');

        Product::create([
            'name'     => $request->name,
            'price'    => $request->price,
            'stock'    => $request->stock,
            'category' => $request->category,
            'image'    => $imagePath
        ]);

        return redirect('/products')->with('success', 'Produk berhasil ditambahkan');
    }


    /* ================= STORE MANUAL (via form POST) ================= */

    public function storeManual(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'price'    => 'required|numeric|min:0',
            'stock'    => 'required|integer|min:0',
            'category' => 'required|in:drink,food',
            'image'    => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $imagePath = $request->file('image')->store('products', 'public');

        Product::create([
            'name'     => $request->name,
            'price'    => $request->price,
            'stock'    => $request->stock,
            'category' => $request->category,
            'image'    => $imagePath
        ]);

        return redirect('/products')->with('success', 'Produk berhasil ditambahkan');
    }


    /* ================= UPDATE ================= */

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'name'     => 'sometimes|string|max:255',
            'price'    => 'sometimes|numeric|min:0',
            'stock'    => 'sometimes|integer|min:0',
            'category' => 'sometimes|in:drink,food',
            'image'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        if ($request->hasFile('image')) {
            $product->image = $request->file('image')->store('products', 'public');
        }

        $product->update($request->only([
            'name', 'price', 'stock', 'category'
        ]));

        return redirect()->back()->with('success', 'Produk berhasil diupdate');
    }


    /* ================= DESTROY ================= */

    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        if ($product->image) {
            \Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->back()->with('success', 'Produk berhasil dihapus');
    }


    /* ================= TAMBAH STOK ================= */

    public function addStock(Request $request, $id)
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->back()->with('error', 'Anda tidak punya akses');
        }

        $request->validate([
            'stock' => 'required|integer|min:1'
        ]);

        $product = Product::findOrFail($id);
        $product->increment('stock', $request->stock);

        return redirect()->back()->with('success', 'Stok ' . $product->name . ' berhasil ditambahkan sebanyak ' . $request->stock);
    }


    /* ================= ADMIN INDEX ================= */

    public function adminIndex()
    {
        $drinks = Product::where('category', 'drink')->get();
        $foods  = Product::where('category', 'food')->get();

        return view('adminproducts', compact('drinks', 'foods'));
    }

}