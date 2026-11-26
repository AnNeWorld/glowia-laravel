<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="csrf-token" content="{{ csrf_token() }}">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link
		href="https://fonts.googleapis.com/css2?family=Rubik:wght@300;400;500;600;700;800&family=Cormorant+Garamond:wght@500;600;700&display=swap"
		rel="stylesheet">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css" />
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
	
	    <meta name="google-site-verification" content="google-site-verification=QiSLfo8hWFFtY3pAv1y9Dt6EyPpSuJiRMA6RdpwxJDs" />

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-CGB0J49C22"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-CGB0J49C22');
</script>

	<title>Glowia Jewels</title>

	<style>
		:root {
			--gold: #c9a84c;
			--gold-light: #e8c97a;
			--gold-dark: #a07830;
			--dark: #1a1a1a;
			--text-muted: #888;
			--bg-soft: #faf8f5;
		}

		@media(min-width:992px) {

			#mainNavbar {
				display: flex !important;
				align-items: center;
				justify-content: space-between;
				flex-wrap: nowrap;
			}

			#mainNavbar .navbar-nav {
				margin: auto;
			}

			/* Right-side icons (search, profile, wishlist, cart) never shrink or wrap */
			#mainNavbar > .d-flex {
				flex-shrink: 0;
			}

			/* ══════════════════════════════════════════
               HOVER-OPEN DROPDOWNS (Shop + Latest Offers)
               — opens instantly when the cursor reaches
               the menu, no click needed
               ══════════════════════════════════════════ */
			.luxury-navbar .nav-item.dropdown{
				position: relative;
			}
			.luxury-navbar .nav-item.dropdown > .dropdown-menu{
				display: block;
				opacity: 0;
				visibility: hidden;
				transform: translateY(8px);
				transition: opacity .18s ease, transform .18s ease, visibility .18s;
				pointer-events: none;
				margin-top: 0;
			}
			.luxury-navbar .nav-item.dropdown:hover > .dropdown-menu{
				opacity: 1;
				visibility: visible;
				transform: translateY(0);
				pointer-events: auto;
			}
		}

		body {
			font-family: 'Rubik', sans-serif;
		}

		/* HIDDEN BY DEFAULT */
		.sticky-icons {
			opacity: 0;
			visibility: hidden;
			transition: 0.3s;
		}

		/* SHOW ON SCROLL */
		.luxury-navbar.scrolled .sticky-icons {
			opacity: 1;
			visibility: visible;
		}

		.live-search-box {
			position: absolute;
			top: 110%;
			left: 0;
			width: 100%;
			background: #fff;
			border-radius: 16px;
			box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
			z-index: 9999;
			max-height: 400px;
			overflow-y: auto;
			display: none;
			border: 1px solid #eee;
		}

		.mobile-live-box {
			position: relative;
			top: 10px;
		}

		.search-item {
			display: flex;
			gap: 12px;
			padding: 12px;
			text-decoration: none;
			color: #111;
			border-bottom: 1px solid #f3f3f3;
			transition: .2s;
		}

		.search-item:hover {
			background: #faf7f0;
		}

		.search-item img {
			width: 55px;
			height: 55px;
			border-radius: 10px;
			object-fit: cover;
			background: #f3f0e8;
		}

		.search-item-name {
			font-size: 14px;
			font-weight: 600;
		}

		.search-item-price {
			font-size: 13px;
			color: #c9a84c;
			margin-top: 4px;
			font-weight: 600;
		}

		.wishlist-icon {
			position: absolute;
			top: 10px;
			right: 10px;
			z-index: 5;
		}

		body>div[style*="position: fixed"] {
			display: none !important;
		}

		.wishlist-btn {
			width: 32px;
			height: 32px;
			border-radius: 50%;
			background: rgba(255, 255, 255, 0.92);
			border: 0.5px solid rgba(0, 0, 0, 0.1);
			display: flex;
			align-items: center;
			justify-content: center;
			cursor: pointer;
			transition: all 0.2s;
			text-decoration: none;
		}

		.wishlist-btn:hover {
			background: #fff;
			transform: scale(1.1);
		}

		.wishlist-btn .ti {
			font-size: 17px;
			color: #e24b4a;
		}

		* {
			box-sizing: border-box;
			margin: 0;
			padding: 0;
		}

		body {
			font-family: 'Roboto', sans-serif;
			background: var(--bg-soft);
			color: var(--dark);
		}

		/* ══════════════════════════════════════════
           HEADER — desktop stays as before: slim
           accent rule on top, one clean row with
           logo left / nav centered / icons right.
           ══════════════════════════════════════════ */

		/* ── TOP STRIP ── */
		.top-strip {
			background: var(--dark);
			color: #ccc;
			font-size: 11.5px;
			letter-spacing: .5px;
			padding: 7px 0;
			text-align: center;
			border-bottom: 3px solid var(--gold);
		}

		.top-strip a {
			color: var(--gold-light);
			text-decoration: none;
		}

		/* ── TOP HEADER (logo + icons row) ── */
		.top-header {
			background: #fff;
			padding: 16px 0 14px;
		}

		.brand-logo {
			font-family: 'Cormorant Garamond', serif;
			font-size: clamp(22px, 4vw, 30px);
			font-weight: 700;
			color: var(--dark);
			letter-spacing: 4px;
			text-decoration: none;
			text-transform: uppercase;
			display: inline-flex;
			flex-direction: column;
			line-height: 1;
		}

		.brand-logo span {
			color: var(--gold);
		}

		.brand-logo .brand-sub {
			font-family: 'Rubik', sans-serif;
			font-size: 9px;
			font-weight: 500;
			letter-spacing: 3px;
			color: var(--text-muted);
			text-transform: uppercase;
			margin-top: 4px;
		}

		.brand-logo img.logo {
			height: clamp(55px, 7vw, 80px);
			width: auto;
			max-width: 300px;
			object-fit: contain;
			display: block;
		}

		@media (max-width: 991.98px) {
			.brand-logo img.logo {
				height: clamp(48px, 13vw, 66px);
				max-width: 220px;
			}
		}

		@media (max-width: 380px) {
			.brand-logo img.logo {
				height: 54px;
				max-width: 180px;
			}
		}

		/* Icon rail — search / orders / wishlist / cart */
		.header-icon-rail {
			display: flex;
			align-items: center;
			justify-content: flex-end;
			gap: 20px;
		}

		/* Search box */
		.search-wrap {
			position: relative;
			display: flex;
			align-items: center;
		}

		.search-wrap input {
			border: 1px solid #e8e0d0;
			background: var(--bg-soft);
			border-radius: 30px;
			padding: 7px 18px 7px 38px;
			font-size: 13px;
			outline: none;
			width: 190px;
			transition: width .3s, border-color .3s;
		}

		.search-wrap input:focus {
			width: 230px;
			border-color: var(--gold);
		}

		.search-wrap .si {
			position: absolute;
			left: 12px;
			color: var(--text-muted);
			font-size: 14px;
		}

		/* Nav icons */
		.nav-icon {
			color: var(--dark);
			font-size: 18px;
			text-decoration: none;
			position: relative;
			transition: color .2s;
		}

		.nav-icon:hover {
			color: var(--gold-dark);
		}

		.cart-count {
			position: absolute;
			top: -7px;
			right: -8px;
			background: var(--gold);
			color: #fff;
			font-size: 9px;
			font-weight: 700;
			width: 16px;
			height: 16px;
			border-radius: 50%;
			display: flex;
			align-items: center;
			justify-content: center;
		}

		/* ── NAVBAR (slim link strip under the logo row) ── */
		.luxury-navbar {
			background: #fff !important;
			border-top: 1px solid #f0ece4;
			border-bottom: 1px solid #f0ece4;
			padding: 0;
			position: sticky;
			top: 0;
			z-index: 1000;
		}

		.luxury-navbar.scrolled {
			box-shadow: 0 2px 12px rgba(0, 0, 0, .06);
		}

		.luxury-navbar .navbar-nav .nav-link {
			font-family: 'Rubik', sans-serif;
			font-size: 12.5px;
			font-weight: 500;
			letter-spacing: 1.6px;
			text-transform: uppercase;
			color: var(--dark) !important;
			padding: 15px 4px;
			position: relative;
			transition: color .2s;
		}

		.luxury-navbar .navbar-nav .nav-link::after {
			content: '';
			position: absolute;
			bottom: 9px;
			left: 50%;
			right: 50%;
			height: 1.5px;
			background: var(--gold);
			transition: left .25s, right .25s;
		}

		.luxury-navbar .navbar-nav .nav-link:hover,
		.luxury-navbar .navbar-nav .nav-link.active {
			color: var(--gold-dark) !important;
		}

		.luxury-navbar .navbar-nav .nav-link:hover::after,
		.luxury-navbar .navbar-nav .nav-link.active::after {
			left: 0;
			right: 0;
		}

		/* Latest Offers highlight */
		.luxury-navbar .navbar-nav .nav-link.nav-offer {
			color: #e24b4a !important;
			font-weight: 600;
			white-space: nowrap;
		}

		.luxury-navbar .navbar-nav .nav-link.nav-offer::after {
			background: #e24b4a;
		}

		.luxury-navbar .dropdown-menu {
			border: none;
			border-top: 2px solid var(--gold);
			border-radius: 0 0 6px 6px;
			box-shadow: 0 8px 24px rgba(0, 0, 0, .1);
			min-width: 180px;
			padding: 8px 0;
		}

		.luxury-navbar .dropdown-item {
			font-family: 'Rubik', sans-serif;
			font-size: 12.5px;
			font-weight: 500;
			letter-spacing: 1px;
			text-transform: uppercase;
			color: var(--dark);
			padding: 9px 20px;
			transition: background .2s, color .2s;
		}

		.luxury-navbar .dropdown-item:hover {
			background: var(--bg-soft);
			color: var(--gold-dark);
		}

		/* ── LATEST OFFERS dropdown — shows currently running offers ── */
		.offer-dropdown-menu{
			min-width: 260px;
			border-top: 2px solid #e24b4a !important;
		}
		.offer-dropdown-item{
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
		}
		.offer-item-name{
			font-family: 'Rubik', sans-serif;
			font-size: 12.5px;
			font-weight: 500;
			text-transform: none;
			letter-spacing: 0;
			color: var(--dark);
			white-space: nowrap;
			overflow: hidden;
			text-overflow: ellipsis;
			max-width: 155px;
		}
		.offer-item-badge{
			flex-shrink: 0;
			background: #e24b4a;
			color: #fff;
			font-size: 10px;
			font-weight: 700;
			letter-spacing: .3px;
			padding: 2px 7px;
			border-radius: 20px;
		}
		.offer-dropdown-empty{
			display: block;
			padding: 10px 20px;
			font-size: 12px;
			color: var(--text-muted);
			text-transform: none;
			letter-spacing: 0;
		}
		.offer-dropdown-viewall{
			text-align: center;
			font-weight: 700 !important;
			color: var(--gold-dark) !important;
		}

		/* Mobile toggler */
		.navbar-toggler {
			border: 1px solid #e8e0d0 !important;
			border-radius: 4px;
			padding: 6px 10px;
		}

		.navbar-toggler:focus {
			box-shadow: none !important;
		}

		.navbar-toggler-icon {
			background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='%23c9a84c' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e") !important;
		}

		/* ── SLIDER ── */
		.mySwiper img {
			width: 100%;
			height: 480px;
			object-fit: cover;
			display: block;
			background: #e8e0d0;
		}

		@media(max-width:768px) {
			.mySwiper img {
				height: 220px;
			}
		}

		.swiper-pagination-bullet {
			background: var(--gold) !important;
			opacity: .4;
		}

		.swiper-pagination-bullet-active {
			opacity: 1 !important;
		}

		/* ── SECTION HEADING ── */
		.section-heading {
			text-align: center;
			margin: 40px 0 24px;
		}

		.section-heading h2 {
			font-family: 'Cormorant Garamond', serif;
			font-size: clamp(24px, 4vw, 36px);
			font-weight: 700;
			letter-spacing: 4px;
			text-transform: uppercase;
			color: var(--dark);
			display: inline-flex;
			align-items: center;
			gap: 14px;
		}

		.section-heading h2::before,
		.section-heading h2::after {
			content: '';
			display: inline-block;
			width: 40px;
			height: 1px;
			background: var(--gold);
		}

		/* ── CATEGORY SLIDER ── */
		.categorySwiper {
			padding: 10px 4px 20px;
		}

		.category-box {
			background: #fff;
			border-radius: 10px;
			overflow: hidden;
			border: 1px solid #f0ece4;
			transition: transform .25s, box-shadow .25s;
			cursor: pointer;
		}

		.category-box:hover {
			transform: translateY(-4px);
			box-shadow: 0 8px 24px rgba(201, 168, 76, .15);
		}

		.category-box img {
			width: 100%;
			aspect-ratio: 1/1;
			object-fit: cover;
			background: #e8e0d0;
		}

		.category-box h5 {
			font-family: 'Cormorant Garamond', serif;
			font-size: 14px;
			font-weight: 600;
			letter-spacing: 1.5px;
			text-transform: uppercase;
			color: var(--dark);
			padding: 10px 6px;
			margin: 0;
		}

		/* ── PRODUCT CARDS ── */
		.product-card {
			position: relative;
			background: #fff;
			border-radius: 10px;
			overflow: hidden;
			border: 1px solid #f0ece4;
			transition: transform .25s, box-shadow .25s;
		}

		.product-card:hover {
			transform: translateY(-5px);
			box-shadow: 0 10px 28px rgba(0, 0, 0, .1);
		}

		.product-card img {
			width: 100%;
			aspect-ratio: 1/1;
			object-fit: cover;
			background: #e8e0d0;
		}

		.product-card .card-body {
			padding: 12px;
		}

		.product-card .card-title {
			font-family: 'Cormorant Garamond', serif;
			font-size: 15px;
			font-weight: 600;
			letter-spacing: 1px;
			text-transform: uppercase;
			color: var(--dark);
			margin: 0;
		}

		.product-card .price {
			font-size: 14px;
			font-weight: 600;
			color: var(--gold-dark);
		}

		.btn-cart {
			background: var(--dark);
			color: #fff;
			border: none;
			border-radius: 4px;
			font-size: 11px;
			letter-spacing: 1px;
			text-transform: uppercase;
			padding: 7px 10px;
			flex: 1;
			transition: background .2s;
			text-decoration: none;
			text-align: center;
		}

		.btn-cart:hover {
			background: var(--gold-dark);
			color: #fff;
		}

		.btn-view {
			border: 1px solid #ddd;
			background: transparent;
			color: var(--dark);
			border-radius: 4px;
			font-size: 11px;
			letter-spacing: 1px;
			text-transform: uppercase;
			padding: 7px 10px;
			flex: 1;
			text-decoration: none;
			text-align: center;
			transition: border-color .2s, color .2s;
		}

		.btn-view:hover {
			border-color: var(--gold);
			color: var(--gold-dark);
		}

		.card-btn-group {
			display: flex;
			gap: 6px;
			margin-top: 10px;
		}

		/* ══════════════════════════════════════════
           FOOTER — brand column with tagline + socials,
           three link columns (Shop / Customer Care / About),
           a promo panel, and a slim bottom bar.
           ══════════════════════════════════════════ */
		.footer-section {
			background: #fff;
			color: var(--dark);
			border-top: 1px solid #f0ece4;
		}

		.footer-brand {
			font-family: 'Cormorant Garamond', serif;
			font-size: 22px;
			font-weight: 700;
			letter-spacing: 3px;
			text-transform: uppercase;
			color: var(--dark);
			margin-bottom: 10px;
			display: inline-block;
		}

		.footer-brand span {
			color: var(--gold-dark);
		}

		.footer-tagline {
			font-size: 13px;
			color: var(--text-muted);
			line-height: 1.7;
			max-width: 240px;
			margin-bottom: 18px;
		}

		.footer-title {
			font-family: 'Rubik', sans-serif;
			font-size: 12.5px;
			font-weight: 700;
			letter-spacing: 1.5px;
			text-transform: uppercase;
			color: var(--dark);
			margin-bottom: 16px;
		}

		.footer-links {
			list-style: none;
			padding: 0;
		}

		.footer-links li {
			margin-bottom: 10px;
		}

		.footer-links a {
			color: var(--text-muted);
			text-decoration: none;
			font-size: 13px;
			transition: color .2s;
		}

		.footer-links a:hover {
			color: var(--gold-dark);
		}

		.footer-social {
			display: flex;
			gap: 10px;
		}

		.footer-social a {
			width: 32px;
			height: 32px;
			border-radius: 50%;
			border: 1px solid #e8e0d0;
			display: flex;
			align-items: center;
			justify-content: center;
			color: var(--dark);
			text-decoration: none;
			font-size: 14px;
			transition: .2s;
		}

		.footer-social a:hover {
			background: var(--dark);
			color: #fff;
			border-color: var(--dark);
		}

		.footer-promo {
			position: relative;
			border-radius: 14px;
			overflow: hidden;
			min-height: 260px;
			background: linear-gradient(135deg, var(--gold-light), var(--gold-dark));
			display: flex;
			align-items: flex-end;
			padding: 26px;
		}

		.footer-promo::before {
			content: '';
			position: absolute;
			inset: 0;
			background: radial-gradient(circle at 30% 20%, rgba(255, 255, 255, .35), transparent 55%);
		}

		.footer-promo-text {
			position: relative;
			z-index: 1;
		}

		.footer-promo-text h3 {
			font-family: 'Cormorant Garamond', serif;
			font-size: 24px;
			font-weight: 700;
			letter-spacing: 1px;
			color: #fff;
			line-height: 1.25;
			margin-bottom: 10px;
			text-transform: uppercase;
		}

		.footer-promo-text a {
			font-size: 12px;
			font-weight: 700;
			letter-spacing: 1.5px;
			text-transform: uppercase;
			color: #fff;
			text-decoration: none;
			border-bottom: 1.5px solid rgba(255, 255, 255, .8);
			padding-bottom: 3px;
		}

		.footer-bottom {
			border-top: 1px solid #f0ece4;
			font-size: 12px;
			letter-spacing: .3px;
			color: var(--text-muted);
		}

		.footer-bottom a {
			color: var(--text-muted);
			text-decoration: none;
		}

		.footer-bottom a:hover {
			color: var(--gold-dark);
		}

		/* ══════════════════════════════════════════
           MOBILE HEADER — matches reference:
           row 1 = hamburger | centered logo | search + cart
           row 2 = always-visible search bar
        ══════════════════════════════════════════ */
		.mobile-sticky-header {
			position: sticky;
			top: 0;
			z-index: 1030;
			background: #fff;
			box-shadow: 0 2px 12px rgba(0, 0, 0, .05);
		}

		.mobile-top-row {
			background: #fff;
			padding: 12px 14px 10px;
			position: relative;
		}

		.mobile-menu-btn {
			background: none;
			border: none;
			color: var(--dark);
			font-size: 22px;
			width: 36px;
			height: 36px;
			display: flex;
			align-items: center;
			justify-content: center;
			padding: 0;
		}

		.mobile-top-row .brand-logo {
			position: absolute;
			left: 50%;
			top: 50%;
			transform: translate(-50%, -50%);
		}

		.mobile-icon-btn {
			background: none;
			border: none;
			color: var(--dark);
			font-size: 20px;
			position: relative;
			padding: 0;
			display: flex;
			align-items: center;
			justify-content: center;
			text-decoration: none;
		}

		.mobile-search-bar {
			background: #fff;
			padding: 4px 14px 14px;
		}

		.mobile-search-bar .search-wrap {
			width: 100%;
		}

		.mobile-search-bar .search-wrap input {
			width: 100%;
			border-radius: 12px;
			padding: 10px 16px 10px 38px;
			font-size: 14px;
		}

		.mobile-search-bar .search-wrap input:focus {
			width: 100%;
		}

		/* ══════════════════════════════════════════
           MOBILE APP-STYLE BOTTOM NAV
        ══════════════════════════════════════════ */
		@media(max-width: 991.98px) {
			body {
				padding-bottom: 66px;
			}
		}

		.mobile-bottom-nav {
			position: fixed;
			left: 0;
			right: 0;
			bottom: 0;
			z-index: 1050;
			background: #fff;
			border-top: 2px solid var(--gold);
			box-shadow: 0 -4px 18px rgba(0, 0, 0, .08);
			display: flex;
			align-items: center;
			justify-content: space-around;
			padding: 6px 4px calc(6px + env(safe-area-inset-bottom));
		}

		.mobile-bottom-nav .mbn-item {
			display: flex;
			flex-direction: column;
			align-items: center;
			justify-content: center;
			gap: 2px;
			color: var(--text-muted);
			text-decoration: none;
			font-size: 10px;
			letter-spacing: .3px;
			flex: 1;
			position: relative;
			background: none;
			border: none;
			padding: 4px 2px;
			transition: color .2s;
		}

		.mobile-bottom-nav .mbn-item i {
			font-size: 20px;
			line-height: 1;
		}

		.mobile-bottom-nav .mbn-item:hover,
		.mobile-bottom-nav .mbn-item.active {
			color: var(--gold-dark);
		}

		.mobile-bottom-nav .mbn-badge {
			position: absolute;
			top: -2px;
			right: 14px;
			background: var(--gold);
			color: #fff;
			font-size: 9px;
			font-weight: 700;
			width: 15px;
			height: 15px;
			border-radius: 50%;
			display: flex;
			align-items: center;
			justify-content: center;
		}

		.mobile-bottom-nav .mbn-badge.mbn-badge-red {
			background: #e24b4a;
		}

		.mobile-categories-offcanvas .offcanvas-header {
			border-bottom: 1px solid #f0ece4;
		}

		.mobile-categories-offcanvas .offcanvas-title {
			font-family: 'Cormorant Garamond', serif;
			font-weight: 700;
			letter-spacing: 2px;
			text-transform: uppercase;
		}

		.mobile-categories-offcanvas .list-group-item {
			border: none;
			border-bottom: 1px solid #f5f1e8;
			font-family: 'Cormorant Garamond', serif;
			font-size: 15px;
			font-weight: 600;
			letter-spacing: 1px;
			text-transform: uppercase;
			color: var(--dark);
			padding: 14px 6px;
		}

		.mobile-categories-offcanvas .list-group-item:active,
		.mobile-categories-offcanvas .list-group-item:hover {
			color: var(--gold-dark);
		}
	</style>
</head>

<body>

	<!-- ── TOP STRIP ── -->
	<div class="top-strip d-none d-lg-block">
		Free shipping on orders above ₹2000 &nbsp;|&nbsp; <a href="tel:+919120670022">Call: +91 9120670022</a>
	</div>

	<div class="container-fluid p-0">

		@php
		$categories = \App\Models\Category::latest()->take(8)->get();

		// ── Products that currently have an active discount
		//    are shown in the "Latest Offers" dropdown ──
		$offerProducts = \App\Models\Product::whereNotNull('discount_price')
			->where('discount_price', '>', 0)
			->latest()
			->take(6)
			->get();
		@endphp

		{{-- ═══════════════════════════════════════
		MOBILE HEADER — hamburger | centered logo | search + cart
		(matches reference screenshot)
		═══════════════════════════════════════ --}}
		<div class="mobile-sticky-header d-lg-none">

			<div class="mobile-top-row d-flex align-items-center justify-content-between">

				<button type="button" class="mobile-menu-btn" data-bs-toggle="offcanvas"
					data-bs-target="#mobileCategoriesOffcanvas" aria-label="Menu">
					<i class="bi bi-list"></i>
				</button>

				<a href="{{ route('home') }}" class="brand-logo">
					<img src="{{ asset('images/logo.png') }}" alt="Glowia Jewels Logo" class="img-fluid logo" >
				</a>

				<div class="d-flex align-items-center gap-3">

					<button type="button" id="mobileSearchToggle" class="mobile-icon-btn" aria-label="Search">
						<i class="bi bi-search"></i>
					</button>

					<a href="{{ route('cart.index') }}" class="mobile-icon-btn">
						<i class="bi bi-bag"></i>
						<span class="cart-count">
							<span id="mobileCartCount">
								{{ \App\Models\CartItem::whereHas(
								'cart',
								function($q){

								$q->where(
								'session_id',
								session()->getId()
								);

								}
								)->sum('qty') }}
							</span>
						</span>
					</a>

				</div>

			</div>

			<!-- Mobile Search Bar — always visible under the header row -->
			<div class="mobile-search-bar" id="mobileSearchBar">

				<div class="search-wrap">
					<i class="bi bi-search si"></i>
					<input type="text" id="mobileLiveSearch" placeholder="Search for necklaces, rings, earrings..."
						autocomplete="off">
				</div>

				<div id="mobileSearchResults" class="live-search-box mobile-live-box">
				</div>

			</div>

		</div>

		<!-- ══════════════════════════════════════════
         MAIN NAVBAR (desktop) — logo left, nav links
         centered, icons right
         ══════════════════════════════════════════ -->
		<nav class="luxury-navbar navbar navbar-expand-lg d-none d-lg-flex">
			<div class="container">

				<!-- Logo -->
				<a class="navbar-brand d-flex brand-logo" href="{{ route('home') }}" style="max-height:70px !important;">
					<img src="{{ asset('images/logo.png') }}" alt="Glowia Jewels Logo" class="img-fluid logo" >
				</a>

				<!-- Menu + icons -->
				<div class="collapse navbar-collapse" id="mainNavbar">

					<ul class="navbar-nav gap-lg-4">

						<li class="nav-item">
							<a class="nav-link" href="{{ route('home') }}">
								Home
							</a>
						</li>

						<!-- Shop dropdown (all categories live here only) — opens instantly on hover -->
						<li class="nav-item dropdown">

							<a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
								Shop
							</a>

							<ul class="dropdown-menu border-0 shadow">

								@foreach($categories as $category)

								<li>
									<a class="dropdown-item" href="{{ url('/category/'.$category->id) }}">
										{{ $category->name }}
									</a>
								</li>

								@endforeach

							</ul>

						</li>

						<!-- Men / Women / Kids -->
						@foreach(['Men', 'Women', 'Kids'] as $groupName)
						@php
						$groupCat = \App\Models\Category::whereRaw('LOWER(name) = ?', [strtolower($groupName)])->first();
						@endphp
						<li class="nav-item">
							<a class="nav-link" href="{{ $groupCat ? url('/category/'.$groupCat->id) : '#' }}">
								{{ $groupName }}
							</a>
						</li>
						@endforeach

						<li class="nav-item">
							<a class="nav-link" href="{{ route('contact') }}">
								Contact
							</a>
						</li>

						<!-- Latest Offers — a dropdown that opens instantly on hover
						     and lists every product that currently has a discount -->
						<li class="nav-item dropdown">
							<a class="nav-link dropdown-toggle nav-offer" href="{{ url('/offers') }}" role="button" data-bs-toggle="dropdown">
								<i class="bi bi-stars"></i> Latest Offers
							</a>

							<ul class="dropdown-menu border-0 shadow offer-dropdown-menu">

								@forelse($offerProducts as $offerProduct)
									@php
										$offPercent = ($offerProduct->selling_price > 0)
											? round((($offerProduct->selling_price - $offerProduct->discount_price) / $offerProduct->selling_price) * 100)
											: 0;
									@endphp
									<li>
										<a class="dropdown-item offer-dropdown-item" href="{{ route('product-view', $offerProduct->id) }}">
											<span class="offer-item-name">{{ $offerProduct->name }}</span>
											@if($offPercent > 0)
												<span class="offer-item-badge">{{ $offPercent }}% OFF</span>
											@endif
										</a>
									</li>
								@empty
									<li><span class="dropdown-item-text offer-dropdown-empty">No offers are live right now</span></li>
								@endforelse

								@if($offerProducts->count())
									<li><hr class="dropdown-divider"></li>
									<li>
										<a class="dropdown-item offer-dropdown-viewall" href="{{ url('/offers') }}">
											View All Offers &rarr;
										</a>
									</li>
								@endif

							</ul>
						</li>

					</ul>

					<!-- RIGHT SIDE: search + icons -->
					<div class="d-flex align-items-center gap-3 flex-shrink-0">

						<!-- SEARCH -->
						<div class="search-wrap">

							<i class="bi bi-search si"></i>

							<input type="text" id="liveSearch" placeholder="Search products..." autocomplete="off">

							<div id="searchResults" class="live-search-box">
							</div>

						</div>

						<!-- PROFILE: opens the profile page if logged in, otherwise the login modal -->
						@if(session('customer_id'))
						<a href="{{ route('customer.profile') }}" class="nav-icon position-relative" aria-label="My account">
							<i class="bi bi-person"></i>
						</a>
						@else
						<a href="#" class="nav-icon position-relative" data-bs-toggle="modal" data-bs-target="#customerLoginModal" aria-label="Login">
							<i class="bi bi-person"></i>
						</a>
						@endif

						<!-- WISHLIST -->
						<a href="{{ route('wishlist.index') }}" class="nav-icon position-relative">

							<i class="bi bi-heart"></i>

							@if(session('customer_id'))

							<span class="cart-count" id="wishlistCount" style="background:#e24b4a;">

								{{ \App\Models\Wishlist::where(
								'customer_id',
								session('customer_id')
								)->count() }}

							</span>

							@endif

						</a>

						<!-- CART -->
						<a href="{{ route('cart.index') }}" class="nav-icon position-relative">

							<i class="bi bi-bag"></i>

							<span class="cart-count">

								<span id="cartCount">

									{{ \App\Models\CartItem::whereHas(
									'cart',
									function($q){

									$q->where(
									'session_id',
									session()->getId()
									);

									}
									)->sum('qty') }}

								</span>

							</span>

						</a>

					</div>

				</div>
			</div>
		</nav>

		<!-- ── PAGE CONTENT ── -->
		@yield('content')

	</div>

	<div class="mobile-bottom-nav d-lg-none">

		<a href="{{ route('home') }}" class="mbn-item {{ request()->routeIs('home') ? 'active' : '' }}">
			<i class="bi bi-house"></i>
			Home
		</a>

		<button type="button" class="mbn-item" data-bs-toggle="offcanvas" data-bs-target="#mobileCategoriesOffcanvas">
			<i class="bi bi-grid"></i>
			Shop
		</button>

		<a href="{{ route('wishlist.index') }}" class="mbn-item position-relative">
			<i class="bi bi-heart"></i>
			Wishlist
			@if(session('customer_id'))
			<span class="mbn-badge mbn-badge-red" id="mobileWishlistCount">
				{{ \App\Models\Wishlist::where(
				'customer_id',
				session('customer_id')
				)->count() }}
			</span>
			@endif
		</a>

		{{-- Account: profile page if logged in, otherwise the login modal --}}
		@if(session('customer_id'))
		<a href="{{ route('customer.profile') }}" class="mbn-item {{ request()->routeIs('customer.profile') ? 'active' : '' }}">
			<i class="bi bi-person"></i>
			Account
		</a>
		@else
		<a href="#" class="mbn-item" data-bs-toggle="modal" data-bs-target="#customerLoginModal">
			<i class="bi bi-person"></i>
			Account
		</a>
		@endif

		<button type="button" class="mbn-item" data-bs-toggle="offcanvas" data-bs-target="#mobileMoreOffcanvas">
			<i class="bi bi-three-dots"></i>
			More
		</button>

	</div>

	{{-- Categories offcanvas panel --}}
	<div class="offcanvas offcanvas-start mobile-categories-offcanvas" tabindex="-1" id="mobileCategoriesOffcanvas">
		<div class="offcanvas-header">
			<h5 class="offcanvas-title">Shop by Category</h5>
			<button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
		</div>
		<div class="offcanvas-body p-0">
			<div class="list-group list-group-flush">
				@foreach($categories as $category)
				<a href="{{ url('/category/'.$category->id) }}" class="list-group-item list-group-item-action">
					{{ $category->name }}
				</a>
				@endforeach
			</div>
		</div>
	</div>

	{{-- More offcanvas panel (contact, policies etc) --}}
	<div class="offcanvas offcanvas-end mobile-categories-offcanvas" tabindex="-1" id="mobileMoreOffcanvas">
		<div class="offcanvas-header">
			<h5 class="offcanvas-title">More</h5>
			<button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
		</div>
		<div class="offcanvas-body p-0">
			<div class="list-group list-group-flush">
				<a href="{{ route('contact') }}" class="list-group-item list-group-item-action">Contact Us</a>
				<a href="{{ route('shipping.and.delivery') }}" class="list-group-item list-group-item-action">Shipping &amp; Delivery</a>
				<a href="{{ route('returns.and.exchanges') }}" class="list-group-item list-group-item-action">Returns &amp; Exchanges</a>
				<a href="{{ route('faqs') }}" class="list-group-item list-group-item-action">FAQs</a>
				<a href="{{ route('blogs') }}" class="list-group-item list-group-item-action">Blog</a>
			</div>
		</div>
	</div>

	<!-- ══════════════════════════════════════════
     FOOTER — brand column, three link columns
     and a promo panel
     ══════════════════════════════════════════ -->
	<footer class="footer-section mt-2">
		<div class="container py-5">
			<div class="row g-4">

				<div class="col-12 col-md-3">
					<a href="{{ route('home') }}"  class="footer-brand text-decoration-none">Glowia <span>Jewels</span></a>
					<p class="footer-tagline">Elegant. Timeless. Effortless. Jewellery crafted to elevate every moment.
					</p>
					<div class="footer-social">
						<a href="https://www.facebook.com/share/14m5kZJqA8G/?mibextid=wwXIfr" target="_blank" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
						<a href="https://www.instagram.com/glowia_jewels?igsh=a2JldGlocnh2aGc3&utm_source=qr" target="_blank" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
						<a href="#" aria-label="Pinterest"><i class="bi bi-pinterest"></i></a>
						<a href="#" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
					</div>
				</div>

				<div class="col-6 col-md-2">
					<h4 class="footer-title">Shop</h4>
					<ul class="footer-links">
						@foreach($categories->take(5) as $category)
						<li><a href="{{ url('/category/'.$category->id) }}">{{ $category->name }}</a></li>
						@endforeach
						<li><a href="{{ route('home') }}">All Collections</a></li>
					</ul>
				</div>

				<div class="col-6 col-md-2">
					<h4 class="footer-title">Customer Care</h4>
					<ul class="footer-links">
						<li><a href="{{ route('shipping.and.delivery') }}">Shipping &amp; Delivery</a></li>
						<li><a href="{{ route('returns.and.exchanges')}}">Returns &amp; Exchanges</a></li>
						<!--<li><a href="#">Size Guide</a></li>-->
						<li><a href="{{ route('faqs')}}">FAQs</a></li>
						<!--<li><a href="{{ route('my.orders') }}">Track Order</a></li>-->
					</ul>
				</div>

				<div class="col-6 col-md-2">
					<h4 class="footer-title">About Us</h4>
					<ul class="footer-links">
						<li><a href="{{ url('our-professionals')}}">Our Story</a></li>
						<!--<li><a href="#">Sustainability</a></li>-->
						<!--<li><a href="#">Careers</a></li>-->
						<li><a href="{{ route('blogs') }}">Blog</a></li>
						<li><a href="{{ route('contact') }}">Contact Us</a></li>
					</ul>
				</div>

				<div class="col-12 col-md-3">
					<div class="footer-promo">
						<div class="footer-promo-text">
							<h3>Wear Your Own Kind of Beautiful</h3>
							<a href="{{ route('home') }}">Shop Now &rarr;</a>
						</div>
					</div>
				</div>

			</div>

			<div
				class="footer-bottom d-flex flex-column flex-md-row justify-content-between align-items-center text-center mt-4 pt-4 gap-2">
				<p class="mb-0">&copy; {{ date('Y') }} Glowia Jewels. All Rights Reserved.</p>
				<p class="mb-0"><a href=" {{ route('privacy.policy')}} ">Privacy Policy</a> &nbsp;|&nbsp; <a href="{{ route('term.and.conditions')}} ">Terms &amp; Conditions</a></p>
			</div>
		</div>
	</footer>

	<!-- ── SCRIPTS ── -->
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js"></script>

	<script>
		new Swiper(".mySwiper", {
			loop: true,
			autoplay: {delay: 3500, disableOnInteraction: false},
			pagination: {el: ".swiper-pagination", clickable: true},
		});

		new Swiper(".categorySwiper", {
			slidesPerView: 2,
			spaceBetween: 16,
			loop: true,
			autoplay: {delay: 2200, disableOnInteraction: false},
			breakpoints: {
				576: {slidesPerView: 3},
				768: {slidesPerView: 4},
				992: {slidesPerView: 6}
			}
		});

		// Tap the mobile search icon -> scroll to & focus the always-visible search bar
		document.getElementById('mobileSearchToggle').addEventListener('click', function (e) {
			e.preventDefault();
			var bar = document.getElementById('mobileSearchBar');
			bar.scrollIntoView({behavior: 'smooth', block: 'start'});
			bar.querySelector('input').focus();
		});
	</script>

	<script>
		/* ══════════════════════════════════════════
		   LIVE SEARCH
		   - The 'images' column is stored in the DB as a
		     JSON array, so we parse it and take the first image
		   - Image URL is built from the storage path
		   - Price is formatted in the Indian format (₹)
		═══════════════════════════════════════════ */

		function setupLiveSearch(inputId, resultId) {
			let input = document.getElementById(inputId);
			let resultBox = document.getElementById(resultId);

			input.addEventListener('keyup', function () {
				let query = this.value.trim();

				// HIDE IF EMPTY
				if (query.length < 1) {
					resultBox.style.display = 'none';
					resultBox.innerHTML = '';
					return;
				}

				fetch(`/live-search?search=${encodeURIComponent(query)}`)
					.then(response => response.json())
					.then(data => {
						let html = '';

						if (data.length > 0) {
							data.forEach(product => {

								// ---- IMAGE FIX ----
								let imagePath = '';
								try {
									let imgs = typeof product.images === 'string'
										? JSON.parse(product.images)
										: product.images;

									if (Array.isArray(imgs) && imgs.length > 0) {
										imagePath = imgs[0];
									} else if (typeof imgs === 'string' && imgs.length > 0) {
										imagePath = imgs;
									}
								} catch (e) {
									// If JSON parsing fails, treat it as a plain string
									imagePath = product.images || '';
								}

								let imageUrl = imagePath
									? `/storage/${imagePath}`
									: 'https://via.placeholder.com/55x55?text=No+Image';

								// ---- PRICE FIX ----
								let price = (product.price !== null && product.price !== undefined)
									? Number(product.price).toLocaleString('en-IN')
									: '0';

								html += `
<a href="/product-view/${product.id}" class="search-item">
    <img src="${imageUrl}" alt="${product.name}">
    <div>
        <div class="search-item-name">${product.name}</div>
    </div>
</a>
`;
							});
						} else {
							html = `
<div style="padding:15px; font-size:14px; color:#888;">
    No products found
</div>
`;
						}

						resultBox.innerHTML = html;
						resultBox.style.display = 'block';
					})
					.catch(error => {
						console.log(error);
					});
			});

			// HIDE ON OUTSIDE CLICK
			document.addEventListener('click', function (e) {
				if (!input.contains(e.target) && !resultBox.contains(e.target)) {
					resultBox.style.display = 'none';
				}
			});
		}

		// DESKTOP SEARCH
		setupLiveSearch('liveSearch', 'searchResults');

		// MOBILE SEARCH
		setupLiveSearch('mobileLiveSearch', 'mobileSearchResults');
	</script>

	<script>

		window.addEventListener('scroll', function () {

			let navbar =
				document.querySelector('.luxury-navbar');

			if (window.scrollY > 80) {

				navbar.classList.add('scrolled');

			} else {

				navbar.classList.remove('scrolled');

			}

		});

	</script>



</body>

</html>