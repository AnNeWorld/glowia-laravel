@extends('layout.app')

@section('content')
<div class="container py-4" style="max-width:820px">
    <h4 class="mb-1">Return / Replace Items</h4>
    <p class="text-muted">Order #{{ $order->id }} · Return {{ $lastDay->format('d M Y') }} tak possible hai</p>

    @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif
    @if($errors->any()) <div class="alert alert-danger">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div> @endif

    <form method="POST" action="{{ route('returns.store', $order->id) }}" enctype="multipart/form-data" id="returnForm">
        @csrf

        {{-- 1. Items --}}
        <div class="card mb-3"><div class="card-body">
            <h6>1. Konsa product return karna hai?</h6>
            @foreach($items as $item)
                <div class="d-flex align-items-center border-bottom py-2">
                    <img src="{{ asset('storage/' . ($item->product->image ?? '')) }}" width="60" height="60" class="me-3 rounded" style="object-fit:cover" onerror="this.style.display='none'">
                    <div class="flex-grow-1">
                        <div class="fw-semibold">{{ $item->product->name ?? 'Product' }}</div>
                        <small class="text-muted">₹{{ number_format($item->price) }} × {{ $item->quantity }}</small>
                    </div>
                    <select name="items[{{ $item->id }}]" class="form-select" style="width:110px">
                        <option value="0">—</option>
                        @for($q = 1; $q <= $item->returnable_qty; $q++)
                            <option value="{{ $q }}" @selected(old("items.$item->id") == $q)>Qty {{ $q }}</option>
                        @endfor
                    </select>
                </div>
            @endforeach
        </div></div>

        {{-- 2. Reason --}}
        <div class="card mb-3"><div class="card-body">
            <h6>2. Return ka reason</h6>
            <select name="reason" id="reason" class="form-select mb-2" required>
                <option value="">Reason select karein</option>
                @foreach(config('returns.reasons') as $k => $v)
                    <option value="{{ $k }}" @selected(old('reason') == $k)>{{ $v }}</option>
                @endforeach
            </select>
            <textarea name="comments" class="form-control mb-2" rows="2" placeholder="Aur detail batayein (optional)">{{ old('comments') }}</textarea>
            <label class="form-label">Photos <span id="photoReq" class="text-danger d-none">(zaroori)</span> — max {{ config('returns.max_photos') }}</label>
            <input type="file" name="photos[]" class="form-control" accept="image/*" multiple>
        </div></div>

        {{-- 3. Resolution --}}
        <div class="card mb-3"><div class="card-body">
            <h6>3. Aap kya chahte hain?</h6>
            <label class="me-4"><input type="radio" name="type" value="refund" checked> Refund</label>
            <label><input type="radio" name="type" value="replacement"> Replacement (same product)</label>
        </div></div>

        {{-- 4. Refund method --}}
        <div class="card mb-3" id="refundBox"><div class="card-body">
            <h6>4. Refund kahan chahiye?</h6>
            @unless($isCod)
                <label class="d-block"><input type="radio" name="refund_method" value="original" checked> Original payment method (3-5 working days)</label>
            @endunless
            <label class="d-block"><input type="radio" name="refund_method" value="upi" @checked($isCod)> UPI ID</label>
            <label class="d-block"><input type="radio" name="refund_method" value="bank"> Bank account</label>

            <div id="upiBox" class="mt-2 d-none"><input name="refund_upi" class="form-control" placeholder="name@upi" value="{{ old('refund_upi') }}"></div>
            <div id="bankBox" class="mt-2 d-none">
                <input name="refund_account_name" class="form-control mb-2" placeholder="Account holder name" value="{{ old('refund_account_name') }}">
                <input name="refund_account_number" class="form-control mb-2" placeholder="Account number" value="{{ old('refund_account_number') }}">
                <input name="refund_ifsc" class="form-control" placeholder="IFSC" value="{{ old('refund_ifsc') }}">
            </div>
        </div></div>

        {{-- 5. Pickup address (field names apne orders table ke hisaab se adjust karo) --}}
        <div class="card mb-3"><div class="card-body">
            <h6>5. Pickup address</h6>
            <input name="pickup_name" class="form-control mb-2" placeholder="Name" value="{{ old('pickup_name', $order->name ?? '') }}" required>
            <input name="pickup_phone" class="form-control mb-2" placeholder="10 digit mobile" value="{{ old('pickup_phone', $order->phone ?? '') }}" required>
            <textarea name="pickup_address" class="form-control mb-2" rows="2" placeholder="Full address" required>{{ old('pickup_address', $order->address ?? '') }}</textarea>
            <input name="pickup_pincode" class="form-control" placeholder="Pincode" value="{{ old('pickup_pincode', $order->pincode ?? '') }}" required>
        </div></div>

        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="agree" id="agree" required>
            <label for="agree" class="form-check-label small">
                Main confirm karta/karti hoon ki product unused hai, original packaging, tag aur certificate ke saath wapas dunga/dungi.
                <a href="{{ route('returns.and.exchanges') }}" target="_blank">Return policy</a>
            </label>
        </div>

        <button class="btn w-100 text-white" style="background:#D4AF55">Submit Return Request</button>
    </form>
</div>

<script>
const photoReq = @json(config('returns.photo_required'));
const $ = s => document.querySelector(s);
$('#reason').addEventListener('change', e => $('#photoReq').classList.toggle('d-none', !photoReq.includes(e.target.value)));
function syncRefund() {
    const type = document.querySelector('[name=type]:checked').value;
    $('#refundBox').classList.toggle('d-none', type !== 'refund');
    const m = (document.querySelector('[name=refund_method]:checked') || {}).value;
    $('#upiBox').classList.toggle('d-none', m !== 'upi');
    $('#bankBox').classList.toggle('d-none', m !== 'bank');
}
document.querySelectorAll('[name=type],[name=refund_method]').forEach(el => el.addEventListener('change', syncRefund));
syncRefund();
</script>
@endsection
