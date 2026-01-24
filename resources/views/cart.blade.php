@extends('layouts.app')

@section('content')
<div class="pt-28 pb-20 bg-gradient-to-br from-gray-50 via-orange-50/30 to-white min-h-screen font-sans">
    <div class="max-w-4xl mx-auto px-6">
        
        <div class="mb-10 text-center md:text-left">
            <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-2">
                <i class="fas fa-shopping-bag text-orange-600 mr-3"></i>Keranjang Saya
            </h1>
            <p class="text-gray-500">Kelola pesanan Anda sebelum checkout</p>
        </div>

        @if(session('success'))
            <div class="mb-8 p-4 bg-green-50 border border-green-100 rounded-2xl flex items-center gap-3 text-green-700 shadow-sm animate-fade-in-down" role="alert">
                <i class="fas fa-check-circle text-xl"></i>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        @endif

        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Cart Items List -->
            <div class="flex-1">
                @forelse($carts as $cart)
                    <div class="bg-white rounded-[1.5rem] p-4 mb-6 shadow-sm border border-gray-100 hover:shadow-md transition-shadow flex flex-col sm:flex-row gap-6 items-center group">
                        <!-- Image -->
                        <div class="w-full sm:w-32 h-32 flex-shrink-0 rounded-2xl overflow-hidden shadow-inner bg-gray-50">
                            <img src="{{ Str::startsWith($cart->menu->image, 'http') ? $cart->menu->image : asset($cart->menu->image) }}" 
                                 alt="{{ $cart->menu->name }}" 
                                 class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                        </div>

                        <!-- Details -->
                        <div class="flex-1 w-full text-center sm:text-left">
                            <h3 class="text-xl font-bold text-gray-900 mb-1">{{ $cart->menu->name }}</h3>
                            <p class="text-orange-600 font-bold mb-4">Rp {{ number_format($cart->menu->price, 0, ',', '.') }}</p>
                            
                            <div class="flex items-center justify-center sm:justify-start gap-4">
                                <!-- Update Quantity Form -->
                                <form action="{{ route('user.cart.update', $cart->id) }}" method="POST" class="flex items-center gap-2 bg-gray-50 p-1 rounded-xl border border-gray-100">
                                    @csrf
                                    @method('PUT')
                                    
                                    <button type="submit" name="quantity" value="{{ $cart->jumlah - 1 }}" 
                                        class="w-8 h-8 flex items-center justify-center rounded-lg bg-white shadow-sm text-gray-500 hover:text-red-500 transition-colors {{ $cart->jumlah <= 1 ? 'opacity-50 cursor-not-allowed' : '' }}"
                                        {{ $cart->jumlah <= 1 ? 'disabled' : '' }}>
                                        <i class="fas fa-minus text-[10px]"></i>
                                    </button>
                                    
                                    <input type="text" readonly value="{{ $cart->jumlah }}" 
                                        class="w-8 text-center bg-transparent border-none p-0 font-bold text-gray-800">
                                    
                                    <button type="submit" name="quantity" value="{{ $cart->jumlah + 1 }}" 
                                        class="w-8 h-8 flex items-center justify-center rounded-lg bg-white shadow-sm text-gray-500 hover:text-green-600 transition-colors">
                                        <i class="fas fa-plus text-[10px]"></i>
                                    </button>
                                </form>

                                <!-- Delete Button -->
                                <form action="{{ route('user.cart.destroy', $cart->id) }}" method="POST" onsubmit="return confirm('Hapus menu ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-10 h-10 flex items-center justify-center rounded-xl bg-red-50 text-red-500 hover:bg-red-500 hover:text-white transition-all shadow-sm">
                                        <i class="fas fa-trash-alt text-sm"></i>
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Subtotal (Mobile: hidden, Desktop: shown) -->
                        <div class="hidden sm:block text-right pr-4">
                            <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">Total</p>
                            <p class="text-lg font-black text-gray-900">
                                Rp {{ number_format($cart->menu->price * $cart->jumlah, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-20 bg-white rounded-[2rem] border-2 border-dashed border-gray-100">
                        <div class="w-24 h-24 bg-orange-50 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-shopping-basket text-4xl text-orange-200"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Keranjang Kosong</h3>
                        <p class="text-gray-400 mb-8 max-w-sm mx-auto">Sepertinya Anda belum memesan menu apapun. Yuk pilih menu favoritmu!</p>
                        <a href="{{ route('menu.index') }}" class="inline-flex items-center gap-2 bg-orange-600 text-white px-8 py-4 rounded-xl font-bold hover:bg-orange-700 transition-all shadow-lg shadow-orange-200 hover:shadow-orange-300 transform hover:-translate-y-1">
                            <i class="fas fa-utensils"></i>
                            Pesan Sekarang
                        </a>
                    </div>
                @endforelse
            </div>

            <!-- Summary / Checkout -->
            @if($carts->count() > 0)
                <div class="w-full lg:w-96">
                    <div class="bg-white p-6 rounded-[2rem] shadow-lg shadow-gray-100 border border-gray-100 sticky top-28">
                        <h3 class="text-xl font-bold text-gray-900 mb-6">Ringkasan Pesanan</h3>
                        
                        <div class="space-y-4 mb-6">
                            <div class="flex justify-between text-gray-600">
                                <span>Total Item</span>
                                <span class="font-bold text-gray-900">{{ $carts->sum('jumlah') }} porsi</span>
                            </div>
                            <div class="flex justify-between text-gray-600">
                                <span>Subtotal</span>
                                <span class="font-bold text-gray-900">Rp {{ number_format($carts->sum(fn($c) => $c->menu->price * $c->jumlah), 0, ',', '.') }}</span>
                            </div>
                            <div class="h-px bg-dashed bg-gray-200 my-4"></div>
                            <div class="flex justify-between items-center text-lg">
                                <span class="font-bold text-gray-900">Total Bayar</span>
                                <span class="font-black text-2xl text-orange-600">
                                    Rp {{ number_format($carts->sum(fn($c) => $c->menu->price * $c->jumlah), 0, ',', '.') }}
                                </span>
                            </div>
                        </div>

                        <form action="{{ route('user.cart.checkout') }}" method="POST">
                            @csrf
                            <button type="submit" onclick="return confirm('Apakah Anda yakin ingin checkout?')" 
                                class="w-full bg-gray-900 text-white py-4 rounded-xl font-bold text-lg hover:bg-gray-800 transition-all shadow-xl hover:shadow-2xl flex items-center justify-center gap-3 group">
                                <span>Checkout Sekarang</span>
                                <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                            </button>
                        </form>
                        
                        <p class="text-xs text-center text-gray-400 mt-4 leading-relaxed">
                            <i class="fas fa-shield-alt mr-1"></i> Pembayaran aman & terpercaya
                        </p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
