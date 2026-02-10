@extends('layouts.user')

@section('content')
    <div class="bg-white rounded-xl shadow-lg p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Daftar Alamat</h2>
            <a href="{{ route('user.address.create') }}" class="bg-orange-600 hover:bg-orange-700 text-white px-4 py-2 rounded-lg font-medium transition">
                <i class="fas fa-plus mr-2"></i>Tambah Alamat
            </a>
        </div>

        @if($addresses->isEmpty())
            <div class="text-center py-10 bg-gray-50 rounded-lg">
                <i class="fas fa-map-marked-alt text-4xl text-gray-300 mb-4"></i>
                <p class="text-gray-500">Belum ada alamat tersimpan.</p>
            </div>
        @else
            <div class="grid gap-6">
                @foreach($addresses as $address)
                    <div class="border rounded-lg p-4 flex justify-between items-start {{ $address->is_primary ? 'border-orange-500 bg-orange-50' : 'border-gray-200' }}">
                        <div>
                            <h3 class="font-bold text-gray-800">{{ $address->recipient_name }}</h3>
                            <p class="text-gray-600 text-sm mt-1">{{ $address->phone_number }}</p>
                            <p class="text-gray-600 mt-2">{{ $address->address }}</p>
                            @if($address->is_primary)
                                <span class="inline-block mt-3 px-3 py-1 bg-orange-100 text-orange-600 text-xs font-bold rounded-full">
                                    Utama
                                </span>
                            @endif
                        </div>
                        <div class="flex space-x-3">
                            <a href="{{ route('user.address.edit', $address->id) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">Edit</a>
                            <form action="{{ route('user.address.destroy', $address->id) }}" method="POST" onsubmit="return confirm('Hapus alamat ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 text-sm font-medium">Hapus</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
