<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $carts = \App\Models\Cart::with('menu')
            ->where('user_id', auth()->id())
            ->get();
        
        return view('cart', compact('carts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'menu_id' => 'required|exists:menus,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $cart = \App\Models\Cart::where('user_id', auth()->id())
            ->where('menu_id', $request->menu_id)
            ->first();

        if ($cart) {
            $cart->increment('jumlah', $request->quantity);
        } else {
            \App\Models\Cart::create([
                'user_id' => auth()->id(),
                'menu_id' => $request->menu_id,
                'jumlah' => $request->quantity
            ]);
        }

        return redirect()->back()->with('success', 'Menu berhasil ditambahkan ke keranjang!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $cart = \App\Models\Cart::where('user_id', auth()->id())
            ->where('id', $id)
            ->firstOrFail();

        $cart->update(['jumlah' => $request->quantity]);

        return redirect()->back()->with('success', 'Keranjang berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $cart = \App\Models\Cart::where('user_id', auth()->id())
            ->where('id', $id)
            ->firstOrFail();

        $cart->delete();

        return redirect()->back()->with('success', 'Menu dihapus dari keranjang!');
    }

    public function checkout()
    {
        $user = auth()->user();
        $carts = \App\Models\Cart::with('menu')->where('user_id', $user->id)->get();

        if ($carts->isEmpty()) {
            return redirect()->back()->with('error', 'Keranjang Anda kosong.');
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($user, $carts) {
            $totalPrice = $carts->sum(function ($cart) {
                return $cart->menu->price * $cart->jumlah;
            });

            $order = \App\Models\Order::create([
                'user_id' => $user->id,
                'customer_name' => $user->name,
                'total_price' => $totalPrice,
                'status' => 'pending',
                'payment_status' => 'unpaid'
            ]);

            foreach ($carts as $cart) {
                \App\Models\OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $cart->menu_id,
                    'quantity' => $cart->jumlah,
                    'price' => $cart->menu->price
                ]);
            }

            // Clear Cart
            \App\Models\Cart::where('user_id', $user->id)->delete();
        });

        return redirect()->route('user.orders.index')->with('success', 'Checkout berhasil! Pesanan Anda telah dibuat.');
    }
}
