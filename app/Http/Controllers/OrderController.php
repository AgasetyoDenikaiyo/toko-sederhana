<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['customer', 'product'])->latest()->get();
        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $customers = Customer::all();
        $products = Product::where('stock', '>', 0)->get();
        return view('orders.create', compact('customers', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'order_date' => 'required|date',
            'status' => 'required|in:Pending,Diproses,Selesai',
        ]);

        $product = Product::findOrFail($validated['product_id']);

        if ($product->stock < $validated['quantity']) {
            return back()->withErrors([
                'quantity' => 'Stok produk tidak mencukupi (Sisa stok: ' . $product->stock . ').',
            ])->withInput();
        }

        $validated['total_price'] = $product->price * $validated['quantity'];

        Order::create($validated);
        $product->decrement('stock', $validated['quantity']);

        return redirect()->route('orders.index')->with('success', 'Pesanan berhasil dibuat dan stok otomatis dikurangi.');
    }

    public function edit(Order $order)
    {
        $customers = Customer::all();
        $products = Product::all();
        return view('orders.edit', compact('order', 'customers', 'products'));
    }

    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'order_date' => 'required|date',
            'status' => 'required|in:Pending,Diproses,Selesai',
        ]);

        // Kembalikan stok lama sementara
        $oldProduct = Product::find($order->product_id);
        if ($oldProduct) {
            $oldProduct->increment('stock', $order->quantity);
        }

        $newProduct = Product::findOrFail($validated['product_id']);

        if ($newProduct->stock < $validated['quantity']) {
            // Batalkan pengembalian stok jika stok baru tidak cukup
            if ($oldProduct) {
                $oldProduct->decrement('stock', $order->quantity);
            }
            return back()->withErrors([
                'quantity' => 'Stok produk tidak mencukupi (Sisa stok: ' . $newProduct->stock . ').',
            ])->withInput();
        }

        $validated['total_price'] = $newProduct->price * $validated['quantity'];

        $order->update($validated);
        $newProduct->decrement('stock', $validated['quantity']);

        return redirect()->route('orders.index')->with('success', 'Pesanan berhasil diperbarui.');
    }

    public function destroy(Order $order)
    {
        $product = Product::find($order->product_id);
        if ($product) {
            $product->increment('stock', $order->quantity);
        }

        $order->delete();

        return redirect()->route('orders.index')->with('success', 'Pesanan dihapus dan stok produk dikembalikan.');
    }
}