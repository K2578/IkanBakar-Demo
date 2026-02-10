@extends('layouts.user')

@section('content')
    <!-- Welcome Card -->
    <div class="bg-gradient-to-r from-orange-500 to-orange-600 rounded-xl shadow-lg p-8 mb-8 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold mb-2">Selamat Datang Kembali!</h1>
                <p class="text-orange-100">Halo <span class="font-semibold">{{ Auth::user()->name }}</span>,
                    semoga harimu menyenangkan
                </p>
            </div>
            <div class="hidden md:block">
                <i class="fas fa-user-circle text-8xl text-orange-200 opacity-50"></i>
            </div>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Total Orders -->
        <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-orange-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1 font-medium">Total Pesanan</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $totalOrders }}</p>
                    <p class="text-xs text-gray-400 mt-1">Semua waktu</p>
                </div>
                <div class="bg-orange-100 p-4 rounded-full">
                    <i class="fas fa-shopping-bag text-orange-600 text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Active Orders -->
        <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1 font-medium">Pesanan Aktif</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $activeOrders }}</p>
                    <p class="text-xs text-gray-400 mt-1">Sedang diproses</p>
                </div>
                <div class="bg-blue-100 p-4 rounded-full">
                    <i class="fas fa-clock text-blue-600 text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Completed Orders -->
        <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1 font-medium">Order Selesai</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $completedOrders }}</p>
                    <p class="text-xs text-gray-400 mt-1">Sudah diterima</p>
                </div>
                <div class="bg-green-100 p-4 rounded-full">
                    <i class="fas fa-check-circle text-green-600 text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="bg-white rounded-xl shadow-lg p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold text-gray-800">Pesanan Terakhir</h2>
            <a href="{{ route('user.orders.index') }}" class="text-orange-600 font-semibold text-sm hover:underline">
                Lihat Semua
            </a>
        </div>

        @if ($recentOrders->isEmpty())
            <div class="text-center py-10">
                <i class="fas fa-shopping-basket text-6xl text-gray-200 mb-4"></i>
                <p class="text-gray-500">Belum ada pesanan terbaru.</p>
                <a href="{{ route('menu.index') }}"
                    class="inline-block mt-4 bg-orange-600 text-white px-6 py-2 rounded-lg hover:bg-orange-700 transition">
                    Pesan Sekarang
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-gray-500 border-b">
                            <th class="pb-3 pl-4">ID Pesanan</th>
                            <th class="pb-3">Tanggal</th>
                            <th class="pb-3">Total</th>
                            <th class="pb-3">Status</th>
                            <th class="pb-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach ($recentOrders as $order)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="py-4 pl-4 font-medium">#{{ $order->id }}</td>
                                <td class="py-4 text-gray-600">{{ $order->created_at->format('d M Y') }}</td>
                                <td class="py-4 font-bold text-orange-600">Rp
                                    {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                <td class="py-4">
                                    <span
                                        class="px-3 py-1 rounded-full text-xs font-bold 
                                    {{ $order->status == 'completed'
                                        ? 'bg-green-100 text-green-700'
                                        : ($order->status == 'pending'
                                            ? 'bg-yellow-100 text-yellow-700'
                                            : 'bg-red-100 text-red-700') }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td class="py-4">
                                    <a href="{{ route('user.orders.show', $order->id) }}"
                                        class="text-gray-500 hover:text-orange-600 transition">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection