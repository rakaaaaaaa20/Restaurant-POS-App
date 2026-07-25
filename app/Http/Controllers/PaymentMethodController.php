<?php

namespace App\Http\Controllers;

use App\Models\PaymentMethod;
use Illuminate\Http\Request;

class PaymentMethodController extends Controller
{

    public function index()
    {
        $methods = PaymentMethod::orderBy('is_active', 'desc')->orderBy('name')->get();
        return view('payment-methods', compact('methods'));
    }

public function store(Request $request)
{
    $request->validate([
        'name'       => 'required|string|max:100',
        'code'       => 'required|string|unique:payment_methods,code|alpha_dash',
        'icon_type'  => 'required|in:emoji,image',
        'icon_emoji' => 'nullable|string|max:10',
        'icon_image' => 'nullable|image|mimes:jpg,jpeg,png|max:1024'
    ]);

    // Tentukan icon berdasarkan tipe
    if ($request->icon_type === 'image' && $request->hasFile('icon_image')) {
        $path = $request->file('icon_image')->store('payment', 'public');
        $icon = 'img:storage/' . $path;
    } else {
        $icon = $request->icon_emoji ?? '💳';
    }

    PaymentMethod::create([
        'name'      => $request->name,
        'code'      => strtolower($request->code),
        'icon'      => $icon,
        'is_active' => true
    ]);

    return back()->with('success', 'Metode pembayaran berhasil ditambahkan');
}

    public function toggle($id)
    {
        $method = PaymentMethod::findOrFail($id);
        $method->update(['is_active' => !$method->is_active]);
        return back()->with('success', 'Status metode pembayaran diperbarui');
    }

    public function destroy($id)
    {
        PaymentMethod::findOrFail($id)->delete();
        return back()->with('success', 'Metode pembayaran dihapus');
    }

}