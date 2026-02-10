<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Address;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    public function index()
    {
        $addresses = Address::where('user_id', auth()->id())->get();
        return view('user.address.index', compact('addresses'));
    }

    public function create()
    {
        return view('user.address.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'recipient_name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'address' => 'required|string',
            'is_primary' => 'boolean'
        ]);

        if ($request->is_primary) {
            Address::where('user_id', auth()->id())->update(['is_primary' => false]);
        }

        Address::create([
            'user_id' => auth()->id(),
            'recipient_name' => $request->recipient_name,
            'phone_number' => $request->phone_number,
            'address' => $request->address,
            'is_primary' => $request->has('is_primary') ? $request->is_primary : false
        ]);

        return redirect()->route('user.address.index')->with('success', 'Alamat berhasil ditambahkan!');
    }

    public function edit(Address $address)
    {
        if ($address->user_id !== auth()->id()) {
            abort(403);
        }
        return view('user.address.edit', compact('address'));
    }

    public function update(Request $request, Address $address)
    {
        if ($address->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'recipient_name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'address' => 'required|string',
            'is_primary' => 'boolean'
        ]);

        if ($request->is_primary) {
            Address::where('user_id', auth()->id())->update(['is_primary' => false]);
        }

        $address->update([
            'recipient_name' => $request->recipient_name,
            'phone_number' => $request->phone_number,
            'address' => $request->address,
            'is_primary' => $request->has('is_primary') ? $request->is_primary : false
        ]);

        return redirect()->route('user.address.index')->with('success', 'Alamat berhasil diperbarui!');
    }

    public function destroy(Address $address)
    {
        if ($address->user_id !== auth()->id()) {
            abort(403);
        }

        $address->delete();
        return redirect()->route('user.address.index')->with('success', 'Alamat berhasil dihapus!');
    }
}
