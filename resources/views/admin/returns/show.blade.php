@extends('admin.app')

@section('content')
@php
    $s = $return->status;
    $returnImages = $return->images()->get();
    $returnLogs = $return->logs()->get();
@endphp
<div class="container-fluid py-3">
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif
    @if($errors->any()) <div class="alert alert-danger">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div> @endif

    <div class="d-flex justify-content-between mb-3">
        <h4>{{ $return->return_number }} <small class="text-muted">· Order #{{ $return->order_id }}</small></h4>
        <span class="badge bg-warning text-dark fs-6">{{ $return->status_label }}</span>
    </div>

    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card mb-3"><div class="card-body">
                <h6>Items</h6>
                @foreach($return->items as $it)
                    <div class="d-flex justify-content-between"><span>{{ $it->product->name ?? 'Item' }} × {{ $it->quantity }}</span><span>₹{{ number_format($it->price * $it->quantity) }}</span></div>
                @endforeach
                <hr>
                <div><b>Reason:</b> {{ $return->reason_label }}</div>
                <div><b>Comments:</b> {{ $return->comments ?: '—' }}</div>
                <div class="mt-2">
                    @foreach($returnImages as $img)
                        <a href="{{ asset('storage/'.$img->path) }}" target="_blank"><img src="{{ asset('storage/'.$img->path) }}" width="90" height="90" class="rounded me-1" style="object-fit:cover"></a>
                    @endforeach
                </div>
            </div></div>

            <div class="card mb-3"><div class="card-body">
                <h6>Customer / Pickup</h6>
                {{ $return->pickup_name }} · {{ $return->pickup_phone }}<br>
                {{ $return->pickup_address }} – {{ $return->pickup_pincode }}
                <hr>
                <h6>Refund</h6>
                Type: <b>{{ ucfirst($return->type) }}</b> · ₹{{ number_format($return->refund_amount) }} via <b>{{ strtoupper($return->refund_method) }}</b><br>
                @if($return->refund_method === 'upi') UPI: {{ $return->refund_upi }} @endif
                @if($return->refund_method === 'bank') {{ $return->refund_account_name }} · A/C {{ $return->refund_account_number }} · {{ $return->refund_ifsc }} @endif
            </div></div>

            <div class="card"><div class="card-body">
                <h6>Timeline</h6>
                @foreach($returnLogs as $l)
                    <div class="border-bottom py-1"><small class="text-muted">{{ $l->created_at->format('d M, h:i A') }} · {{ $l->actor }}</small><br>{{ $l->note }}</div>
                @endforeach
            </div></div>
        </div>

        {{-- Actions: sirf current status ke hisaab se dikhte hain --}}
        <div class="col-lg-5">
            @if($s === 'requested')
                <div class="card mb-3"><div class="card-body">
                    <form method="POST" action="{{ route('admin.returns.approve', $return->id) }}" class="mb-3">@csrf<button class="btn btn-success w-100">Approve Return</button></form>
                    <form method="POST" action="{{ route('admin.returns.reject', $return->id) }}">@csrf
                        <textarea name="rejected_reason" class="form-control mb-2" placeholder="Reject reason (customer ko dikhega)" required></textarea>
                        <button class="btn btn-outline-danger w-100">Reject</button>
                    </form>
                </div></div>
            @endif

            @if(in_array($s, ['approved', 'pickup_scheduled']))
                <div class="card mb-3"><div class="card-body">
                    <h6>Schedule pickup</h6>
                    <form method="POST" action="{{ route('admin.returns.pickup', $return->id) }}">@csrf
                        <input type="date" name="pickup_date" class="form-control mb-2" value="{{ optional($return->pickup_date)->format('Y-m-d') }}" required>
                        <input name="courier_name" class="form-control mb-2" placeholder="Courier (India Post, Delhivery...)" value="{{ $return->courier_name }}" required>
                        <input name="awb_number" class="form-control mb-2" placeholder="AWB / tracking no" value="{{ $return->awb_number }}">
                        <button class="btn btn-dark w-100">Save pickup</button>
                    </form>
                    @if($s === 'pickup_scheduled')
                        <form method="POST" action="{{ route('admin.returns.pickedup', $return->id) }}" class="mt-2">@csrf<button class="btn btn-outline-dark w-100">Mark Picked Up</button></form>
                    @endif
                </div></div>
            @endif

            @if(in_array($s, ['pickup_scheduled', 'picked_up']))
                <form method="POST" action="{{ route('admin.returns.received', $return->id) }}" class="mb-3">@csrf<button class="btn btn-primary w-100">Mark Received at Store</button></form>
            @endif

            @if($s === 'received')
                <div class="card mb-3"><div class="card-body">
                    <h6>Quality Check</h6>
                    <form method="POST" action="{{ route('admin.returns.qc', $return->id) }}">@csrf
                        <select name="qc_result" class="form-select mb-2" required>
                            <option value="pass">Pass — product sahi hai</option>
                            <option value="fail">Fail — used / damaged / fake claim</option>
                        </select>
                        <textarea name="qc_notes" class="form-control mb-2" placeholder="QC notes" required></textarea>
                        <label class="d-block mb-2"><input type="checkbox" name="restock" value="1" checked> Pass hone par stock wapas add karo</label>
                        <button class="btn btn-dark w-100">Save QC</button>
                    </form>
                </div></div>
            @endif

            @if($s === 'qc_passed')
                <div class="card mb-3"><div class="card-body">
                    <h6>{{ $return->type === 'replacement' ? 'Replacement ship karo' : 'Refund process karo' }}</h6>
                    <form method="POST" action="{{ route('admin.returns.complete', $return->id) }}">@csrf
                        <input name="refund_reference" class="form-control mb-2" placeholder="{{ $return->type === 'replacement' ? 'New order / AWB no' : 'Refund UTR / Reference no' }}">
                        @if($return->type === 'refund' && $return->refund_method === 'original')
                            <label class="d-block mb-2"><input type="checkbox" name="auto_razorpay" value="1"> Razorpay se auto-refund karo</label>
                        @endif
                        <button class="btn btn-success w-100">{{ $return->type === 'replacement' ? 'Mark Replacement Shipped' : 'Mark Refund Completed' }}</button>
                    </form>
                </div></div>
            @endif

            <div class="card"><div class="card-body">
                <h6>Internal note</h6>
                <form method="POST" action="{{ route('admin.returns.note', $return->id) }}">@csrf
                    <textarea name="admin_notes" class="form-control mb-2" rows="2">{{ $return->admin_notes }}</textarea>
                    <button class="btn btn-sm btn-outline-dark">Save</button>
                </form>
            </div></div>
        </div>
    </div>
</div>
@endsection