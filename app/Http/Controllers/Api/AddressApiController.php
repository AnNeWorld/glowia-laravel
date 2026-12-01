<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CustomerAccount;
use App\Models\CustomerAddress;
use Illuminate\Http\Request;

class AddressApiController extends Controller
{
    public function index(Request $r)
    {
        $customer = $this->resolveCustomer($r, false);
        if (!$customer) {
            return response()->json([
                'success' => true,
                'data'    => [],
            ]);
        }

        $addresses = CustomerAddress::where('customer_id', $customer->id)
            ->orderByDesc('is_default')
            ->latest('id')
            ->get()
            ->map(fn (CustomerAddress $a) => $this->serialize($a))
            ->values();

        return response()->json([
            'success' => true,
            'data'    => $addresses,
        ]);
    }

    public function store(Request $r)
    {
        $validated = $r->validate([
            'id'         => 'nullable',
            'email'      => 'nullable|email',
            'label'      => 'nullable|string|max:50',
            'full_name'  => 'required|string|max:150',
            'phone'      => 'required|string|max:20',
            'address'    => 'required|string|max:1000',
            'city'       => 'required|string|max:100',
            'state'      => 'required|string|max:100',
            'pincode'    => 'required|string|max:12',
            'is_default' => 'nullable|boolean',
        ]);

        $customer = $this->resolveCustomer($r, true);
        if (!$customer) {
            return response()->json([
                'success' => false,
                'message' => 'Customer profile or email is required to save address.',
            ], 422);
        }

        $hasAny    = CustomerAddress::where('customer_id', $customer->id)->exists();
        $isDefault = !$hasAny || filter_var($validated['is_default'] ?? false, FILTER_VALIDATE_BOOL);

        if ($isDefault) {
            CustomerAddress::where('customer_id', $customer->id)
                ->update(['is_default' => false]);
        }

        $existingId = isset($validated['id']) && ctype_digit((string) $validated['id'])
            ? (int) $validated['id']
            : null;

        $address = $existingId
            ? CustomerAddress::where('customer_id', $customer->id)->find($existingId)
            : null;

        $payload = [
            'customer_id' => $customer->id,
            'label'       => trim((string) ($validated['label'] ?? 'Home')) ?: 'Home',
            'full_name'   => trim($validated['full_name']),
            'phone'       => trim($validated['phone']),
            'address'     => trim($validated['address']),
            'city'        => trim($validated['city']),
            'state'       => trim($validated['state']),
            'pincode'     => trim($validated['pincode']),
            'is_default'  => $isDefault,
        ];

        if ($address) {
            $address->update($payload);
        } else {
            $address = CustomerAddress::create($payload);
        }

        return response()->json([
            'success' => true,
            'message' => 'Address saved successfully.',
            'data'    => $this->serialize($address),
        ]);
    }

    public function setDefault(Request $r, string $id)
    {
        $customer = $this->resolveCustomer($r, false);
        if (!$customer || !ctype_digit($id)) {
            return response()->json(['success' => false, 'message' => 'Address not found.'], 404);
        }

        $address = CustomerAddress::where('customer_id', $customer->id)->find((int) $id);
        if (!$address) {
            return response()->json(['success' => false, 'message' => 'Address not found.'], 404);
        }

        CustomerAddress::where('customer_id', $customer->id)->update(['is_default' => false]);
        $address->is_default = true;
        $address->save();

        return response()->json([
            'success' => true,
            'message' => 'Default address updated.',
            'data'    => $this->serialize($address),
        ]);
    }

    public function destroy(Request $r, string $id)
    {
        $customer = $this->resolveCustomer($r, false);
        if (!$customer || !ctype_digit($id)) {
            return response()->json(['success' => false, 'message' => 'Address not found.'], 404);
        }

        $address = CustomerAddress::where('customer_id', $customer->id)->find((int) $id);
        if (!$address) {
            return response()->json(['success' => false, 'message' => 'Address not found.'], 404);
        }

        $wasDefault = (bool) $address->is_default;
        $address->delete();

        if ($wasDefault) {
            $next = CustomerAddress::where('customer_id', $customer->id)->latest('id')->first();
            if ($next) {
                $next->is_default = true;
                $next->save();
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Address deleted successfully.',
        ]);
    }

    protected function resolveCustomer(Request $r, bool $createIfEmailGiven): ?CustomerAccount
    {
        if ($r->user() instanceof CustomerAccount) {
            return $r->user();
        }

        $email = strtolower(trim((string) ($r->input('email') ?? $r->query('email', ''))));
        if ($email === '') {
            return null;
        }

        $existing = CustomerAccount::where('email', $email)->first();
        if ($existing || !$createIfEmailGiven) {
            return $existing;
        }

        return CustomerAccount::create([
            'email'     => $email,
            'full_name' => trim((string) $r->input('full_name', 'Glowia Customer')),
            'name'      => trim((string) $r->input('full_name', 'Glowia Customer')),
            'phone'     => trim((string) $r->input('phone', '')),
        ]);
    }

    protected function serialize(CustomerAddress $a): array
    {
        return [
            'id'         => (string) $a->id,
            'label'      => $a->label ?: 'Home',
            'full_name'  => $a->full_name,
            'phone'      => $a->phone,
            'address'    => $a->address,
            'city'       => $a->city,
            'state'      => $a->state,
            'pincode'    => $a->pincode,
            'is_default' => (bool) $a->is_default,
        ];
    }
}
