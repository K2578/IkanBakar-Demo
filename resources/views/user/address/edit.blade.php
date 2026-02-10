@extends('layouts.user')

@section('content')
    <div class="bg-white rounded-xl shadow-lg p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Edit Alamat</h2>

        <form action="{{ route('user.address.update', $address->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-4">
                <label class="block mb-2 font-medium text-gray-700">Nama Penerima</label>
                <input type="text" name="recipient_name" value="{{ $address->recipient_name }}" required
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
            </div>

            <div class="mb-4">
                <label class="block mb-2 font-medium text-gray-700">Nomor Telepon/WhatsApp</label>
                <input type="text" name="phone_number" value="{{ $address->phone_number }}" required
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
            </div>

            <div class="mb-4">
                <label class="block mb-2 font-medium text-gray-700">Alamat Lengkap</label>
                <textarea name="address" rows="3" required
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">{{ $address->address }}</textarea>
            </div>

            <div class="mb-6 flex items-center">
                <input type="checkbox" name="is_primary" id="is_primary" value="1" {{ $address->is_primary ? 'checked' : '' }} class="w-4 h-4 text-orange-600 rounded">
                <label for="is_primary" class="ml-2 text-gray-700">Jadikan sebagai alamat utama</label>
            </div>

            <div class="flex justify-end gap-4">
                <a href="{{ route('user.address.index') }}" class="px-6 py-2 border rounded-lg hover:bg-gray-50 transition">Batal</a>
                <button type="submit" class="bg-orange-600 text-white px-6 py-2 rounded-lg hover:bg-orange-700 transition font-medium">Update Alamat</button>
            </div>
        </form>
    </div>
@endsection
