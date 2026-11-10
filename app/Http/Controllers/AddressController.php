<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveAddressRequest;
use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AddressController extends Controller
{
    public function index(Request $request)
    {
        $addresses = $request->user()->addresses()->orderByDesc('is_default')->latest()->get();

        return view('addresses.index', compact('addresses'));
    }

    public function create()
    {
        return view('addresses.form', ['address' => new Address()]);
    }

    public function store(SaveAddressRequest $request)
    {
        $data = $request->validated();

        DB::transaction(function () use ($request, $data) {
            DB::table('users')->where('id', $request->user()->id)->lockForUpdate()->first();
            $makeDefault = $request->boolean('is_default')
                || ! $request->user()->addresses()->where('is_default', true)->exists();
            if ($makeDefault) {
                $request->user()->addresses()->lockForUpdate()->update(['is_default' => false]);
            }

            $data['is_default'] = $makeDefault;
            $request->user()->addresses()->create($data);
        });

        return redirect()->route('addresses.index')->with('success', 'Alamat berhasil ditambahkan.');
    }

    public function edit(Request $request, Address $address)
    {
        abort_unless($address->user_id === $request->user()->id, 404);

        return view('addresses.form', compact('address'));
    }

    public function update(SaveAddressRequest $request, Address $address)
    {
        abort_unless($address->user_id === $request->user()->id, 404);
        $data = $request->validated();

        DB::transaction(function () use ($request, $address, $data) {
            DB::table('users')->where('id', $request->user()->id)->lockForUpdate()->first();
            $address = Address::whereKey($address->id)->lockForUpdate()->firstOrFail();
            $makeDefault = $request->boolean('is_default') || $address->is_default;
            if ($makeDefault) {
                $request->user()->addresses()->lockForUpdate()->update(['is_default' => false]);
            }

            $data['is_default'] = $makeDefault;
            $address->update($data);
        });

        return redirect()->route('addresses.index')->with('success', 'Alamat berhasil diperbarui.');
    }

    public function destroy(Request $request, Address $address)
    {
        abort_unless($address->user_id === $request->user()->id, 404);

        DB::transaction(function () use ($request, $address) {
            DB::table('users')->where('id', $request->user()->id)->lockForUpdate()->first();
            $address = Address::whereKey($address->id)->lockForUpdate()->firstOrFail();
            $wasDefault = $address->is_default;
            $address->delete();

            if ($wasDefault) {
                $replacement = $request->user()->addresses()->oldest()->first();
                $replacement?->update(['is_default' => true]);
            }
        });

        return redirect()->route('addresses.index')->with('success', 'Alamat berhasil dihapus.');
    }

    public function makeDefault(Request $request, Address $address)
    {
        abort_unless($address->user_id === $request->user()->id, 404);

        DB::transaction(function () use ($request, $address) {
            DB::table('users')->where('id', $request->user()->id)->lockForUpdate()->first();
            $request->user()->addresses()->lockForUpdate()->update(['is_default' => false]);
            $address->update(['is_default' => true]);
        });

        return back()->with('success', 'Alamat utama berhasil diperbarui.');
    }
}
