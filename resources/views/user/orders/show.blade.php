@extends('layouts.user')

@section('content')
    <div class="bg-white rounded-xl shadow-lg p-6">
        <a href="{{ route('user.orders.index') }}"
            class="inline-flex items-center text-sm font-medium text-gray-500 hover:text-orange-600 mb-6 transition">
            <i class="fas fa-arrow-left mr-2 text-xs"></i> Kembali ke Riwayat
        </a>

        <div
            class="bg-gray-50 rounded-xl border border-gray-200 p-5 mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <span class="text-gray-400 text-[10px] font-bold uppercase tracking-widest">Order ID</span>
                <h1 class="text-2xl font-black text-gray-800 leading-none">#{{ $order->id }}</h1>
                <p class="text-gray-500 text-xs mt-1 italic">
                    <i class="far fa-calendar-alt mr-1"></i> {{ $order->created_at->format('d M Y, H:i') }}
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                <span
                    class="px-3 py-1 rounded-full text-[10px] font-bold uppercase border
                            {{ $order->status === 'completed' ? 'bg-green-50 text-green-700 border-green-200' : '' }}
                            {{ $order->status === 'pending' ? 'bg-orange-50 text-orange-700 border-orange-200' : '' }}
                            {{ $order->status === 'processing' ? 'bg-blue-50 text-blue-700 border-blue-200' : '' }}
                            {{ $order->status === 'cancelled' ? 'bg-red-50 text-red-700 border-red-200' : '' }}">
                    {{ ucfirst($order->status) }}
                </span>
                <span
                    class="px-3 py-1 rounded-full text-[10px] font-bold uppercase bg-white text-gray-600 border border-gray-200">
                    {{ ucfirst($order->payment_status) }}
                </span>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden mb-6">
            <div class="px-5 py-3 border-b border-gray-100 bg-gray-50/50">
                <h3 class="font-bold text-gray-700 text-sm italic">Rincian Pesanan</h3>
            </div>
            <div class="divide-y divide-gray-100">
                @foreach ($order->items as $item)
                    <div class="p-4 flex items-center gap-4">
                        <div class="w-16 h-16 rounded-lg overflow-hidden flex-shrink-0 shadow-sm border border-gray-100">
                            <img src="{{ Str::startsWith($item->menu->image, 'http') ? $item->menu->image : asset($item->menu->image) }}"
                                alt="{{ $item->menu->name }}" class="w-full h-full object-cover">
                        </div>
                        <div class="flex-1 min-w-0">
                            <h4 class="font-bold text-gray-800 text-sm truncate">{{ $item->menu->name }}</h4>
                            <p class="text-gray-500 text-[11px] line-clamp-1">{{ $item->menu->description }}</p>
                            <div class="mt-1 flex items-center gap-2">
                                <span class="text-orange-600 font-bold text-xs">Rp
                                    {{ number_format($item->price, 0, ',', '.') }}</span>
                                <span class="text-gray-400 text-[10px]">x {{ $item->quantity }}</span>
                            </div>
                        </div>
                        <div class="text-right hidden sm:block">
                            <p class="text-xs text-gray-400">Subtotal</p>
                            <p class="font-bold text-gray-800 text-sm">Rp
                                {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="grid md:grid-cols-2 gap-6">
            <!-- Shipping Info -->
            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <h3 class="font-bold text-gray-700 text-sm mb-4 border-b pb-2">Informasi Pengiriman</h3>
                <div class="space-y-4">
                    <div>
                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">Nama Penerima</p>
                        <p class="text-sm font-semibold text-gray-800">{{ $order->customer_name }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">No. Telepon / WhatsApp</p>
                        <p class="text-sm font-semibold text-gray-800">{{ $order->customer_phone ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">Alamat Lengkap</p>
                        <p class="text-sm font-semibold text-gray-800">{{ $order->customer_address ?? '-' }}</p>
                    </div>
                </div>
            </div>

            <!-- Payment Summary -->
            <div class="bg-white rounded-xl border border-gray-200 p-5 h-fit">
                <h3 class="font-bold text-gray-700 text-sm mb-4 border-b pb-2">Ringkasan Pembayaran</h3>
                <div class="space-y-3">
                    <div class="flex justify-between text-xs text-gray-500">
                        <span>Subtotal Menu</span>
                        <span>Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-xs text-gray-500">
                        <span>Biaya Layanan</span>
                        <span class="text-green-600 font-medium">Gratis</span>
                    </div>
                    <div class="pt-3 mt-3 border-t border-gray-100 flex justify-between items-end">
                        <span class="font-bold text-gray-800 text-sm uppercase tracking-tight">Total Bayar</span>
                        <span class="font-black text-2xl text-orange-600">Rp
                            {{ number_format($order->total_price, 0, ',', '.') }}</span>
                    </div>
                </div>

                @if ($order->status == 'pending' && $order->payment_url)
                    <div class="mt-6">
                        <a href="{{ $order->payment_url }}" target="_blank"
                            class="block w-full bg-orange-600 hover:bg-orange-700 text-white text-center font-bold py-3 rounded-xl transition shadow-lg hover:shadow-orange-200">
                            Bayar Sekarang <i class="fas fa-external-link-alt ml-2"></i>
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection