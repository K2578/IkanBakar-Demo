@extends('layouts.user')

@section('content')
    <div class="bg-white rounded-xl shadow-lg p-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Riwayat Pesanan</h1>
                <p class="text-gray-500 mt-1">Lihat semua pesanan yang pernah Anda buat</p>
            </div>
            <a href="{{ route('menu.index') }}"
                class="mt-4 md:mt-0 bg-orange-600 text-white px-6 py-3 rounded-lg hover:bg-orange-700 transition flex items-center shadow-lg">
                <i class="fas fa-plus mr-2"></i> Pesan Lagi
            </a>
        </div>

        @if ($orders->isEmpty())
            <div class="text-center py-12">
                <div class="inline-block p-8 bg-orange-50 rounded-full mb-6 relative">
                    <i class="fas fa-receipt text-7xl text-orange-200"></i>
                    <i class="fas fa-search absolute bottom-4 right-4 text-2xl text-orange-400 bg-white rounded-full p-1"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-2">Belum Ada Pesanan</h3>
                <p class="text-gray-500 mb-8 max-w-md mx-auto">Sepertinya Anda belum pernah memesan. Yuk, nikmati hidangan lezat kami sekarang!</p>
                <a href="{{ route('menu.index') }}" class="inline-flex items-center gap-2 bg-orange-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-orange-700 transition shadow hover:shadow-lg">
                    <i class="fas fa-utensils"></i> Pesan Sekarang
                </a>
            </div>
        @else
            <div class="space-y-6">
                @foreach ($orders as $order)
                    <div class="bg-white border rounded-xl p-6 hover:shadow-lg transition-all duration-200 group">
                        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-4">
                            <div class="flex items-center space-x-4 mb-4 md:mb-0">
                                <div class="bg-orange-50 p-3 rounded-lg group-hover:bg-orange-100 transition">
                                    <i class="fas fa-receipt text-orange-600 text-xl"></i>
                                </div>
                                <div>
                                    <h3 class="font-bold text-gray-800 text-lg">Order #{{ $order->id }}</h3>
                                    <p class="text-sm text-gray-500">
                                        <i class="far fa-clock mr-1"></i>
                                        {{ $order->created_at->format('d M Y, H:i') }}
                                    </p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-3">
                                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wide
                                    {{ $order->status == 'completed' ? 'bg-green-100 text-green-700' : '' }}
                                    {{ $order->status == 'pending' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                    {{ $order->status == 'processing' ? 'bg-blue-100 text-blue-700' : '' }}
                                    {{ $order->status == 'cancelled' ? 'bg-red-100 text-red-700' : '' }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </div>
                        </div>

                        <div class="border-t border-gray-100 pt-4 mt-4">
                            <div class="flex justify-between items-center">
                                <div>
                                    <p class="text-xs text-gray-500 mb-1 uppercase tracking-wider">Total Pembayaran</p>
                                    <p class="text-xl font-black text-gray-800">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                                </div>
                                <a href="{{ route('user.orders.show', $order->id) }}"
                                    class="bg-gray-50 hover:bg-orange-600 hover:text-white text-gray-600 px-5 py-2.5 rounded-lg transition font-medium text-sm flex items-center gap-2">
                                    Lihat Detail <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
@endsection