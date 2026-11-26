<!DOCTYPE html>
<html lang="en">

<head>

	<!-- Meta Tags -->
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title>Admin Panel Glowiajewels</title>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="description" content="Glowia Jewels Admin Panel">
	<meta name="author" content="Glowia Jewels">
	<meta name="robots" content="noindex, nofollow">

	<!-- Favicon -->
	<link rel="shortcut icon" href="{{ asset('admin/assets/img/favicon.png') }}">

	<!-- Apple Icon -->
	<link rel="apple-touch-icon" href="{{ asset('admin/assets/img/apple-icon.png') }}">

	<!-- Theme Config Js -->
	<script src="{{ asset('admin/assets/js/theme-script.js') }}"></script>

	<!-- Font Awesome -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

	<!-- Bootstrap CSS -->
	<link rel="stylesheet" href="{{ asset('admin/assets/css/bootstrap.min.css') }}">

	<!-- Tabler Icon CSS -->
	<link rel="stylesheet" href="{{ asset('admin/assets/plugins/tabler-icons/tabler-icons.min.css') }}">

	<!-- Simplebar CSS -->
	<link rel="stylesheet" href="{{ asset('admin/assets/plugins/simplebar/simplebar.min.css') }}">

	<!-- Datatable CSS -->
	<link rel="stylesheet" href="{{ asset('admin/assets/plugins/datatables/css/dataTables.bootstrap5.min.css') }}">

	<!-- Daterangepicker CSS -->
	<link rel="stylesheet" href="{{ asset('admin/assets/plugins/daterangepicker/daterangepicker.css') }}">
<link href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
	<!-- Main CSS -->
	<link rel="stylesheet" href="{{ asset('admin/assets/css/style.css') }}" id="app-style">

	<!-- Google Font -->
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Rubik:wght@300;400;500;600;700&display=swap" rel="stylesheet">

	<style>
		body {
			font-family: 'Rubik', sans-serif;
		}
		.sidebar-contact .toggle-theme {
			display: none !important;
		}

		/* ═══════════ GREEN THEME ═══════════ */
		:root {
			--brand:       #198754;   /* main green — yahan se change karo */
			--brand-dark:  #146c43;   /* hover / active */
			--brand-light: rgba(255,255,255,.16);
		}

		/* ── Sidebar ── */
		.sidebar {
			background: var(--brand) !important;
		}
		.sidebar .sidebar-logo {
			background: var(--brand) !important;
			border-bottom: 1px solid rgba(255,255,255,.18);
		}
		.sidebar .sidebar-logo .sidenav-toggle-btn i,
		.sidebar .sidebar-logo .sidebar-close i {
			color: #fff !important;
		}
		.sidebar .sidebar-menu .menu-title span {
			color: rgba(255,255,255,.7) !important;
		}
		.sidebar .sidebar-menu ul li a,
		.sidebar .sidebar-menu ul li a i,
		.sidebar .sidebar-menu ul li a span {
			color: #fff !important;
		}
		.sidebar .sidebar-menu ul li a:hover {
			background: var(--brand-light) !important;
			border-radius: 8px;
		}
		.sidebar .sidebar-menu ul li a.active,
		.sidebar .sidebar-menu ul li a.subdrop {
			background: var(--brand-dark) !important;
			border-radius: 8px;
		}
		.sidebar .sidebar-menu ul ul li a {
			opacity: .92;
		}
		.sidebar .sidebar-menu ul ul li a.active {
			background: var(--brand-light) !important;
			font-weight: 600;
		}


		/* ── Sidebar icons (visible fix) ── */
		.sidebar .sidebar-menu ul li a > i {
			background: rgba(255,255,255,.22) !important;
			color: #fff !important;
			border-radius: 8px;
			width: 32px; height: 32px;
			display: inline-flex !important;
			align-items: center; justify-content: center;
			font-size: 15px !important;
			flex-shrink: 0;
		}
		.sidebar .sidebar-menu ul li a.active > i,
		.sidebar .sidebar-menu ul li a.subdrop > i {
			background: rgba(255,255,255,.3) !important;
		}
		.sidebar .sidebar-menu i.fa-solid {
			font-family: "Font Awesome 6 Free" !important;
			font-weight: 900 !important;
		}

		/* ── Topbar ── */
		.navbar-header {
			background: var(--brand) !important;
			border-bottom: 0 !important;
		}
		.navbar-header .logo,
		.navbar-header .logo span {
			background: transparent !important;
		}
		.navbar-header .logo img {
			background: transparent;
		}
		.navbar-header .topbar-link,
		.navbar-header .topbar-link i,
		.navbar-header .sidenav-toggle-btn i,
		.navbar-header .mobile-btn i {
			color: #fff !important;
		}
		.navbar-header .topbar-link:hover {
			background: var(--brand-light) !important;
		}
		.navbar-header .header-search .form-control {
			background: rgba(255,255,255,.18);
			border-color: transparent;
			color: #fff;
		}
		.navbar-header .header-search .form-control::placeholder { color: rgba(255,255,255,.75); }
		.navbar-header .header-search-icon i { color: #fff; }
		.navbar-header .header-line { background: rgba(255,255,255,.3) !important; }

		/* ═══════════ Order toast / blink ═══════════ */
		@keyframes orderRowBlink {
			0%, 100% { background-color: transparent; }
			50%      { background-color: rgba(25,135,84,.18); }
		}
		tr.order-row-new {
			animation: orderRowBlink 1s ease-in-out 4;
		}
		.order-toast {
			min-width: 300px;
			background: #fff;
			border-left: 4px solid #198754;
			border-radius: 8px;
			box-shadow: 0 6px 20px rgba(0,0,0,.15);
			padding: 12px 16px;
			margin-bottom: 10px;
			display: flex;
			align-items: center;
			gap: 10px;
			animation: toastSlideIn .3s ease-out;
		}
		@keyframes toastSlideIn {
			from { transform: translateX(120%); opacity: 0; }
			to   { transform: translateX(0);     opacity: 1; }
		}
		.order-toast .icon {
			width: 36px; height: 36px; flex-shrink: 0;
			background: #198754; color: #fff;
			border-radius: 50%;
			display: flex; align-items: center; justify-content: center;
			font-size: 16px;
		}
		.order-toast .msg { font-size: 14px; }
		.order-toast .msg strong { display: block; font-size: 14px; }
		.order-toast .close-toast {
			margin-left: auto; cursor: pointer; opacity: .5; border: 0; background: none; font-size: 14px;
		}
		.order-toast .close-toast:hover { opacity: 1; }
	</style>
</head>

<body>

	{{-- ═══════════ Toast container for new-order notifications ═══════════ --}}
	<div id="orderToastContainer" aria-live="polite" aria-atomic="true"
		 style="position:fixed; top:20px; right:20px; z-index:2000;">
	</div>

	<!-- Begin Wrapper -->
	<div class="main-wrapper">

		<!-- Topbar Start -->
		<header class="navbar-header">
			<div class="page-container topbar-menu">
				<div class="d-flex align-items-center gap-2">

					<!-- Logo -->
					<a href="{{ route('admin.dashboard') }}" class="logo">

						<!-- Logo Normal -->
						<span class="logo-light">
							<span class="logo-lg"><img src="{{ asset('images/logo.png') }}" alt="logo" class="img-fluid" style="max-height:80px;"></span>
							<span class="logo-sm"><img src="{{ asset('images/logo.png') }}" alt="small logo"></span>
						</span>

						<!-- Logo Dark -->
						<span class="logo-dark">
							<span class="logo-lg"><img src="{{ asset('images/logo.png') }}" alt="dark logo"></span>
						</span>
					</a>

					<!-- Sidebar Mobile Button -->
					<a id="mobile_btn" class="mobile-btn" href="#sidebar">
						<i class="ti ti-menu-deep fs-24"></i>
					</a>

					<button class="sidenav-toggle-btn btn border-0 p-0" id="toggle_btn2">
						<i class="ti ti-arrow-bar-to-right"></i>
					</button>

					<!-- Search -->
					<div class="me-auto d-flex align-items-center header-search d-lg-flex d-none">
						<div class="input-icon position-relative me-2">
							<input type="text" class="form-control" placeholder="Search Keyword">
							<span class="input-icon-addon d-inline-flex p-0 header-search-icon"><i class="ti ti-command"></i></span>
						</div>
					</div>

				</div>

				<div class="d-flex align-items-center">

					<!-- Search for Mobile -->
					<div class="header-item d-flex d-lg-none me-2">
						<button class="topbar-link btn" data-bs-toggle="modal" data-bs-target="#searchModal" type="button">
							<i class="ti ti-search fs-16"></i>
						</button>
					</div>

					<!-- Fullscreen -->
					<div class="header-item">
						<div class="dropdown me-2">
							<a href="javascript:void(0);" class="btn topbar-link btnFullscreen"><i class="ti ti-maximize"></i></a>
						</div>
					</div>

					<!-- Light/Dark Mode Button -->
					<div class="header-item d-none d-sm-flex me-2">
						<button class="topbar-link btn topbar-link" id="light-dark-mode" type="button">
							<i class="ti ti-moon fs-16"></i>
						</button>
					</div>

					<div class="header-line"></div>

					<!-- Notification Dropdown -->
					<div class="header-item">
						<div class="dropdown me-2">

							<button class="topbar-link btn topbar-link dropdown-toggle drop-arrow-none"
								data-bs-toggle="dropdown" data-bs-offset="0,24" type="button" aria-haspopup="false"
								aria-expanded="false" id="bellIcon">
								<i class="ti ti-bell-check fs-18 animate-ring"></i>
								<span class="badge rounded-pill bg-danger d-none" id="bellBadge">0</span>
							</button>

							<div class="dropdown-menu dropdown-menu-end dropdown-menu-md p-2" id="bellDropdown" style="min-width:300px;max-height:360px;overflow-y:auto;">
								<div class="text-center text-secondary py-3" id="bellEmptyState">No new orders</div>
								<div id="bellOrdersList"></div>
							</div>
						</div>
					</div>

					<!-- User Dropdown -->
					<div class="dropdown profile-dropdown d-flex align-items-center justify-content-center">
						<a href="javascript:void(0);"
							class="topbar-link dropdown-toggle drop-arrow-none position-relative"
							data-bs-toggle="dropdown" data-bs-offset="0,22"
							aria-haspopup="false" aria-expanded="false">

							<img src="{{ asset('admin/assets/img/users/user-40.jpg') }}"
								width="38" class="rounded-1 d-flex" alt="user-image">

							<span class="online text-success">
								<i class="ti ti-circle-filled d-flex bg-white rounded-circle border border-1 border-white"></i>
							</span>
						</a>

						<div class="dropdown-menu dropdown-menu-end dropdown-menu-md p-2">

							<div class="d-flex align-items-center bg-light rounded-3 p-2 mb-2">
								<img src="{{ asset('admin/assets/img/users/user-40.jpg') }}"
									class="rounded-circle" width="42" height="42" alt="Img">

								<div class="ms-2">
									<p class="fw-medium text-dark mb-0">Katherine Brooks</p>
									<span class="d-block fs-13">Installer</span>
								</div>
							</div>

							<a href="#" class="dropdown-item">
								<i class="ti ti-user-circle me-1 align-middle"></i>
								<span class="align-middle">Profile Settings</span>
							</a>

							<div class="form-check form-switch form-check-reverse d-flex align-items-center justify-content-between dropdown-item mb-0">
								<label class="form-check-label" for="notify">
									<i class="ti ti-bell"></i> Notifications
								</label>
								<input class="form-check-input me-0" type="checkbox" role="switch" id="notify">
							</div>

							<a href="javascript:void(0);" class="dropdown-item">
								<i class="ti ti-help-circle me-1 align-middle"></i>
								<span class="align-middle">Help &amp; Support</span>
							</a>

							<a href="{{ route('admin.settings') }}" class="dropdown-item">
								<i class="ti ti-settings me-1 align-middle"></i>
								<span class="align-middle">Settings</span>
							</a>

							<form action="{{ route('logout') }}" method="POST" style="display: inline;">
								@csrf
								<button type="submit" class="dropdown-item text-danger">
									<i class="ti ti-logout me-1 fs-17 align-middle"></i>
									<span class="align-middle">Sign Out</span>
								</button>
							</form>

						</div>
					</div>
				</div>
			</div>
		</header>
		<!-- Topbar End -->

		<!-- Search Modal -->
		<div class="modal fade" id="searchModal">
			<div class="modal-dialog modal-lg">
				<div class="modal-content bg-transparent">
					<div class="card shadow-none mb-0">
						<div class="px-3 py-2 d-flex flex-row align-items-center" id="search-top">
							<i class="ti ti-search fs-22"></i>
							<input type="search" class="form-control border-0" placeholder="Search">
							<button type="button" class="btn p-0" data-bs-dismiss="modal" aria-label="Close"><i class="ti ti-x fs-22"></i></button>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- Sidenav Menu Start -->
		<div class="sidebar" id="sidebar">

			<!-- Start Logo -->
			<div class="sidebar-logo">
				<div>
					<a href="{{ route('admin.dashboard') }}" class="logo logo-normal">
						<img src="{{ asset('images/logo.png') }}" alt="Logo" class="img-fluid" style="max-height:60px;">
					</a>

					<a href="{{ route('admin.dashboard') }}" class="logo-small img-fluid">
						<img src="{{ asset('images/logo.png') }}" alt="Logo">
					</a>

					<a href="{{ route('admin.dashboard') }}" class="dark-logo img-fluid">
						<img src="{{ asset('images/logo.png') }}" alt="Logo">
					</a>
				</div>

				<button class="sidenav-toggle-btn btn border-0 p-0 active" id="toggle_btn">
					<i class="ti ti-arrow-bar-to-left"></i>
				</button>

				<button class="sidebar-close">
					<i class="ti ti-x align-middle"></i>
				</button>
			</div>
			<!-- End Logo -->

			<!-- Sidenav Menu -->
			<div class="sidebar-inner" data-simplebar>
				<div id="sidebar-menu" class="sidebar-menu">
					<ul>

						{{-- ══════════ DASHBOARD ══════════ --}}
						<li>
							<ul>
								<li>
									<a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
										<i class="fa-solid fa-gauge-high"></i><span>Dashboard</span>
									</a>
								</li>
							</ul>
						</li>

						{{-- ══════════ SALES ══════════ --}}
						<li class="menu-title"><span>Sales</span></li>
						<li>
							<ul>

								{{-- ORDERS --}}
								<li class="submenu">
									<a href="javascript:void(0);" class="{{ request()->routeIs('orders.*') ? 'active subdrop' : '' }}">
										<i class="fa-solid fa-cart-shopping"></i><span>Orders</span>
										<span class="badge bg-danger rounded-pill ms-1 d-none" id="ordersBadge">0</span>
										<span class="menu-arrow"></span>
									</a>
									<ul style="{{ request()->routeIs('orders.*') ? 'display:block;' : '' }}">
										<li><a href="{{ route('orders.index') }}" class="{{ request()->routeIs('orders.index') && !request()->filled('status') && !request()->filled('date') ? 'active' : '' }}">All Orders</a></li>
										<li><a href="{{ route('orders.index', ['date' => 'today']) }}" class="{{ request('date') === 'today' ? 'active' : '' }}">Today's Orders</a></li>
										<li><a href="{{ route('orders.index', ['status' => 'pending']) }}" class="{{ request('status') === 'pending' ? 'active' : '' }}">Pending Orders</a></li>
										<li><a href="{{ route('orders.index', ['status' => 'confirmed']) }}" class="{{ request('status') === 'confirmed' ? 'active' : '' }}">Confirmed Orders</a></li>
										<li><a href="{{ route('orders.index', ['status' => 'processing']) }}" class="{{ request('status') === 'processing' ? 'active' : '' }}">Processing Orders</a></li>
										<li><a href="{{ route('orders.index', ['status' => 'shipped']) }}" class="{{ request('status') === 'shipped' ? 'active' : '' }}">Shipped Orders</a></li>
										<li><a href="{{ route('orders.index', ['status' => 'delivered']) }}" class="{{ request('status') === 'delivered' ? 'active' : '' }}">Delivered Orders</a></li>
										<li><a href="{{ route('orders.index', ['status' => 'cancelled']) }}" class="{{ request('status') === 'cancelled' ? 'active' : '' }}">Cancelled Orders</a></li>
									</ul>
								</li>
								
								
								<li class="submenu">
	<a href="javascript:void(0);" class="{{ request()->routeIs('admin.returns.*') ? 'active subdrop' : '' }}">
		<i class="fa-solid fa-rotate-left"></i><span>Returns</span>
		<span class="menu-arrow"></span>
	</a>
	<ul style="{{ request()->routeIs('admin.returns.*') ? 'display:block;' : '' }}">
		<li><a href="{{ route('admin.returns.index') }}" class="{{ request()->routeIs('admin.returns.index') && !request()->filled('status') ? 'active' : '' }}">All Returns</a></li>
		<li><a href="{{ route('admin.returns.index', ['status' => 'pending']) }}" class="{{ request('status') === 'pending' ? 'active' : '' }}">Pending Returns</a></li>
		<li><a href="{{ route('admin.returns.index', ['status' => 'approved']) }}" class="{{ request('status') === 'approved' ? 'active' : '' }}">Approved Returns</a></li>
		<li><a href="{{ route('admin.returns.index', ['status' => 'pickup_scheduled']) }}" class="{{ request('status') === 'pickup_scheduled' ? 'active' : '' }}">Pickup Scheduled</a></li>
		<li><a href="{{ route('admin.returns.index', ['status' => 'picked_up']) }}" class="{{ request('status') === 'picked_up' ? 'active' : '' }}">Picked Up</a></li>
		<li><a href="{{ route('admin.returns.index', ['status' => 'received']) }}" class="{{ request('status') === 'received' ? 'active' : '' }}">Received</a></li>
		<li><a href="{{ route('admin.returns.index', ['status' => 'completed']) }}" class="{{ request('status') === 'completed' ? 'active' : '' }}">Completed Returns</a></li>
		<li><a href="{{ route('admin.returns.index', ['status' => 'rejected']) }}" class="{{ request('status') === 'rejected' ? 'active' : '' }}">Rejected Returns</a></li>
	</ul>
</li>
								

								{{-- PRODUCTS --}}
<li class="submenu">
    <a href="javascript:void(0);" class="{{ request()->routeIs('products.*') ? 'active subdrop' : '' }}">
        <i class="fa-solid fa-box"></i><span>Products</span>
        <span class="menu-arrow"></span>
    </a>
    <ul style="{{ request()->routeIs('products.*') ? 'display:block;' : '' }}">
        <li><a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.index') ? 'active' : '' }}">All Products</a></li>

        {{-- NAYA: Men / Women / Kids / Gift chooser --}}
        <li><a href="{{ route('products.chooseType') }}" class="{{ request()->routeIs('products.chooseType', 'products.typedCreate') ? 'active' : '' }}">Add by Type (Men/Women/Kids/Gift)</a></li>

        <li><a href="{{ route('products.create') }}" class="{{ request()->routeIs('products.create') ? 'active' : '' }}">Add Product (Full)</a></li>
        <li><a href="{{ route('products.quickCreate') }}" class="{{ request()->routeIs('products.quickCreate') ? 'active' : '' }}">Quick Add Product</a></li>
        <li><a href="{{ route('products.import.form') }}" class="{{ request()->routeIs('products.import.form') ? 'active' : '' }}">Import Excel</a></li>
    </ul>
</li>
								<li>
									<a href="{{ route('category.index') }}" class="{{ request()->routeIs('category.*') ? 'active' : '' }}">
										<i class="fa-solid fa-layer-group"></i><span>Category</span>
									</a>
								</li>
								<li>
	<a href="{{ route('festival.index') }}" class="{{ request()->routeIs('festival.*') ? 'active' : '' }}">
		<i class="fa-solid fa-gift"></i><span>Festival Offers</span>
	</a>
</li>
								<li>
									<a href="{{ route('admin.collections.index') }}" class="{{ request()->routeIs('admin.collections.*') ? 'active' : '' }}">
										<i class="fa-solid fa-gem"></i><span>Collection</span>
									</a>
								</li>
								<li>
									<a href="{{ route('admin.coupons.index') }}" class="{{ request()->routeIs('admin.coupons.*') ? 'active' : '' }}">
										<i class="fa-solid fa-ticket"></i><span>Coupons</span>
									</a>
								</li>
							</ul>
						</li>

						{{-- ══════════ WEBSITE ══════════ --}}
						<li class="menu-title"><span>Website</span></li>
						<li>
							<ul>
								<li>
									<a href="{{ route('banner.index') }}" class="{{ request()->routeIs('banner.*') ? 'active' : '' }}">
										<i class="fa-solid fa-image"></i><span>Banners</span>
									</a>
								</li>
								<li>
									<a href="{{ route('slider.index') }}" class="{{ request()->routeIs('slider.*') ? 'active' : '' }}">
										<i class="fa-solid fa-images"></i><span>Slider</span>
									</a>
								</li>
								<li>
									<a href="{{ route('reels.index') }}" class="{{ request()->routeIs('reels.*') ? 'active' : '' }}">
										<i class="fa-solid fa-circle-play"></i><span>Reels</span>
									</a>
								</li>
								<li>
									<a href="{{ route('admin.blogs.index') }}" class="{{ request()->routeIs('admin.blogs.*') && !request()->routeIs('admin.blogs.comments*') ? 'active' : '' }}">
										<i class="fa-solid fa-newspaper"></i><span>Blogs</span>
									</a>
								</li>
								<li>
									<a href="{{ route('admin.blogs.comments') }}" class="{{ request()->routeIs('admin.blogs.comments*') ? 'active' : '' }}">
										<i class="fa-solid fa-comments"></i><span>Blog Comments</span>
									</a>
								</li>
							</ul>
						</li>

						{{-- ══════════ OTHERS ══════════ --}}
						<li class="menu-title"><span>Others</span></li>
						<li>
							<ul>
								<li>
									<a href="{{ route('enquiry') }}" class="{{ request()->routeIs('enquiry') ? 'active' : '' }}">
										<i class="fa-solid fa-envelope"></i><span>Enquiry</span>
									</a>
								</li>
								<li>
									<a href="{{ route('admin.reports') }}" class="{{ request()->routeIs('admin.reports') ? 'active' : '' }}">
										<i class="fa-solid fa-envelope"></i><span>Reports</span>
									</a>
								</li>
								@php
    $invAlertCount = \App\Models\Product::whereRaw('COALESCE(stock_qty,0) <= COALESCE(NULLIF(min_stock,0), 5)')->count();
@endphp
<li>
    <a href="{{ route('inventory.index') }}" class="{{ request()->routeIs('inventory.*') ? 'active' : '' }}">
        <i class="fa-solid fa-boxes-stacked"></i><span>Inventory</span>
        @if($invAlertCount > 0)
            <span class="badge bg-danger ms-auto">{{ $invAlertCount }}</span>
        @endif
    </a>
</li>
								<li>
									<a href="{{ route('admin.analytics') }}" class="{{ request()->routeIs('admin.analytics') ? 'active' : '' }}">
										<i class="fa-solid fa-chart-line"></i><span>Analytics</span>
									</a>
								</li>
								<li>
									<a href="{{ route('admin.settings') }}" class="{{ request()->routeIs('admin.settings') ? 'active' : '' }}">
										<i class="fa-solid fa-gear"></i><span>Settings</span>
									</a>
								</li>
							</ul>
						</li>

					</ul>
				</div>
			</div>
		</div>
		<!-- Sidenav Menu End -->

		<!-- ========================
			Start Page Content
		========================= -->
		<div class="page-wrapper">

			@yield('content')

			<footer class="footer d-block d-md-flex justify-content-between text-md-start text-center">
				<p class="mb-md-0 mb-1">Copyright &copy;
					<script>document.write(new Date().getFullYear())</script>
					<a href="javascript:void(0);" class="link-primary text-decoration-underline">Glowia Jewels</a>
				</p>
				<div class="d-flex align-items-center gap-2 footer-links justify-content-center justify-content-md-end">
					<a href="javascript:void(0);">About</a>
					<a href="javascript:void(0);">Terms</a>
					<a href="javascript:void(0);">Contact Us</a>
				</div>
			</footer>

		</div>
		<!-- ========================
			End Page Content
		========================= -->

	</div>
	<!-- End Wrapper -->

	<!-- jQuery -->
	<script src="{{ asset('admin/assets/js/jquery-3.7.1.min.js') }}"></script>

	<!-- Bootstrap Core JS -->
	<script src="{{ asset('admin/assets/js/bootstrap.bundle.min.js') }}"></script>

	<!-- Simplebar JS -->
	<script src="{{ asset('admin/assets/plugins/simplebar/simplebar.min.js') }}"></script>

	<!-- Datatable JS -->
	<script src="{{ asset('admin/assets/plugins/datatables/js/jquery.dataTables.min.js') }}"></script>
	<script src="{{ asset('admin/assets/plugins/datatables/js/dataTables.bootstrap5.min.js') }}"></script>

	<!-- Daterangepicker JS -->
	<script src="{{ asset('admin/assets/js/moment.min.js') }}"></script>
	<script src="{{ asset('admin/assets/plugins/daterangepicker/daterangepicker.js') }}"></script>

	<!-- Apexchart JS -->
	<script src="{{ asset('admin/assets/plugins/apexchart/apexcharts.min.js') }}"></script>
	<script src="{{ asset('admin/assets/plugins/apexchart/chart-data.js') }}"></script>

	<!-- Custom Json Js -->
	<script src="{{ asset('admin/assets/json/dashboard.js') }}"></script>

	<!-- Main JS -->
	<script src="{{ asset('admin/assets/js/script.js') }}"></script>

	{{-- ═══════════════════════════════════════════════════════
	     REAL-TIME NEW ORDER NOTIFICATIONS (polling every 15s)
	═══════════════════════════════════════════════════════ --}}
	<script>
	(function () {
		const CHECK_URL   = "{{ route('orders.checkNew') }}";
		const POLL_MS     = 15000; // 15 seconds
		const STORAGE_KEY = 'lastSeenOrderId';

		const ordersBadge    = document.getElementById('ordersBadge');
		const bellBadge      = document.getElementById('bellBadge');
		const bellList       = document.getElementById('bellOrdersList');
		const bellEmpty      = document.getElementById('bellEmptyState');
		const toastContainer = document.getElementById('orderToastContainer');

		function getLastSeenId() {
			return parseInt(localStorage.getItem(STORAGE_KEY) || '0', 10);
		}
		function setLastSeenId(id) {
			localStorage.setItem(STORAGE_KEY, String(id));
		}

		function showToast(order) {
			const el = document.createElement('div');
			el.className = 'order-toast';
			el.innerHTML = `
				<div class="icon"><i class="ti ti-shopping-cart-plus"></i></div>
				<div class="msg">
					<strong>New order received!</strong>
					${order.order_number} — ₹${Number(order.total_amount || 0).toLocaleString('en-IN')}
				</div>
				<button class="close-toast" type="button">&times;</button>
			`;
			el.querySelector('.close-toast').addEventListener('click', () => el.remove());
			toastContainer.appendChild(el);

			setTimeout(() => el.remove(), 6000);

			try {
				const audio = new Audio("{{ asset('admin/assets/sounds/notify.mp3') }}");
				audio.volume = 0.5;
				audio.play().catch(() => {});
			} catch (e) {}
		}

		function updateBellDropdown(orders) {
			if (!orders.length) return;
			bellEmpty.classList.add('d-none');
			orders.forEach(order => {
				const item = document.createElement('a');
				item.href = order.show_url;
				item.className = 'dropdown-item d-flex align-items-center justify-content-between order-row-new';
				item.innerHTML = `
					<span>
						<strong class="d-block">${order.order_number}</strong>
						<span class="fs-13 text-secondary">${order.created_at}</span>
					</span>
					<span class="badge bg-success-subtle text-success">₹${Number(order.total_amount || 0).toLocaleString('en-IN')}</span>
				`;
				bellList.prepend(item);
			});
		}

		function blinkOrderRowIfOnPage(orderId) {
			const row = document.getElementById('row-' + orderId) || document.querySelector(`tr[data-order-id="${orderId}"]`);
			if (row) {
				row.classList.add('order-row-new');
				setTimeout(() => row.classList.remove('order-row-new'), 4000);
			}
		}

		async function pollForNewOrders() {
			try {
				const sinceId = getLastSeenId();
				const res = await fetch(`${CHECK_URL}?since_id=${sinceId}`, {
					headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
				});
				if (!res.ok) return;

				const data = await res.json();

				if (data.pending_count > 0) {
					ordersBadge.textContent = data.pending_count;
					ordersBadge.classList.remove('d-none');
					bellBadge.textContent = data.pending_count;
					bellBadge.classList.remove('d-none');
				} else {
					ordersBadge.classList.add('d-none');
					bellBadge.classList.add('d-none');
				}

				// First run: just record latest id, don't spam toasts for old orders
				if (sinceId === 0) {
					setLastSeenId(data.latest_id);
					return;
				}

				if (data.new_orders && data.new_orders.length > 0) {
					data.new_orders.forEach(order => {
						showToast(order);
						blinkOrderRowIfOnPage(order.id);
					});
					updateBellDropdown(data.new_orders);
					setLastSeenId(data.latest_id);
				}
			} catch (err) {
				console.error('Order polling failed:', err);
			}
		}

		pollForNewOrders();
		setInterval(pollForNewOrders, POLL_MS);
	})();
	</script>
</body>

</html>