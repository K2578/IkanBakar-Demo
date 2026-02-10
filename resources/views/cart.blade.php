@extends('layouts.app')

@section('content')
<div class="pt-28 pb-20 bg-gradient-to-br from-gray-50 via-orange-50/30 to-white min-h-screen font-sans">
    <div class="max-w-4xl mx-auto px-6">
        
        <div class="mb-10 text-center md:text-left">
            <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-2">
                <i class="fas fa-shopping-bag text-orange-600 mr-3"></i>Keranjang Saya
            </h1>
            <p class="text-gray-500 mt-2">Kelola pesanan Anda sebelum checkout</p>
        </div>

        @if (session('success'))
            <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg flex items-center gap-3 text-green-700 shadow-sm"
                role="alert">
                <i class="fas fa-check-circle text-xl"></i>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        @endif

        @if ($carts->isEmpty())
            <div class="text-center py-16 bg-gray-50 rounded-2xl border-2 border-dashed border-gray-200">
                <div class="w-24 h-24 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-shopping-basket text-4xl text-orange-400"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Keranjang Kosong</h3>
                <p class="text-gray-500 mb-8 max-w-sm mx-auto">Sepertinya Anda belum memesan menu apapun.</p>
                <a href="{{ route('menu.index') }}"
                    class="inline-flex items-center gap-2 bg-orange-600 text-white px-8 py-3.5 rounded-xl font-bold hover:bg-orange-700 transition shadow-lg">
                    <i class="fas fa-utensils"></i> Pesan Sekarang
                </a>
            </div>
        @else
            <div class="flex flex-col xl:flex-row gap-8">
                <!-- Cart Items -->
                <div class="flex-1 space-y-6">
                    @foreach ($carts as $cart)
                        <div class="bg-white border rounded-xl p-4 flex flex-col sm:flex-row gap-6 items-center hover:shadow-md transition">
                            <div class="w-full sm:w-28 h-28 flex-shrink-0 rounded-lg overflow-hidden bg-gray-100">
                                <img src="{{ Str::startsWith($cart->menu->image, 'http') ? $cart->menu->image : asset($cart->menu->image) }}"
                                    alt="{{ $cart->menu->name }}" class="w-full h-full object-cover">
                            </div>

                            <div class="flex-1 w-full text-center sm:text-left">
                                <h3 class="text-lg font-bold text-gray-900 mb-1">{{ $cart->menu->name }}</h3>
                                <p class="text-orange-600 font-bold mb-4">Rp
                                    {{ number_format($cart->menu->price, 0, ',', '.') }}</p>

                                <div class="flex items-center justify-center sm:justify-start gap-4">
                                    <form action="{{ route('user.cart.update', $cart->id) }}" method="POST"
                                        class="flex items-center gap-2 bg-gray-50 p-1 rounded-lg border">
                                        @csrf
                                        @method('PUT')

                                        <button type="submit" name="quantity" value="{{ $cart->jumlah - 1 }}"
                                            class="w-8 h-8 flex items-center justify-center rounded bg-white shadow-sm text-gray-500 hover:text-red-500 transition {{ $cart->jumlah <= 1 ? 'opacity-50 cursor-not-allowed' : '' }}"
                                            {{ $cart->jumlah <= 1 ? 'disabled' : '' }}>
                                            <i class="fas fa-minus text-xs"></i>
                                        </button>

                                        <input type="text" readonly value="{{ $cart->jumlah }}"
                                            class="w-10 text-center bg-transparent border-none p-0 font-bold text-gray-800 text-sm">

                                        <button type="submit" name="quantity" value="{{ $cart->jumlah + 1 }}"
                                            class="w-8 h-8 flex items-center justify-center rounded bg-white shadow-sm text-gray-500 hover:text-green-600 transition">
                                            <i class="fas fa-plus text-xs"></i>
                                        </button>
                                    </form>

                                    <form action="{{ route('user.cart.destroy', $cart->id) }}" method="POST"
                                        onsubmit="return confirm('Hapus menu ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="text-red-500 hover:text-red-700 p-2 transition" title="Hapus">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <div class="hidden sm:block text-right">
                                <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">Total</p>
                                <p class="text-lg font-bold text-gray-900">
                                    Rp {{ number_format($cart->menu->price * $cart->jumlah, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Checkout -->
                <div class="w-full xl:w-96">
                    <div class="bg-gray-50 rounded-xl p-6 border sticky top-28">
                        <form action="{{ route('user.cart.checkout') }}" method="POST" id="checkoutForm">
                            @csrf

                            <h3 class="text-lg font-bold text-gray-900 mb-4 border-b pb-2">Pengiriman</h3>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Alamat Tersimpan</label>
                                <select id="addressSelector" class="w-full border-gray-300 rounded-lg text-sm focus:ring-orange-500 focus:border-orange-500">
                                    <option value="">-- Pilih Alamat --</option>
                                    @foreach(\App\Models\Address::where('user_id', auth()->id())->get() as $addr)
                                        <option value="{{ $addr->id }}" 
                                            data-name="{{ $addr->recipient_name }}" 
                                            data-phone="{{ $addr->phone_number }}" 
                                            data-address="{{ $addr->address }}">
                                            {{ $addr->recipient_name }} ({{ Str::limit($addr->address, 30) }})
                                        </option>
                                    @endforeach
                                    <option value="new">+ Gunakan Alamat Baru</option>
                                </select>
                            </div>

                            <div id="manualAddressFields">
                                <div class="mb-3">
                                    <label class="block text-xs font-medium text-gray-500 mb-1">Nama Penerima</label>
                                    <input type="text" name="name" id="nameInput" value="{{ auth()->user()->name }}" required
                                        class="w-full border-gray-300 rounded-lg text-sm focus:ring-orange-500 focus:border-orange-500">
                                </div>
                                <div class="mb-3">
                                    <label class="block text-xs font-medium text-gray-500 mb-1">No. WhatsApp</label>
                                    <input type="tel" name="phone" id="phoneInput" required placeholder="08xxxxxxxxxx"
                                        class="w-full border-gray-300 rounded-lg text-sm focus:ring-orange-500 focus:border-orange-500">
                                </div>
                                <div class="mb-4">
                                    <label class="block text-xs font-medium text-gray-500 mb-1">Alamat Lengkap</label>
                                    <textarea name="address" id="addressInput" required rows="3" placeholder="Jl. Contoh No. 123..."
                                        class="w-full border-gray-300 rounded-lg text-sm focus:ring-orange-500 focus:border-orange-500"></textarea>
                                </div>
                            </div>

                            <div class="border-t border-gray-200 pt-4 mb-4">
                                <div class="flex justify-between text-gray-600 mb-2 text-sm">
                                    <span>Total Item</span>
                                    <span class="font-bold text-gray-900">{{ $carts->sum('jumlah') }} porsi</span>
                                </div>
                                <div class="flex justify-between items-center text-lg">
                                    <span class="font-bold text-gray-900">Total Bayar</span>
                                    <span class="font-black text-2xl text-orange-600">
                                        Rp {{ number_format($carts->sum(fn($c) => $c->menu->price * $c->jumlah), 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>

                            <button type="submit" onclick="return confirm('Apakah data pengiriman sudah benar?')"
                                class="w-full bg-gray-900 text-white py-3 rounded-lg font-bold hover:bg-gray-800 transition flex items-center justify-center gap-2 group">
                                <span>Checkout</span>
                                <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Script for Address Selection -->
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const selector = document.getElementById('addressSelector');
                    const nameInput = document.getElementById('nameInput');
                    const phoneInput = document.getElementById('phoneInput');
                    const addressInput = document.getElementById('addressInput');

                    selector.addEventListener('change', function() {
                        const option = this.options[this.selectedIndex];
                        if (this.value && this.value !== 'new') {
                            nameInput.value = option.dataset.name;
                            phoneInput.value = option.dataset.phone;
                            addressInput.value = option.dataset.address;
                        } else if (this.value === 'new') {
                            nameInput.value = '';
                            phoneInput.value = '';
                            addressInput.value = '';
                            nameInput.focus();
                        }
                    });
                });
            </script>
        @endif
    </div>
@endsection
