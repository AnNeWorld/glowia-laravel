
@extends('layout.app')

@section('content')
@php
    $steps = \App\Models\OrderReturn::STEPS ?? [];
    $statuses = \App\Models\OrderReturn::STATUSES ?? [];

    $failed = in_array($return->status, [
        'rejected',
        'cancelled',
        'qc_failed',
    ], true);

    $current = array_search($return->status, $steps, true);
    $current = ($current === false) ? -1 : $current;

    // Safely handle missing or null relationships
    $items = $return->items ?? collect();
    $images = $return->images ?? collect();
    $logs = $return->logs ?? collect();

    $createdAt = $return->created_at;
    $pickupDate = $return->pickup_date;

    $statusLabel = $return->status_label
        ?? ($statuses[$return->status] ?? ucfirst(str_replace('_', ' ', $return->status)));

    $reasonLabel = $return->reason_label
        ?? ucfirst(str_replace('_', ' ', $return->reason ?? ''));

    $refundMethod = $return->refund_method ?? 'original';
@endphp

<div class="container py-4" style="max-width: 820px">

    {{-- Success and error messages --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"
                    aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"
                    aria-label="Close"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please check the following:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Return heading --}}
    <div class="d-flex justify-content-between align-items-start mb-3">
        <div>
            <h5 class="mb-1">
                Return #{{ $return->return_number ?? $return->id }}
            </h5>

            <small class="text-muted">
                Order #{{ $return->order_id }}

                @if($createdAt)
                    · {{ $createdAt->format('d M Y') }}
                @endif
            </small>
        </div>

        <span class="badge {{ $failed ? 'bg-danger' : 'bg-success' }} fs-6">
            {{ $statusLabel }}
        </span>
    </div>

    {{-- Rejection and QC messages --}}
    @if($return->status === 'rejected')
        <div class="alert alert-danger">
            <strong>Rejection reason:</strong>
            {{ $return->rejected_reason ?: 'Please contact customer support for details.' }}
        </div>
    @elseif($return->status === 'qc_failed')
        <div class="alert alert-danger">
            <strong>Quality check failed:</strong>
            {{ $return->qc_notes ?: 'Please contact customer support for details.' }}

            <div class="mt-1">
                Please contact customer support regarding the next steps.
            </div>
        </div>
    @elseif($return->status === 'cancelled')
        <div class="alert alert-secondary">
            This return request has been cancelled.
        </div>
    @endif

    {{-- Return progress tracker --}}
    @unless($failed)
        @if(count($steps))
            <div class="card shadow-sm mb-3">
                <div class="card-body">
                    <h6 class="mb-3">Return Progress</h6>

                    @foreach($steps as $i => $step)
                        @php
                            $done = $i <= $current;

                            $stepLabel = $step === 'completed'
                                ? (($return->type ?? 'refund') === 'replacement'
                                    ? 'Replacement Shipped'
                                    : 'Refund Completed')
                                : ($statuses[$step] ?? ucfirst(str_replace('_', ' ', $step)));
                        @endphp

                        <div class="d-flex align-items-center mb-3">
                            <span
                                class="rounded-circle d-inline-flex align-items-center justify-content-center me-2"
                                style="width: 22px; height: 22px; flex-shrink: 0;
                                background: {{ $done ? '#D4AF55' : '#e5e7eb' }};
                                color: {{ $done ? '#fff' : '#666' }};">
                                @if($done)
                                    ✓
                                @else
                                    {{ $i + 1 }}
                                @endif
                            </span>

                            <span class="{{ $done ? 'fw-semibold' : 'text-muted' }}">
                                {{ $stepLabel }}
                            </span>
                        </div>
                    @endforeach

                    @if($pickupDate)
                        <hr>

                        <div class="small">
                            <strong>Pickup date:</strong>
                            {{ \Illuminate\Support\Carbon::parse($pickupDate)->format('d M Y') }}

                            @if($return->courier_name)
                                <span> · {{ $return->courier_name }}</span>
                            @endif

                            @if($return->awb_number)
                                <div class="mt-1">
                                    <strong>AWB / Tracking number:</strong>
                                    {{ $return->awb_number }}
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        @endif
    @endunless

    {{-- Returned items --}}
    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <h6 class="mb-3">Returned Items</h6>

            @forelse($items as $item)
                <div class="d-flex justify-content-between align-items-start gap-3 mb-2">
                    <div>
                        <div class="fw-semibold">
                            {{ $item->product->name ?? 'Item' }}
                        </div>

                        <small class="text-muted">
                            Quantity: {{ $item->quantity ?? 1 }}
                        </small>
                    </div>

                    <div class="text-nowrap">
                        ₹{{ number_format(
                            (float) ($item->price ?? 0) * (int) ($item->quantity ?? 1),
                            2
                        ) }}
                    </div>
                </div>
            @empty
                <p class="text-muted mb-0">
                    No item details are available for this return.
                </p>
            @endforelse

            <hr>

            <div class="mb-2">
                <strong>Reason:</strong>
                {{ $reasonLabel }}
            </div>

            @if($return->comments)
                <div class="mb-2">
                    <strong>Comments:</strong>
                    {{ $return->comments }}
                </div>
            @endif

            {{-- Refund information --}}
            @if(($return->type ?? 'refund') === 'refund')
                <div class="mb-2">
                    <strong>Refund amount:</strong>
                    ₹{{ number_format((float) ($return->refund_amount ?? 0), 2) }}

                    <span class="text-muted">
                        ({{ strtoupper($refundMethod) }})
                    </span>
                </div>

                @if($return->refund_reference)
                    <div class="mb-2">
                        <strong>Refund reference / UTR:</strong>
                        {{ $return->refund_reference }}
                    </div>
                @endif

                @if($return->refunded_at)
                    <div class="mb-2">
                        <strong>Refund date:</strong>
                        {{ \Illuminate\Support\Carbon::parse($return->refunded_at)->format('d M Y, h:i A') }}
                    </div>
                @endif
            @else
                <div class="mb-2">
                    <strong>Resolution:</strong>
                    Replacement
                </div>
            @endif

            {{-- Uploaded images --}}
            @if($images->count())
                <hr>
                <h6 class="mb-2">Product Images</h6>

                <div class="d-flex flex-wrap gap-2">
                    @foreach($images as $image)
                        @if(!empty($image->path))
                            <a
                                href="{{ asset('storage/' . ltrim($image->path, '/')) }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                aria-label="View return image">

                                <img
                                    src="{{ asset('storage/' . ltrim($image->path, '/')) }}"
                                    alt="Return product image"
                                    width="80"
                                    height="80"
                                    loading="lazy"
                                    class="rounded border"
                                    style="object-fit: cover;">
                            </a>
                        @endif
                    @endforeach
                </div>
            @else
                <div class="mt-2">
                    <small class="text-muted">No images uploaded.</small>
                </div>
            @endif
        </div>
    </div>

    {{-- Return activity / updates --}}
    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <h6 class="mb-3">Return Updates</h6>

            @forelse($logs as $log)
                <div class="border-bottom py-2">
                    <small class="text-muted">
                        @if($log->created_at)
                            {{ $log->created_at->format('d M Y, h:i A') }}
                        @endif
                    </small>

                    <div>
                        {{ $log->note ?: ($statuses[$log->status] ?? ucfirst(str_replace('_', ' ', $log->status ?? 'Update'))) }}
                    </div>
                </div>
            @empty
                <p class="text-muted mb-0">
                    No updates available yet.
                </p>
            @endforelse
        </div>
    </div>

    {{-- Cancel return --}}
    @if(method_exists($return, 'isCancellable') && $return->isCancellable())
        <div class="mb-3">
            <form
                method="POST"
                action="{{ route('returns.cancel', $return->id) }}"
                onsubmit="return confirm('Are you sure you want to cancel this return?')">

                @csrf

                <button type="submit" class="btn btn-outline-danger">
                    Cancel Return
                </button>
            </form>
        </div>
    @endif

    <div class="mt-3">
        <a href="{{ url('/my-returns') }}" class="btn btn-outline-secondary">
            Back to My Returns
        </a>
    </div>

</div>
@endsection
