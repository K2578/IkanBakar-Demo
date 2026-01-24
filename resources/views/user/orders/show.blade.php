@extends('layouts.app')

@section('content')
<div class="pt-28 pb-20 bg-gray-50 min-h-screen font-sans">
    <div class="flex h-screen overflow-hidden bg-gray-100">
         <!-- Sidebar (Reused from orders.index logic/layout mostly, but creating standalone layout wrapper or just manual includes for now if layout isn't separated) -->
         <!-- For consistency with orders index, I'll copy the sidebar structure or assume a shared user layout. 
              However, the user's previous file had the sidebar hardcoded. 
              To avoid inconsistency, I will reuse the same structure as the orders/index.blade.php 
              but simplified for this partial view or better yet, make an isolated view.
              Given the "user" layout isn't extracted yet, I will include the Sidebar here as well for consistency.
         -->
         
        <aside class="w-64 bg-gray-900 text-white flex-shrink-0 hidden md:flex flex-col fixed h-full z-10 left-0 top-0 pt-24">
            <div class="p-6 border-b border-gray-800">
                <a href="/" class="text-2xl font-bold text-orange-500">IkanBakar <span class="text-sm font-normal text-gray-400">User</span></a>
            </div>
            <nav class="flex-grow p-4 space-y-2 overflow-y-auto">
                <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-gray-800 transition">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('user.orders.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg bg-orange-600 transition">
                    <i class="fas fa-receipt"></i>
                    <span>Riwayat Pesanan</span>
                </a>
                <!-- Other links -->
            </nav>
        </aside>

        <main class="flex-grow md:ml-64 p-6 md:p-10 overflow-y-auto">
            <div class="max-w-4xl mx-auto">
                <!-- Back Button -->
                <a href="{{ route('user.orders.index') }}" class="inline-flex items-center text-gray-500 hover:text-orange-600 mb-6 transition">
                    <i class="fas fa-arrow-left mr-2"></i> Kembali ke Riwayat
                </a>

                <!-- Header -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <div>
                        <span class="text-gray-400 text-sm font-medium uppercase tracking-wider">Order ID</span>
                        <h1 class="text-3xl font-bold text-gray-800">#{{ $order->id }}</h1>
                        <p class="text-gray-500 text-sm mt-1">
                            <i class="far fa-calendar mr-1"></i> {{ $order->created_at->format('d F Y, H:i') }}
                        </p>
                    </div>
                    <div class="flex gap-2">
                        <span class="px-4 py-2 rounded-full text-sm font-bold uppercase tracking-wide
                            {{ $order->status === 'completed' ? 'bg-green-100 text-green-700' : '' }}
                            {{ $order->status === 'pending' ? 'bg-orange-100 text-orange-700' : '' }}
                            {{ $order->status === 'cancelled' ? 'bg-red-100 text-red-700' : '' }}">
                            {{ $order->status }}
                        </span>
                        <span class="px-4 py-2 rounded-full text-sm font-bold uppercase tracking-wide bg-gray-100 text-gray-600">
                            {{ $order->payment_status }}
                        </span>
                    </div>
                </div>

                <!-- Order Items -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-6">
                    <div class="p-6 border-b border-gray-100">
                        <h3 class="font-bold text-gray-800 text-lg">Rincian Pesanan</h3>
                    </div>
                    <div class="divide-y divide-gray-100">
                        @foreach($order->items as $item)
                        <div class="p-6 flex flex-col sm:flex-row items-center gap-6">
                            <div class="w-full sm:w-24 h-24 rounded-xl overflow-hidden bg-gray-50 flex-shrink-0">
                                <img src="{{ Str::startsWith($item->menu->image, 'http') ? $item->menu->image : asset($item->menu->image) }}" 
                                     alt="{{ $item->menu->name }}" 
                                     class="w-full h-full object-cover">
                            </div>
                            <div class="flex-1 w-full text-center sm:text-left">
                                <h4 class="font-bold text-gray-800 text-lg mb-1">{{ $item->menu->name }}</h4>
                                <p class="text-gray-500 text-sm">{{ $item->menu->description }}</p>
                            </div>
                            <div class="text-right w-full sm:w-auto flex justify-between sm:block">
                                <span class="sm:hidden text-gray-500">Harga & Jumlah</span>
                                <div>
                                    <p class="font-bold text-gray-800">Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                                    <p class="text-gray-400 text-sm">x {{ $item->quantity }} Porsi</p>
                                </div>
                            </div>
                            <div class="text-right w-full sm:w-auto flex justify-between sm:block border-t sm:border-0 pt-4 sm:pt-0 mt-2 sm:mt-0">
                                <span class="sm:hidden font-bold">Total</span>
                                <p class="font-bold text-orange-600 text-lg">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h3 class="font-bold text-gray-800 text-lg mb-4">Ringkasan Pembayaran</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between text-gray-600">
                            <span>Subtotal Menu</span>
                            <span>Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Biaya Layanan</span>
                            <span>Rp 0</span>
                        </div>
                        <div class="border-t border-dashed border-gray-200 my-4"></div>
                        <div class="flex justify-between items-center">
                            <span class="font-bold text-gray-800 text-lg">Total Bayar</span>
                            <span class="font-black text-3xl text-orange-600">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

            </div>
        </main>
    </div>
</div>
@endsection
