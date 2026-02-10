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

        if ($request->has('redirect_to_cart') && $request->redirect_to_cart == 'true') {
            return redirect()->route('user.cart.index')->with('success', 'Menu berhasil ditambahkan! Silakan checkout.');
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

    public function checkout(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
        ]);

        $user = auth()->user();
        $carts = \App\Models\Cart::with('menu')->where('user_id', $user->id)->get();

        if ($carts->isEmpty()) {
            return redirect()->back()->with('error', 'Keranjang Anda kosong.');
        }

        // Generate External ID (must be unique)
        $external_id = 'order-' . time() . '-' . $user->id;

        try {
            return \Illuminate\Support\Facades\DB::transaction(function () use ($user, $carts, $external_id, $request) {
                $totalPrice = $carts->sum(function ($cart) {
                    return $cart->menu->price * $cart->jumlah;
                });

                // Create Order in Pending State
                $order = \App\Models\Order::create([
                    'user_id' => $user->id,
                    'customer_name' => $request->name,
                    'customer_phone' => $request->phone,
                    'customer_address' => $request->address,
                    'total_price' => $totalPrice,
                    'status' => 'pending',
                    'payment_status' => 'unpaid',
                    'xendit_invoice_id' => null, // Will update after invoice creation
                    'payment_url' => null
                ]);

                foreach ($carts as $cart) {
                    \App\Models\OrderItem::create([
                        'order_id' => $order->id,
                        'menu_id' => $cart->menu_id,
                        'quantity' => $cart->jumlah,
                        'price' => $cart->menu->price
                    ]);
                }

                // Setup Xendit
                \Xendit\Configuration::setXenditKey(env('XENDIT_SECRET_KEY'));
                $apiInstance = new \Xendit\Invoice\InvoiceApi();
                
                $create_invoice_request = new \Xendit\Invoice\CreateInvoiceRequest([
                    'external_id' => (string) $external_id,
                    'amount' => $totalPrice,
                    'payer_email' => $user->email,
                    'description' => "Payment for Order #{$order->id} by {$user->name}",
                    'invoice_duration' => 172800, // 48 hours
                    'currency' => 'IDR',
                    'success_redirect_url' => route('user.orders.show', $order->id),
                    'failure_redirect_url' => route('user.orders.index')
                ]);

                $invoice = $apiInstance->createInvoice($create_invoice_request);

                // Update Order with Invoice Details
                $order->update([
                    'xendit_invoice_id' => $invoice['id'],
                    'payment_url' => $invoice['invoice_url']
                ]);

                // Clear Cart
                \App\Models\Cart::where('user_id', $user->id)->delete();

                // Redirect to Xendit Payment Page
                return redirect($invoice['invoice_url']);
            });

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memproses pembayaran: ' . $e->getMessage());
        }
    }
}
