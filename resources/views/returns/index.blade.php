@extends('layout.app')

@section('content')
<div class="container py-4">
    <h4 class="mb-3">My Returns</h4>
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif

    @forelse($returns as $r)
        <a href="{{ route('returns.show', $r->id) }}" class="card mb-2 text-decoration-none text-dark">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="fw-semibold">{{ $r->return_number }} · Order #{{ $r->order_id }}</div>
                    <small class="text-muted">{{ $r->items->map(fn($i) => ($i->product->name ?? 'Item') . ' ×' . $i->quantity)->implode(', ') }}</small>
                </div>
                <span class="badge bg-warning text-dark">{{ $r->status_label }}</span>
            </div>
        </a>
    @empty
        <p class="text-muted">Abhi tak koi return request nahi hai.</p>
    @endforelse

    {{ $returns->links() }}
</div>
@endsection
