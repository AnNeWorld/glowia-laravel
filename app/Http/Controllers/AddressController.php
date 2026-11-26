<?php

namespace App\Http\Controllers;

use App\Models\CustomerAddress;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | LIST ADDRESSES
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        if (
            !session()->has('customer_id') ||
            !is_numeric(session('customer_id'))
        ) {
            return redirect()->back()
                            ->with('error', 'Please login first');
        }

        $addresses = CustomerAddress::where('customer_id', session('customer_id'))
                        ->orderByDesc('is_default')
                        ->latest()
                        ->get();

        return view('user.addresses', compact('addresses'));
    }

    /*
    |--------------------------------------------------------------------------
    | ADD NEW ADDRESS
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        if (
            !session()->has('customer_id') ||
            !is_numeric(session('customer_id'))
        ) {
            return redirect()->back()
                            ->with('error', 'Please login first');
        }

        $validated = $request->validate([
            'label'     => 'nullable|string|max:50',
            'full_name' => 'required|string|max:150',
            'phone'     => 'required|string|max:20',
            'address'   => 'required|string|max:500',
            'city'      => 'required|string|max:100',
            'state'     => 'required|string|max:100',
            'pincode'   => 'required|string|max:10',
        ]);

        $customerId = session('customer_id');

        $validated['customer_id'] = $customerId;
        $validated['label']       = $validated['label'] ?: 'Home';

        $isFirstAddress = CustomerAddress::where('customer_id', $customerId)->count() === 0;

        // First address is always default. Otherwise respect the checkbox.
        $validated['is_default'] = $isFirstAddress || $request->boolean('make_default');

        if ($validated['is_default']) {
            CustomerAddress::where('customer_id', $customerId)
                ->update(['is_default' => false]);
        }

        CustomerAddress::create($validated);

        return redirect()->route('customer.addresses')
                        ->with('success', 'Address saved successfully');
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE ADDRESS
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, $id)
    {
        if (
            !session()->has('customer_id') ||
            !is_numeric(session('customer_id'))
        ) {
            return redirect()->back()
                            ->with('error', 'Please login first');
        }

        $customerId = session('customer_id');

        $address = CustomerAddress::where('customer_id', $customerId)
                        ->findOrFail($id);

        $validated = $request->validate([
            'label'     => 'nullable|string|max:50',
            'full_name' => 'required|string|max:150',
            'phone'     => 'required|string|max:20',
            'address'   => 'required|string|max:500',
            'city'      => 'required|string|max:100',
            'state'     => 'required|string|max:100',
            'pincode'   => 'required|string|max:10',
        ]);

        $validated['label'] = $validated['label'] ?: 'Home';

        if ($request->boolean('make_default')) {
            CustomerAddress::where('customer_id', $customerId)
                ->update(['is_default' => false]);
            $validated['is_default'] = true;
        }

        $address->update($validated);

        return redirect()->route('customer.addresses')
                        ->with('success', 'Address updated successfully');
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE ADDRESS
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        if (
            !session()->has('customer_id') ||
            !is_numeric(session('customer_id'))
        ) {
            return redirect()->back()
                            ->with('error', 'Please login first');
        }

        $customerId = session('customer_id');

        $address = CustomerAddress::where('customer_id', $customerId)
                        ->findOrFail($id);

        $wasDefault = $address->is_default;

        $address->delete();

        // If we deleted the default one, promote the next available address.
        if ($wasDefault) {
            $next = CustomerAddress::where('customer_id', $customerId)->first();
            if ($next) {
                $next->update(['is_default' => true]);
            }
        }

        return redirect()->route('customer.addresses')
                        ->with('success', 'Address removed successfully');
    }

    /*
    |--------------------------------------------------------------------------
    | SET AS DEFAULT
    |--------------------------------------------------------------------------
    */

    public function setDefault($id)
    {
        if (
            !session()->has('customer_id') ||
            !is_numeric(session('customer_id'))
        ) {
            return redirect()->back()
                            ->with('error', 'Please login first');
        }

        $customerId = session('customer_id');

        $address = CustomerAddress::where('customer_id', $customerId)
                        ->findOrFail($id);

        CustomerAddress::where('customer_id', $customerId)
            ->update(['is_default' => false]);

        $address->update(['is_default' => true]);

        return redirect()->route('customer.addresses')
                        ->with('success', 'Default address updated');
    }
}