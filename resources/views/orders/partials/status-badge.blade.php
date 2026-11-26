@if($status == 'pending')
    <span class="badge bg-warning text-dark">Pending</span>
@elseif($status == 'processing')
    <span class="badge bg-info text-dark">Processing</span>
@elseif($status == 'completed')
    <span class="badge bg-success">Completed</span>
@elseif($status == 'cancelled')
    <span class="badge bg-danger">Cancelled</span>
@elseif($status == 'delivered')
    <span class="badge bg-primary">Delivered</span>
@else
    <span class="badge bg-secondary">{{ $status ?? 'N/A' }}</span>
@endif