@extends('admin.app')

@section('content')
<div class="container-fluid py-3">
    <h4>Return Requests</h4>
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif

    <div class="mb-3 d-flex flex-wrap gap-2">
        <a href="{{ route('admin.returns.index') }}" class="btn btn-sm btn-outline-dark">All</a>
        @foreach(\App\Models\OrderReturn::STATUSES as $k => $v)
            <a href="{{ route('admin.returns.index', ['status' => $k]) }}" class="btn btn-sm {{ request('status') == $k ? 'btn-dark' : 'btn-outline-secondary' }}">{{ $v }} ({{ $counts[$k] ?? 0 }})</a>
        @endforeach
    </div>

    <form class="mb-3"><input name="q" value="{{ request('q') }}" class="form-control" style="max-width:320px" placeholder="Return no / Order ID / phone"></form>

    <table class="table table-hover bg-white">
        <thead><tr><th>Return #</th><th>Order</th><th>Customer</th><th>Items</th><th>Reason</th><th>Type</th><th>Amount</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @foreach($returns as $r)
            <tr>
                <td>{{ $r->return_number }}<br><small class="text-muted">{{ $r->created_at->format('d M') }}</small></td>
                <td>#{{ $r->order_id }}</td>
                <td>{{ $r->pickup_name }}<br><small>{{ $r->pickup_phone }}</small></td>
                <td>{{ $r->items->sum('quantity') }}</td>
                <td>{{ $r->reason_label }}</td>
                <td>{{ ucfirst($r->type) }}</td>
                <td>₹{{ number_format($r->refund_amount) }}</td>
                <td><span class="badge bg-warning text-dark">{{ $r->status_label }}</span></td>
                <td><a href="{{ route('admin.returns.show', $r->id) }}" class="btn btn-sm btn-dark">Open</a></td>
            </tr>
        @endforeach
        </tbody>
    </table>
    {{ $returns->links() }}
</div>
@endsection
