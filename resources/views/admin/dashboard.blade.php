@extends('admin.app')

@section('content')

@php
	use Illuminate\Support\Facades\Route as R;

	$link = fn($name, $params = []) => R::has($name) ? route($name, $params) : 'javascript:void(0);';

	$ranges = [
		'today'     => 'Today',
		'7days'     => 'Last 7 Days',
		'30days'    => 'Last 30 Days',
		'month'     => 'This Month',
		'lastmonth' => 'Last Month',
		'year'      => 'This Year',
	];

	// Card gradients (8 KPI cards)
	$grads = [
		'linear-gradient(135deg,#6c5ce7,#a29bfe)',
		'linear-gradient(135deg,#0984e3,#74b9ff)',
		'linear-gradient(135deg,#00b894,#55efc4)',
		'linear-gradient(135deg,#e17055,#fab1a0)',
		'linear-gradient(135deg,#e84393,#fd79a8)',
		'linear-gradient(135deg,#00cec9,#81ecec)',
		'linear-gradient(135deg,#fdcb6e,#f39c12)',
		'linear-gradient(135deg,#d63031,#ff7675)',
	];
	$snapColors = ['#6c5ce7','#00b894','#b2bec3','#fdcb6e','#d63031','#0984e3','#e84393','#f39c12','#00cec9','#6c5ce7','#0984e3'];

	$badge = function ($s) {
		$s = strtolower((string) $s);
		if (in_array($s, ['paid', 'completed', 'success', 'delivered'])) return 'badge-soft-success';
		if (in_array($s, ['cancelled', 'canceled', 'failed', 'returned', 'refunded', 'rejected'])) return 'badge-soft-danger';
		if (in_array($s, ['shipped', 'confirmed', 'processing', 'out_for_delivery'])) return 'badge-soft-info';
		return 'badge-soft-warning';
	};
@endphp

<div class="content pb-0">

	<!-- Page Header -->
	<div class="d-flex align-items-center justify-content-between gap-2 mb-4 flex-wrap">
		<div>
			<h4 class="mb-0">Dashboard</h4>
			<p class="mb-0 text-muted fs-13">Welcome back, here's what's happening with your store — <strong>{{ $rangeLabel }}</strong>.</p>
		</div>
		<div class="gap-2 d-flex align-items-center flex-wrap">
			<div class="dropdown">
				<a href="javascript:void(0);" class="btn btn-outline-light shadow dropdown-toggle d-inline-flex align-items-center" data-bs-toggle="dropdown">
					<i class="ti ti-calendar me-2"></i>{{ $rangeLabel }}
				</a>
				<ul class="dropdown-menu dropdown-menu-end p-2">
					@foreach($ranges as $key => $label)
						<li><a class="dropdown-item rounded-1 {{ $range === $key ? 'active' : '' }}" href="{{ request()->url() }}?range={{ $key }}">{{ $label }}</a></li>
					@endforeach
				</ul>
			</div>

			<a href="{{ $link('products.create') }}" class="btn btn-primary d-inline-flex align-items-center">
				<i class="ti ti-plus me-1"></i> Add Product
			</a>
			<a href="{{ $link('orders.index') }}" class="btn btn-outline-light shadow d-inline-flex align-items-center">
				<i class="ti ti-shopping-cart me-1"></i> Orders
			</a>
			<a href="javascript:void(0);" onclick="location.reload();" class="btn btn-icon btn-outline-light shadow" data-bs-toggle="tooltip" title="Refresh">
				<i class="ti ti-refresh"></i>
			</a>
		</div>
	</div>

	<!-- SALES SUMMARY -->
	<div class="row">
		@foreach($salesSummary as $ss)
			<div class="col-xl col-md-4 col-sm-6 d-flex">
				<div class="card flex-fill" style="border-left:4px solid {{ $ss['color'] }};">
					<div class="card-body py-3 d-flex align-items-center justify-content-between">
						<div>
							<p class="fw-medium mb-1 fs-13 text-muted">{{ $ss['label'] }} Sales</p>
							<h5 class="mb-0" style="color:{{ $ss['color'] }}">₹{{ number_format($ss['data']['amount']) }}</h5>
							<p class="fs-12 text-muted mb-0">{{ $ss['data']['orders'] }} order(s)</p>
						</div>
						<span class="d-flex align-items-center justify-content-center rounded-circle" style="width:42px;height:42px;background:{{ $ss['color'] }}22;color:{{ $ss['color'] }}">
							<i class="ti {{ $ss['icon'] }} fs-20"></i>
						</span>
					</div>
				</div>
			</div>
		@endforeach
	</div>

	<!-- KEY METRICS (colorful) -->
	<div class="row">
		@foreach($kpis as $k)
			<div class="col-xl-3 col-sm-6 d-flex">
				<div class="card flex-fill border-0 shadow-sm" style="background:{{ $grads[$loop->index % count($grads)] }}; color:#fff; overflow:hidden;">
					<div class="card-body position-relative">
						<p class="fw-medium mb-1" style="color:rgba(255,255,255,.9)">{{ $k['label'] }}</p>
						<h4 class="mb-3 text-white">{{ $k['value'] }}</h4>
						<div class="d-flex align-items-center gap-2 flex-wrap">
							@if($k['growth'] !== null)
								<span class="d-inline-flex align-items-center badge rounded-pill border-0" style="background:rgba(255,255,255,.25);color:#fff">
									<i class="ti ti-arrow-{{ $k['growth'] >= 0 ? 'up' : 'down' }}-right fs-12 me-1"></i>{{ $k['growth'] >= 0 ? '+' : '' }}{{ $k['growth'] }}%
								</span>
							@endif
							<p class="mb-0 fs-13" style="color:rgba(255,255,255,.9)">{{ $k['sub'] }}</p>
						</div>
						<span class="position-absolute d-flex align-items-center justify-content-center rounded-circle" style="top:16px;right:16px;width:46px;height:46px;background:rgba(255,255,255,.25)">
							<i class="ti {{ $k['icon'] }} fs-24 text-white"></i>
						</span>
						<i class="ti {{ $k['icon'] }} position-absolute" style="right:-10px;bottom:-14px;font-size:80px;opacity:.12"></i>
					</div>
				</div>
			</div>
		@endforeach
	</div>

	<!-- SALES CHART + ORDER STATUS -->
	<div class="row">
		<div class="col-xl-8 d-flex">
			<div class="card flex-fill">
				<div class="card-body">
					<h5 class="mb-3 fs-16 fw-bold d-inline-flex"><span class="line-title d-block me-2"></span>Sales Overview</h5>
					<div id="salesChart"></div>
				</div>
			</div>
		</div>

		<div class="col-xl-4 d-flex">
			<div class="card flex-fill">
				<div class="card-body">
					<h5 class="mb-3 fs-16 fw-bold d-inline-flex"><span class="line-title d-block me-2"></span>Order Status</h5>
					@if($statusBreakdown->sum() > 0)
						<div id="orderStatusChart"></div>
					@else
						<p class="text-muted mb-0">No orders yet.</p>
					@endif
				</div>
			</div>
		</div>
	</div>

	<!-- STORE SNAPSHOT -->
	<div class="row">
		@foreach($snapshot as $s)
			@php $col = $snapColors[$loop->index % count($snapColors)]; @endphp
			<div class="col-xl-3 col-md-4 col-sm-6 d-flex">
				<div class="card flex-fill" style="border-left:4px solid {{ $col }};">
					<div class="card-body d-flex align-items-center justify-content-between">
						<div class="d-flex align-items-center gap-3">
							<span class="avatar avatar-md rounded-circle d-flex align-items-center justify-content-center" style="background:{{ $col }}22;color:{{ $col }}"><i class="ti {{ $s['icon'] }} fs-18"></i></span>
							<div>
								<p class="fw-medium mb-1 d-flex align-items-center gap-2 fs-13">
									{{ $s['label'] }}
									@if($s['badge'])<span class="badge badge-soft-danger rounded-pill">{{ $s['badge'] }}</span>@endif
								</p>
								<h5 class="mb-0" style="color:{{ $col }}">{{ $s['value'] }}</h5>
							</div>
						</div>
						@if($s['link'])
							<a href="{{ $link($s['link']) }}" class="btn btn-sm btn-light">View</a>
						@endif
					</div>
				</div>
			</div>
		@endforeach
	</div>

	<!-- TOP PRODUCTS / CATEGORY SALES / TOP CUSTOMERS -->
	<div class="row">

		<div class="col-xl-4 d-flex">
			<div class="card flex-fill">
				<div class="card-body">
					<h5 class="mb-3 fs-16 fw-bold d-inline-flex"><span class="line-title d-block me-2"></span>Top Selling Products</h5>
					@forelse($topProducts as $p)
						<div class="d-flex align-items-center justify-content-between gap-2 mb-3">
							<div class="d-flex align-items-center">
								<span class="avatar avatar-md border rounded-circle flex-shrink-0 bg-light d-flex align-items-center justify-content-center overflow-hidden">
									@if($p->image)
										<img src="{{ asset('storage/' . $p->image) }}" alt="" class="w-100 h-100 object-fit-cover">
									@else
										<i class="ti ti-gem"></i>
									@endif
								</span>
								<div class="ms-2">
									<p class="fw-medium text-truncate mb-1 fs-14" style="max-width:170px">{{ $p->name }}</p>
									<p class="fs-13 mb-0">Sold: {{ $p->qty }} unit{{ $p->qty != 1 ? 's' : '' }}@if($p->amount > 0) · ₹{{ number_format($p->amount) }}@endif</p>
								</div>
							</div>
							<span class="badge badge-soft-success rounded-pill border-0">#{{ $loop->iteration }}</span>
						</div>
					@empty
						<p class="text-muted mb-0">No product sales in this period.</p>
					@endforelse
				</div>
			</div>
		</div>

		<div class="col-xl-4 d-flex">
			<div class="card flex-fill">
				<div class="card-body">
					<h5 class="mb-3 fs-16 fw-bold d-inline-flex"><span class="line-title d-block me-2"></span>Sales by Category</h5>
					@if($categorySales->count())
						<div id="categoryChart"></div>
					@else
						<p class="text-muted mb-0">No category sales in this period.</p>
					@endif
				</div>
			</div>
		</div>

		<div class="col-xl-4 d-flex">
			<div class="card flex-fill">
				<div class="card-body">
					<h5 class="mb-3 fs-16 fw-bold d-inline-flex"><span class="line-title d-block me-2"></span>Top Customers</h5>
					@forelse($topCustomers as $c)
						<div class="d-flex align-items-center justify-content-between mb-3">
							<div class="d-flex align-items-center">
								<span class="avatar avatar-md rounded-circle bg-light d-flex align-items-center justify-content-center fw-bold">{{ strtoupper(substr($c->cname ?: $c->email, 0, 1)) }}</span>
								<div class="ms-2">
									<p class="fw-medium mb-0 fs-14">{{ $c->cname ?: 'Customer' }}</p>
									<p class="fs-12 text-muted mb-0 text-truncate" style="max-width:170px">{{ $c->email }}</p>
								</div>
							</div>
							<div class="text-end">
								<p class="fw-medium mb-0 fs-14">₹{{ number_format($c->spent) }}</p>
								<p class="fs-12 text-muted mb-0">{{ $c->orders_count }} order(s)</p>
							</div>
						</div>
					@empty
						<p class="text-muted mb-0">No customer orders yet.</p>
					@endforelse
				</div>
			</div>
		</div>

	</div>

	<!-- LOW STOCK / ENQUIRIES / REVIEWS -->
	<div class="row">

		<div class="col-xl-4 d-flex">
			<div class="card flex-fill">
				<div class="card-body">
					<div class="d-flex align-items-center justify-content-between mb-3">
						<h5 class="mb-0 fs-16 fw-bold d-inline-flex"><span class="line-title d-block me-2"></span>Low Stock Alerts</h5>
						<a href="{{ $link('products.index') }}?stock=out" class="btn btn-sm btn-light">View All</a>
					</div>
					@forelse($lowStockList as $p)
						<div class="d-flex align-items-center justify-content-between mb-3">
							<div class="d-flex align-items-center">
								<span class="avatar avatar-md border rounded-circle bg-light d-flex align-items-center justify-content-center overflow-hidden">
									@if(!empty($p->images) && is_array($p->images))
										<img src="{{ asset('storage/' . $p->images[0]) }}" alt="" class="w-100 h-100 object-fit-cover">
									@else
										<i class="ti ti-gem"></i>
									@endif
								</span>
								<p class="fw-medium mb-0 ms-2 fs-14 text-truncate" style="max-width:170px">{{ $p->name }}</p>
							</div>
							<span class="badge rounded-pill border-0 {{ $p->stock_qty <= 0 ? 'badge-soft-danger' : 'badge-soft-warning' }}">
								{{ $p->stock_qty <= 0 ? 'Out of stock' : (int) $p->stock_qty . ' left' }}
							</span>
						</div>
					@empty
						<p class="text-muted mb-0">All products are well stocked 🎉</p>
					@endforelse
				</div>
			</div>
		</div>

		<div class="col-xl-4 d-flex">
			<div class="card flex-fill">
				<div class="card-body">
					<h5 class="mb-3 fs-16 fw-bold d-inline-flex"><span class="line-title d-block me-2"></span>Recent Enquiries</h5>
					@forelse($recentEnquiries as $e)
						<div class="mb-3 pb-2 border-bottom">
							<div class="d-flex justify-content-between">
								<p class="fw-medium mb-0 fs-14">{{ $e->name }}</p>
								<span class="fs-12 text-muted">{{ optional($e->created_at)->diffForHumans() }}</span>
							</div>
							<p class="fs-13 mb-0 text-muted">
								{{ $e->phone }}@if($e->jewellery_type) · {{ $e->jewellery_type }}@endif @if($e->budget) · {{ $e->budget }}@endif
							</p>
							@if($e->message)<p class="fs-13 mb-0 text-truncate">{{ $e->message }}</p>@endif
						</div>
					@empty
						<p class="text-muted mb-0">No enquiries yet.</p>
					@endforelse
				</div>
			</div>
		</div>

		<div class="col-xl-4 d-flex">
			<div class="card flex-fill">
				<div class="card-body">
					<h5 class="mb-3 fs-16 fw-bold d-inline-flex"><span class="line-title d-block me-2"></span>Recent Reviews</h5>
					@forelse($recentReviews as $r)
						<div class="mb-3 pb-2 border-bottom">
							<div class="d-flex justify-content-between">
								<span class="text-warning">{{ str_repeat('★', (int) $r->rating) }}<span class="text-muted">{{ str_repeat('★', 5 - (int) $r->rating) }}</span></span>
								<span class="fs-12 text-muted">{{ optional($r->created_at)->diffForHumans() }}</span>
							</div>
							<p class="fs-13 fw-medium mb-0">{{ optional($r->product)->name ?? 'Product' }}</p>
							<p class="fs-13 mb-0 text-muted text-truncate">{{ $r->comment }}</p>
						</div>
					@empty
						<p class="text-muted mb-0">No reviews yet.</p>
					@endforelse
				</div>
			</div>
		</div>

	</div>

	@if($paymentBreakdown->count())
	<div class="row">
		<div class="col-12 d-flex">
			<div class="card flex-fill">
				<div class="card-body">
					<h5 class="mb-3 fs-16 fw-bold d-inline-flex"><span class="line-title d-block me-2"></span>Payment Methods</h5>
					<div class="d-flex flex-wrap gap-4">
						@foreach($paymentBreakdown as $pm => $total)
							<div><p class="mb-1 text-muted text-uppercase fs-12">{{ str_replace('_', ' ', $pm) }}</p><h5 class="mb-0">{{ number_format($total) }}</h5></div>
						@endforeach
					</div>
				</div>
			</div>
		</div>
	</div>
	@endif

	<!-- RECENT ORDERS -->
	<div class="row">
		<div class="col-md-12 d-flex">
			<div class="card flex-fill">
				<div class="card-body">
					<div class="d-flex align-items-center justify-content-between flex-wrap row-gap-3 mb-3">
						<h5 class="mb-0 fs-16 fw-bold d-inline-flex"><span class="line-title d-block me-2"></span>Recent Orders</h5>
						<a class="btn btn-sm btn-light d-inline-flex align-items-center" href="{{ $link('orders.index') }}">View All<i class="ti ti-chevron-right ms-1"></i></a>
					</div>
					<div class="table-responsive custom-table">
						<table class="table table-bordered table-nowrap">
							<thead class="table-white">
								<tr>
									<th>Order ID</th>
									<th>Customer</th>
									<th>Amount</th>
									<th>Status</th>
									<th>Date</th>
									<th class="text-end">Action</th>
								</tr>
							</thead>
							<tbody>
								@forelse($recentOrders as $order)
									@php $st = $statusCol ? ($order->{$statusCol} ?? 'pending') : 'pending'; @endphp
									<tr>
										<td>#{{ $order->order_id ?? $order->id }}</td>
										<td>
											{{ trim(($order->first_name ?? '') . ' ' . ($order->last_name ?? '')) ?: '—' }}
											@if(!empty($order->email))<br><small class="text-muted">{{ $order->email }}</small>@endif
										</td>
										<td>₹{{ number_format($order->total_amount ?? 0, 2) }}</td>
										<td><span class="badge rounded-pill border-0 {{ $badge($st) }}">{{ ucfirst($st) }}</span></td>
										<td>{{ $order->created_at ? $order->created_at->format('d M Y, h:i A') : '—' }}</td>
										<td class="text-end">
											<a href="{{ $link('orders.show', $order->id) }}" class="btn btn-icon btn-sm btn-outline-light" data-bs-toggle="tooltip" title="View Order"><i class="ti ti-eye"></i></a>
										</td>
									</tr>
								@empty
									<tr><td colspan="6" class="text-center text-muted py-4">No orders yet.</td></tr>
								@endforelse
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>

</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
	var inr = function (v) { return '₹' + Number(v).toLocaleString('en-IN'); };

	// ===== SALES (Revenue area + Orders line) =====
	new ApexCharts(document.querySelector('#salesChart'), {
		series: [
			{ name: 'Revenue', type: 'area', data: @json($chartRevenue) },
			{ name: 'Orders',  type: 'line', data: @json($chartOrders) }
		],
		chart: { height: 320, type: 'line', toolbar: { show: false } },
		colors: ['#6c5ce7', '#00b894'],
		stroke: { curve: 'smooth', width: [2, 2] },
		fill: { type: ['gradient', 'solid'], gradient: { opacityFrom: 0.4, opacityTo: 0.05 } },
		dataLabels: { enabled: false },
		xaxis: { categories: @json($chartLabels) },
		yaxis: [
			{ title: { text: 'Revenue' }, labels: { formatter: inr } },
			{ opposite: true, title: { text: 'Orders' }, labels: { formatter: function (v) { return Math.round(v); } } }
		],
		tooltip: { shared: true, y: [{ formatter: inr }, { formatter: function (v) { return v + ' orders'; } }] }
	}).render();

	// ===== ORDER STATUS DONUT =====
	@if($statusBreakdown->sum() > 0)
	var statusLabels = @json($statusBreakdown->keys()->map(fn($k) => ucfirst($k ?: 'unknown'))->values());
	var statusSeries = @json($statusBreakdown->values());
	new ApexCharts(document.querySelector('#orderStatusChart'), {
		series: statusSeries,
		labels: statusLabels,
		chart: { type: 'donut', height: 300 },
		legend: { position: 'bottom' },
		dataLabels: { enabled: true },
		plotOptions: { pie: { donut: { size: '65%', labels: { show: true, total: { show: true, label: 'Total Orders' } } } } }
	}).render();
	@endif

	// ===== CATEGORY SALES BAR =====
	@if($categorySales->count())
	new ApexCharts(document.querySelector('#categoryChart'), {
		series: [{ name: 'Units sold', data: @json($categorySales->pluck('qty')->map(fn($q) => (int) $q)->values()) }],
		chart: { type: 'bar', height: 280, toolbar: { show: false } },
		plotOptions: { bar: { horizontal: true, borderRadius: 4, distributed: true } },
		colors: ['#6c5ce7', '#00b894', '#0984e3', '#fdcb6e', '#e17055', '#e84393'],
		xaxis: { categories: @json($categorySales->pluck('cname')->values()) },
		legend: { show: false },
		dataLabels: { enabled: true }
	}).render();
	@endif
});
</script>
@endpush