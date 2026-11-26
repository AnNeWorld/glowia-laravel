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
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">

	<meta name="google-site-verification" content="google-site-verification=QiSLfo8hWFFtY3pAv1y9Dt6EyPpSuJiRMA6RdpwxJDs" />

	<!-- Google tag (gtag.js) -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=G-CGB0J49C22"></script>
	<script>
		window.dataLayer = window.dataLayer || [];
		function gtag() { dataLayer.push(arguments); }
		gtag('js', new Date());

		gtag('config', 'G-CGB0J49C22');
	</script>
<!--Start of Tawk.to Script-->
<script type="text/javascript">
var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
(function(){
var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
s1.async=true;
s1.src='https://embed.tawk.to/6b05482afcf5793d02177f9e/1k86a3qj7';
s1.charset='UTF-8';
s1.setAttribute('crossorigin','*');
s0.parentNode.insertBefore(s1,s0);
})();
</script>
<!--End of Tawk.to Script-->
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

		* {
			box-sizing: border-box;
			margin: 0;
			padding: 0;
		}

		body {
			font-family: 'Rubik', sans-serif;
			background: var(--bg-soft);
			color: var(--dark);
		}

		/* Currency / Country Selector */
		.currency-switcher {
			display: flex;
			align-items: center;
			gap: 6px;
		}

		.currency-switcher select {
			border: 1px solid #e8e0d0;
			background: #fff;
			color: #1a1a1a;
			border-radius: 6px;
			padding: 7px 10px;
			font-size: 12px;
			outline: none;
			cursor: pointer;
			min-width: 150px;
		}

		.currency-switcher select:focus {
			border-color: #c9a84c;
		}

		/* ── FLOATING CURRENCY BUTTON ── */
		.fc-wrap {
			position: fixed;
			left: 18px;
			bottom: 20px;
			z-index: 1040;
		}

		.fc-btn {
			width: 54px;
			height: 54px;
			border-radius: 50%;
			border: 2px solid var(--gold);
			background: var(--dark);
			color: var(--gold-light);
			font-size: 24px;
			display: flex;
			align-items: center;
			justify-content: center;
			cursor: pointer;
			box-shadow: 0 6px 18px rgba(0, 0, 0, .25);
			transition: transform .2s, background .2s;
		}

		.fc-btn:hover {
			transform: scale(1.08);
			background: var(--gold-dark);
			color: #fff;
		}

		.fc-panel {
			position: absolute;
			left: 0;
			bottom: 66px;
			width: 230px;
			background: #fff;
			border: 1px solid #f0ece4;
			border-top: 3px solid var(--gold);
			border-radius: 12px;
			padding: 14px;
			box-shadow: 0 10px 28px rgba(0, 0, 0, .15);
			opacity: 0;
			visibility: hidden;
			transform: translateY(8px);
			transition: opacity .2s, transform .2s, visibility .2s;
		}

		.fc-wrap.open .fc-panel {
			opacity: 1;
			visibility: visible;
			transform: translateY(0);
		}

		.fc-title {
			font-size: 11px;
			font-weight: 700;
			letter-spacing: 1.5px;
			text-transform: uppercase;
			color: var(--text-muted);
			margin-bottom: 8px;
		}

		.fc-panel .currency-switcher select {
			width: 100%;
		}

		/* Mobile: bottom nav ke upar */
		@media (max-width: 991.98px) {
			.fc-wrap {
				left: 14px;
				bottom: 82px;
			}

			.fc-btn {
				width: 48px;
				height: 48px;
				font-size: 21px;
			}
		}

		.footer-contact li {
			display: flex;
			align-items: flex-start;
			gap: 8px;
			margin-bottom: 10px;
		}

		.footer-contact i {
			color: #D4AF55;
			/* gold */
			margin-top: 3px;
		}

		.footer-contact span,
		.footer-contact a {
			font-size: 14px;
			line-height: 1.5;
		}

		/* 24x7 support badge (footer + header) */
		.footer-support-badge {
			display: inline-flex;
			align-items: center;
			gap: 5px;
			margin-top: 4px;
			padding: 2px 10px;
			border-radius: 20px;
			background: rgba(201, 168, 76, .15);
			color: var(--gold-dark);
			font-size: 12px !important;
			font-weight: 600;
			letter-spacing: .3px;
		}

		.footer-support-badge i {
			color: var(--gold-dark) !important;
			margin-top: 0 !important;
			font-size: 12px;
		}

		/* Hover-open dropdowns (Shop + Latest Offers) — desktop only */
		@media(min-width:992px) {
			.luxury-navbar .nav-item.dropdown {
				position: relative;
			}

			.luxury-navbar .nav-item.dropdown>.dropdown-menu {
				display: block;
				opacity: 0;
				visibility: hidden;
				transform: translateY(8px);
				transition: opacity .18s ease, transform .18s ease, visibility .18s;
				pointer-events: none;
				margin-top: 0;
			}

			.luxury-navbar .nav-item.dropdown:hover>.dropdown-menu {
				opacity: 1;
				visibility: visible;
				transform: translateY(0);
				pointer-events: auto;
			}
		}

		/* ── LIVE SEARCH ── */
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

		/* ── WISHLIST BUTTON (used on product cards) ── */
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

		/* ── BRAND LOGO ── */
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

		/* Search box (mobile) */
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

		/* ── NAVBAR WRAPPER (sticky) ── */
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

		/* ── LATEST OFFERS dropdown ── */
		.offer-dropdown-menu {
			min-width: 260px;
			border-top: 2px solid #e24b4a !important;
		}

		.offer-dropdown-item {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
		}

		.offer-item-name {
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

		.offer-item-badge {
			flex-shrink: 0;
			background: #e24b4a;
			color: #fff;
			font-size: 10px;
			font-weight: 700;
			letter-spacing: .3px;
			padding: 2px 7px;
			border-radius: 20px;
		}

		.offer-dropdown-empty {
			display: block;
			padding: 10px 20px;
			font-size: 12px;
			color: var(--text-muted);
			text-transform: none;
			letter-spacing: 0;
		}

		.offer-dropdown-viewall {
			text-align: center;
			font-weight: 700 !important;
			color: var(--gold-dark) !important;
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
           FOOTER (compact)
        ══════════════════════════════════════════ */
		.footer-section {
			background: #fff;
			color: var(--dark);
			border-top: 1px solid #f0ece4;
		}

		/* Footer logo (bada, header se alag class) */
		.footer-logo {
			display: inline-block;
			margin-bottom: 14px;
		}

		.footer-logo img {
			height: 150px;
			width: auto;
			max-width: 280px;
			object-fit: contain;
			display: block;
		}

		@media (max-width: 767px) {
			.footer-logo img {
				height: 90px;
				max-width: 240px;
			}
		}

		.footer-brand {
			font-family: 'Cormorant Garamond', serif;
			font-size: 22px;
			font-weight: 700;
			letter-spacing: 3px;
			text-transform: uppercase;
			color: var(--dark);
			margin-bottom: 8px;
			display: inline-block;
		}

		.footer-brand span {
			color: var(--gold-dark);
		}

		.footer-tagline {
			font-size: 13px;
			color: var(--text-muted);
			line-height: 1.7;
			max-width: 260px;
			margin-bottom: 14px;
		}

		.footer-title {
			font-family: 'Rubik', sans-serif;
			font-size: 12.5px;
			font-weight: 700;
			letter-spacing: 1.5px;
			text-transform: uppercase;
			color: var(--dark);
			margin-bottom: 14px;
		}

		.footer-links {
			list-style: none;
			padding: 0;
			margin: 0;
		}

		.footer-links li {
			margin-bottom: 9px;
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
			width: 34px;
			height: 34px;
			border-radius: 50%;
			border: 1px solid #e8e0d0;
			display: flex;
			align-items: center;
			justify-content: center;
			color: var(--dark);
			text-decoration: none;
			font-size: 15px;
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
			min-height: 190px;
			background: linear-gradient(135deg, var(--gold-light), var(--gold-dark));
			display: flex;
			align-items: flex-end;
			padding: 22px;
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
			font-size: 22px;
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

		@media (max-width: 767px) {
			.footer-promo {
				min-height: 140px;
			}

			.footer-promo-text h3 {
				font-size: 18px;
			}
		}

		/* ══════════════════════════════════════════
           MOBILE HEADER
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

		/* ── MOBILE TOGGLE: Glowia Jewels / Stera — hides smoothly on scroll ── */
		.mobile-toggle-wrap {
			background: #fff;
			padding: 0 14px 12px;
			max-height: 70px;
			overflow: hidden;
			transition: max-height .3s ease, opacity .25s ease, padding .3s ease;
		}

		.mobile-toggle-wrap.is-hidden {
			max-height: 0;
			opacity: 0;
			padding-top: 0;
			padding-bottom: 0;
			pointer-events: none;
		}

		.mtoggle {
			position: relative;
			display: flex;
			background: var(--bg-soft);
			border: 1px solid #e8e0d0;
			border-radius: 40px;
			padding: 4px;
		}

		.mtoggle-slider {
			position: absolute;
			top: 4px;
			bottom: 4px;
			left: 4px;
			width: calc(50% - 4px);
			background: var(--dark);
			border-radius: 40px;
			opacity: 0;
			z-index: 0;
			transition: transform .3s ease, opacity .2s;
		}

		.mtoggle.is-left .mtoggle-slider {
			opacity: 1;
			transform: translateX(0);
		}

		.mtoggle.is-right .mtoggle-slider {
			opacity: 1;
			transform: translateX(100%);
		}

		.mtoggle a {
			position: relative;
			z-index: 1;
			flex: 1;
			display: flex;
			align-items: center;
			justify-content: center;
			gap: 6px;
			padding: 9px 6px;
			border-radius: 40px;
			font-family: 'Rubik', sans-serif;
			font-size: 12px;
			font-weight: 600;
			letter-spacing: 1px;
			text-transform: uppercase;
			color: var(--dark);
			text-decoration: none;
			transition: color .3s;
		}

		.mtoggle a.active {
			color: #fff;
		}

		.mtoggle a i {
			font-size: 14px;
			color: var(--gold-dark);
			transition: color .3s;
		}

		.mtoggle a.active i {
			color: var(--gold-light);
		}

		/* ── MOBILE APP-STYLE BOTTOM NAV ── */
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

		/* ══════════════════════════════════════════
           DESKTOP HEADER (logo | search | actions) + MENU ROW
        ══════════════════════════════════════════ */
		.hdr-topbar {
			height: 5px;
			background: var(--dark);
		}

		.hdr-main {
			background: #fff;
			padding: 14px 0;
		}

		/* Logo, search and actions sit close together; the search bar stretches to fill the gap */
		.hdr-main-row {
			display: flex;
			align-items: center;
			gap: 28px;
		}

		.hdr-logo {
			flex-shrink: 0;
			display: block;
		}

		.hdr-logo img {
			height: 100px;
			width: auto;
			max-width: 230px;
			object-fit: contain;
			display: block;
		}

		.hdr-search {
			position: relative;
			flex: 1;
			display: flex;
			border-radius: 12px;
			box-shadow: 0 0 0 4px rgba(201, 168, 76, .22);
		}

		.hdr-search input {
			flex: 1;
			min-width: 0;
			height: 48px;
			border: 1px solid #d9d2c0;
			border-right: none;
			background: #fff;
			border-radius: 10px 0 0 10px;
			padding: 0 18px;
			font-size: 14px;
			outline: none;
			transition: border-color .2s;
		}

		.hdr-search input:focus {
			border-color: var(--gold);
		}

		.hdr-search-btn {
			width: 64px;
			height: 48px;
			border: none;
			background: var(--dark);
			color: #fff;
			font-size: 18px;
			border-radius: 0 10px 10px 0;
			transition: background .2s;
		}

		.hdr-search-btn:hover {
			background: var(--gold-dark);
		}

		.hdr-actions {
			display: flex;
			align-items: center;
			gap: 22px;
			flex-shrink: 0;
		}

		.hdr-action {
			display: flex;
			align-items: center;
			gap: 8px;
			color: var(--dark);
			text-decoration: none;
			transition: color .2s;
		}

		.hdr-action:hover {
			color: var(--gold-dark);
		}

		.hdr-ico {
			position: relative;
			font-size: 24px;
			line-height: 1;
			display: flex;
		}

		.hdr-action-text {
			display: flex;
			flex-direction: column;
			line-height: 1.25;
		}

		.hdr-action-text b {
			font-size: 13px;
			font-weight: 600;
		}

		.hdr-action-text small {
			font-size: 12px;
			color: var(--text-muted);
		}

		.hdr-badge {
			position: absolute;
			top: -9px;
			right: -9px;
			min-width: 18px;
			height: 18px;
			padding: 0 4px;
			border-radius: 9px;
			background: #e24b4a;
			color: #fff;
			font-size: 10px;
			font-weight: 700;
			display: flex;
			align-items: center;
			justify-content: center;
			font-family: 'Rubik', sans-serif;
		}

		/* Menu row: centred, items sit close together */
		.hdr-nav {
			border-top: 1px solid #f0ece4;
			border-bottom: 1px solid #f0ece4;
			background: #fff !important;
		}

		.hdr-menu {
			list-style: none;
			display: flex;
			align-items: center;
			justify-content: center;
			gap: 6px;
			margin: 0;
			padding: 7px 0;
		}

		.hdr-link {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			padding: 8px 16px;
			border-radius: 8px;
			font-family: 'Rubik', sans-serif;
			font-size: 14px;
			font-weight: 500;
			color: var(--dark);
			text-decoration: none;
			white-space: nowrap;
			transition: color .2s, background .2s;
		}

		.hdr-link:hover,
		.hdr-link.active {
			color: var(--gold-dark);
		}

		.hdr-link.is-home {
			background: var(--gold-dark);
			color: #fff;
			font-weight: 600;
		}

		.hdr-link.is-home:hover {
			background: var(--dark);
			color: #fff;
		}

		.hdr-link.dropdown-toggle::after {
			display: none;
		}

		.hdr-chev {
			font-size: 11px;
		}

		.hdr-link.hdr-offer {
			color: #e24b4a;
			font-weight: 600;
		}
	</style>
</head>

<body>

	<!-- ── TOP BAR ── -->
	<div class="hdr-topbar d-none d-lg-block"></div>

	<div class="container-fluid p-0">

		@php
		$categories = \App\Models\Category::latest()->take(8)->get();

		// Products that currently have an active discount -> "Latest Offers" dropdown
		$offerProducts = \App\Models\Product::whereNotNull('discount_price')
			->where('discount_price', '>', 0)
			->latest()
			->take(6)
			->get();

		$cartQty = \App\Models\CartItem::whereHas('cart', function ($q) {
			$q->where('session_id', session()->getId());
		})->sum('qty');

		$wishlistQty = session('customer_id')
			? \App\Models\Wishlist::where('customer_id', session('customer_id'))->count()
			: 0;
		@endphp

		{{-- ═══════════════════════════════════════
		MOBILE HEADER — hamburger | centered logo | search + cart
		═══════════════════════════════════════ --}}
		<div class="mobile-sticky-header d-lg-none">

			<div class="mobile-top-row d-flex align-items-center justify-content-between">

				<button type="button" class="mobile-menu-btn" data-bs-toggle="offcanvas"
					data-bs-target="#mobileCategoriesOffcanvas" aria-label="Menu">
					<i class="bi bi-list"></i>
				</button>

				<a href="{{ route('home') }}" class="brand-logo">
					<img src="{{ asset('images/logo.png') }}" alt="Glowia Jewels Logo" class="img-fluid logo">
				</a>

				<div class="d-flex align-items-center gap-3">

					<button type="button" id="mobileSearchToggle" class="mobile-icon-btn" aria-label="Search">
						<i class="bi bi-search"></i>
					</button>

					<a href="{{ route('cart.index') }}" class="mobile-icon-btn" aria-label="Cart">
						<i class="bi bi-bag"></i>
						<span class="cart-count"><span id="mobileCartCount">{{ $cartQty }}</span></span>
					</a>

				</div>

			</div>

			<!-- Mobile search bar — always visible -->
			<div class="mobile-search-bar" id="mobileSearchBar">

				<div class="search-wrap">
					<i class="bi bi-search si"></i>
					<input type="text" id="mobileLiveSearch" placeholder="Search for necklaces, rings, earrings..."
						autocomplete="off">
				</div>

				<div id="mobileSearchResults" class="live-search-box mobile-live-box"></div>

			</div>

			<!-- Mobile toggle: Glowia Jewels / Stera (hides when the page is scrolled) -->
			@php
				$isSteraPage = request()->routeIs('collection');
			@endphp
			<div class="mobile-toggle-wrap" id="mobileToggleWrap">
				<div class="mtoggle {{ $isSteraPage ? 'is-right' : 'is-left' }}">
					<span class="mtoggle-slider"></span>
					<a href="{{ route('home') }}" class="{{ $isSteraPage ? '' : 'active' }}">
						<i class="bi bi-gem"></i> Glowia Jewels
					</a>
					<a href="{{ route('collection') }}" class="{{ $isSteraPage ? 'active' : '' }}">
						<i class="bi bi-stars"></i> Stera
					</a>
				</div>
			</div>

		</div>

		<!-- ══════════════════════════════════════════
         DESKTOP HEADER — logo | search | actions
         ══════════════════════════════════════════ -->
		<div class="hdr-main d-none d-lg-block">
			<div class="container hdr-main-row">

				<a href="{{ route('home') }}" class="hdr-logo">
					<img src="{{ asset('images/logo.png') }}" alt="Glowia Jewels Logo">
				</a>

				<div class="hdr-search">
					<input type="text" id="liveSearch" placeholder="Search for necklaces, rings, earrings and more..." autocomplete="off">
					<button type="button" class="hdr-search-btn" aria-label="Search"><i class="bi bi-search"></i></button>
					<div id="searchResults" class="live-search-box"></div>
				</div>

				<div class="hdr-actions">

					<!-- Call Us — 24x7 Support -->
				

					@if(session('customer_id'))
					<a href="{{ route('customer.profile') }}" class="hdr-action">
						<span class="hdr-ico"><i class="bi bi-person"></i></span>
						<span class="hdr-action-text"><b>My Account</b><small>View profile</small></span>
					</a>
					@else
					<a href="#" class="hdr-action" data-login-open>
						<span class="hdr-ico"><i class="bi bi-person"></i></span>
						<span class="hdr-action-text"><b>Sign In</b><small>My Account</small></span>
					</a>
					@endif

					<a href="{{ route('wishlist.index') }}" class="hdr-action">
						<span class="hdr-ico">
							<i class="bi bi-heart"></i>
							<span class="hdr-badge" id="wishlistCount">{{ $wishlistQty }}</span>
						</span>
						<span class="hdr-action-text"><b>Wishlist</b></span>
					</a>

					<a href="{{ route('cart.index') }}" class="hdr-action">
						<span class="hdr-ico">
							<i class="bi bi-bag"></i>
							<span class="hdr-badge"><span id="cartCount">{{ $cartQty }}</span></span>
						</span>
						<span class="hdr-action-text"><b>Cart</b></span>
					</a>

				</div>
			</div>
		</div>

		<!-- ══════════════════════════════════════════
         DESKTOP MENU ROW (sticky)
         ══════════════════════════════════════════ -->
		<nav class="luxury-navbar hdr-nav d-none d-lg-block">
			<div class="container">
				<ul class="hdr-menu">

					<li class="nav-item">
						<a class="hdr-link is-home" href="{{ route('home') }}"><i class="bi bi-house-fill"></i> Home</a>
					</li>

					<!-- Shop dropdown (hover) -->
					<li class="nav-item dropdown">
						<a class="hdr-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
							Shop <i class="bi bi-chevron-down hdr-chev"></i>
						</a>
						<ul class="dropdown-menu border-0 shadow">
							@foreach($categories as $category)
							<li><a class="dropdown-item" href="{{ url('/category/'.$category->id) }}">{{ $category->name }}</a></li>
							@endforeach
						</ul>
					</li>

					<li class="nav-item"><a class="hdr-link {{ request()->routeIs('shop.men') ? 'active' : '' }}" href="{{ route('shop.men') }}">Men</a></li>
					<li class="nav-item"><a class="hdr-link {{ request()->routeIs('shop.women') ? 'active' : '' }}" href="{{ route('shop.women') }}">Women</a></li>
					<li class="nav-item"><a class="hdr-link {{ request()->routeIs('shop.kids') ? 'active' : '' }}" href="{{ route('shop.kids') }}">Kids</a></li>
					<li class="nav-item"><a class="hdr-link {{ request()->routeIs('shop.gift') ? 'active' : '' }}" href="{{ route('shop.gift') }}">Gift</a></li>

					<!-- Latest Offers dropdown (hover) -->
					<li class="nav-item dropdown">
						<a class="hdr-link hdr-offer dropdown-toggle" href="{{ url('/offers') }}" role="button" data-bs-toggle="dropdown">
							<i class="bi bi-stars"></i> Latest Offers <i class="bi bi-chevron-down hdr-chev"></i>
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
								<li><a class="dropdown-item offer-dropdown-viewall" href="{{ url('/offers') }}">View All Offers &rarr;</a></li>
							@endif
						</ul>
					</li>

					<!--<li class="nav-item"><a class="hdr-link" href="{{ url('our-professionals') }}">About Us</a></li>-->
					<li class="nav-item"><a class="hdr-link" href="{{ route('contact') }}">Contact</a></li>

				</ul>
			</div>
		</nav>

		<!-- ── PAGE CONTENT ── -->
		@yield('content')

	</div>

	<!-- ══════════════════════════════════════════
     MOBILE BOTTOM NAV
     ══════════════════════════════════════════ -->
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
			<span class="mbn-badge mbn-badge-red" id="mobileWishlistCount">{{ $wishlistQty }}</span>
			@endif
		</a>

		{{-- Account: profile page if logged in, otherwise the login modal --}}
		@if(session('customer_id'))
		<a href="{{ route('customer.profile') }}" class="mbn-item {{ request()->routeIs('customer.profile') ? 'active' : '' }}">
			<i class="bi bi-person"></i>
			Account
		</a>
		@else
		<a href="#" class="mbn-item" data-login-open>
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

				<a href="{{ route('shop.men') }}" class="list-group-item list-group-item-action">Men</a>
				<a href="{{ route('shop.women') }}" class="list-group-item list-group-item-action">Women</a>
				<a href="{{ route('shop.kids') }}" class="list-group-item list-group-item-action">Kids</a>
				<a href="{{ route('shop.gift') }}" class="list-group-item list-group-item-action">Gift</a>

				@foreach($categories as $category)
				<a href="{{ url('/category/'.$category->id) }}" class="list-group-item list-group-item-action">
					{{ $category->name }}
				</a>
				@endforeach
			</div>
		</div>
	</div>

	{{-- More offcanvas panel (contact, policies etc.) --}}
	<div class="offcanvas offcanvas-end mobile-categories-offcanvas" tabindex="-1" id="mobileMoreOffcanvas">
		<div class="offcanvas-header">
			<h5 class="offcanvas-title">More</h5>
			<button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
		</div>
		<div class="offcanvas-body p-0">
			<div class="list-group list-group-flush">
				<a href="tel:+919120670022" class="list-group-item list-group-item-action">Call Us (24x7 Support)</a>
				<a href="{{ route('contact') }}" class="list-group-item list-group-item-action">Contact Us</a>
				<a href="{{ route('shipping.and.delivery') }}" class="list-group-item list-group-item-action">Shipping &amp; Delivery</a>
				<a href="{{ route('returns.and.exchanges') }}" class="list-group-item list-group-item-action">Returns &amp; Exchanges</a>
				<a href="{{ route('faqs') }}" class="list-group-item list-group-item-action">FAQs</a>
				<a href="{{ route('blogs') }}" class="list-group-item list-group-item-action">Blog</a>
			</div>
		</div>
	</div>

	<!-- ══════════════════════════════════════════
     FOOTER
     ══════════════════════════════════════════ -->
<footer class="footer-section mt-2">
	<div class="container py-4 py-md-5">
		<div class="row g-4">

			<div class="col-12 col-md-6 col-lg-3">
				<!-- Footer Logo -->
				<a href="{{ route('home') }}" class="footer-logo">
					<img src="{{ asset('images/logo.png') }}" alt="Glowia Jewels Logo">
				</a>

				<p class="footer-tagline">Elegant. Timeless. Effortless. Jewellery crafted to elevate every moment.</p>
			</div>

			<div class="col-6 col-md-3 col-lg-2">
				<h4 class="footer-title">Shop</h4>
				<ul class="footer-links">
					<li><a href="{{ route('shop.men') }}">Men</a></li>
					<li><a href="{{ route('shop.women') }}">Women</a></li>
					<li><a href="{{ route('shop.kids') }}">Kids</a></li>
					<li><a href="{{ route('shop.gift') }}">Gift</a></li>
					<li><a href="{{ url('/offers') }}">Latest Offers</a></li>
				</ul>
			</div>

			<div class="col-6 col-md-3 col-lg-2">
				<h4 class="footer-title">Customer Care</h4>
				<ul class="footer-links">
					<li><a href="{{ route('shipping.and.delivery') }}">Shipping &amp; Delivery</a></li>
					<li><a href="{{ route('returns.and.exchanges') }}">Returns &amp; Exchanges</a></li>
					<li><a href="{{ route('faqs') }}">FAQs</a></li>
				</ul>
			</div>

			<div class="col-6 col-md-3 col-lg-2">
				<h4 class="footer-title">About Us</h4>
				<ul class="footer-links">
					<!--<li><a href="{{ url('our-professionals') }}">Our Story</a></li>-->
					<li><a href="{{ route('blogs') }}">Blog</a></li>
					<li><a href="{{ route('contact') }}">Contact Us</a></li>
					<li><a href="{{ route('privacy.policy') }}">Privacy Policy</a></li>
					<li><a href="{{ route('term.and.conditions') }}">Terms &amp; Conditions</a></li>
				</ul>
			</div>

			<!-- Contact Info -->
			<div class="col-6 col-md-3 col-lg-3">
				<h4 class="footer-title">Contact Us</h4>
				<ul class="footer-links footer-contact">
					<li>
						<i class="bi bi-telephone"></i>
						<span>
							<a href="tel:+919120670022">Call Us: +91 91206 70022</a>
							<br>
							<span class="footer-support-badge">
								<i class="bi bi-clock"></i> 24x7 Support
							</span>
						</span>
					</li>
					<li>
						<i class="bi bi-envelope"></i>
						<a href="mailto:info@glowiajewels.com">info@glowiajewels.com</a>
					</li>
					<li>
						<i class="bi bi-geo-alt"></i>
						<span>Tej Kumar Plaza, Hazratganj, Lucknow, Uttar Pradesh</span>
					</li>
				</ul>

				<!-- Social Icons (moved below Contact) -->
				<div class="footer-social mt-3">
					<a href="https://www.facebook.com/share/14m5kZJqA8G/?mibextid=wwXIfr" target="_blank" rel="noopener" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
					<a href="https://www.instagram.com/glowia_jewels?igsh=a2JldGlocnh2aGc3&utm_source=qr" target="_blank" rel="noopener" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
					<a href="https://wa.me/919120670022" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
				</div>
			</div>

		</div>

		<div class="footer-bottom text-center mt-4 pt-3">
			<p class="mb-0">&copy; {{ date('Y') }} Glowia Jewels. All Rights Reserved.</p>
		</div>
	</div>
</footer>	<!-- ── FLOATING CURRENCY BUTTON ── -->
	<div class="fc-wrap" id="fcWrap">
		<div class="fc-panel">
			<div class="fc-title">Country / Currency</div>
			<div class="currency-switcher">
				<select class="country-select" aria-label="Select country">
					<option value="IN" data-cur="INR">🇮🇳 India (INR ₹)</option>
					<option value="US" data-cur="USD">🇺🇸 United States (USD $)</option>
					<option value="AE" data-cur="AED">🇦🇪 UAE (AED د.إ)</option>
					<option value="GB" data-cur="GBP">🇬🇧 United Kingdom (GBP £)</option>
					<option value="DE" data-cur="EUR">🇩🇪 Germany (EUR €)</option>
					<option value="FR" data-cur="EUR">🇫🇷 France (EUR €)</option>
					<option value="IT" data-cur="EUR">🇮🇹 Italy (EUR €)</option>
					<option value="ES" data-cur="EUR">🇪🇸 Spain (EUR €)</option>
					<option value="NL" data-cur="EUR">🇳🇱 Netherlands (EUR €)</option>
					<option value="CA" data-cur="CAD">🇨🇦 Canada (CAD C$)</option>
					<option value="AU" data-cur="AUD">🇦🇺 Australia (AUD A$)</option>
					<option value="SG" data-cur="SGD">🇸🇬 Singapore (SGD S$)</option>
				</select>
			</div>
		</div>
		<button type="button" class="fc-btn" id="fcBtn" aria-label="Change currency">
			<i class="bi bi-currency-exchange"></i>
		</button>
	</div>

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

		// Tap the mobile search icon -> focus the always-visible search bar
		document.getElementById('mobileSearchToggle').addEventListener('click', function (e) {
			e.preventDefault();
			var bar = document.getElementById('mobileSearchBar');
			bar.scrollIntoView({behavior: 'smooth', block: 'start'});
			bar.querySelector('input').focus();
		});
	</script>

	<script>
		/* ══════════════════════════════════════════
		   COUNTRY -> CURRENCY (instant price change, no reload)
		   - Rates seedha JS se open.er-api.com se aate hain (6 ghante browser mein cache)
		   - Country IP se auto-detect hoti hai (ipapi.co), user dropdown se badal sakta hai
		   - Jis element par class="js-price" data-inr="<INR price>" ho, uska price badalta hai
		   ══════════════════════════════════════════ */
		(function () {
			var API_URL = 'https://open.er-api.com/v6/latest/INR';
			var GEO_URL = 'https://ipapi.co/json/';
			var CACHE_MS = 6 * 60 * 60 * 1000;

			var SYMBOLS = {INR: '₹', USD: '$', AED: 'د.إ', GBP: '£', EUR: '€', CAD: 'C$', AUD: 'A$', SGD: 'S$'};
			var COUNTRY_TO_CUR = {IN: 'INR', US: 'USD', AE: 'AED', GB: 'GBP', UK: 'GBP', DE: 'EUR', FR: 'EUR', IT: 'EUR', ES: 'EUR', NL: 'EUR', CA: 'CAD', AU: 'AUD', SG: 'SGD'};
			var CUR_TO_COUNTRY = {INR: 'IN', USD: 'US', AED: 'AE', GB: 'GB', GBP: 'GB', EUR: 'DE', CAD: 'CA', AUD: 'AU', SGD: 'SG'};

			var rates = {INR: 1};
			var cur = 'INR';

			function lsGet(k) { try { return localStorage.getItem(k); } catch (e) { return null; } }
			function lsSet(k, v) { try { localStorage.setItem(k, v); } catch (e) { } }

			function doApply(c) {
				if (!SYMBOLS[c]) c = 'INR';
				var rate = parseFloat(rates[c]) || 1;
				var sym = SYMBOLS[c];
				var locale = (c === 'INR') ? 'en-IN' : 'en-US';

				document.querySelectorAll('.js-price').forEach(function (el) {
					var inr = parseFloat(el.dataset.inr);
					if (isNaN(inr)) return;
					el.textContent = sym + ' ' + (inr * rate).toLocaleString(locale, {
						minimumFractionDigits: 2,
						maximumFractionDigits: 2
					});
				});
				cur = c;
			}


			/* AUTO PRICE DETECT
			   Jo bhi text sirf "₹839.20" jaisa price hai (product card, cart, strike price),
			   use automatically .js-price span mein wrap kar deta hai.
			   Isliye har Blade file mein alag se class lagane ki zarurat nahi.
			   (Filter ke "Under ₹5,000" jaise text ko ye nahi chhedta.) */
			var PRICE_RE = /^\s*₹\s*([\d,]+(?:\.\d+)?)\s*$/;

			function enhancePrices() {
				var walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT, {
					acceptNode: function (n) {
						var p = n.parentNode;
						if (!p) return NodeFilter.FILTER_REJECT;
						var tag = p.nodeName;
						if (tag === 'SCRIPT' || tag === 'STYLE' || tag === 'TEXTAREA' || tag === 'OPTION' || tag === 'SELECT' || tag === 'NOSCRIPT') return NodeFilter.FILTER_REJECT;
						if (p.classList && p.classList.contains('js-price')) return NodeFilter.FILTER_REJECT;
						if (p.closest && p.closest('[data-no-convert]')) return NodeFilter.FILTER_REJECT;
						return PRICE_RE.test(n.nodeValue) ? NodeFilter.FILTER_ACCEPT : NodeFilter.FILTER_REJECT;
					}
				});
				var nodes = [];
				while (walker.nextNode()) nodes.push(walker.currentNode);

				nodes.forEach(function (n) {
					var m = PRICE_RE.exec(n.nodeValue);
					if (!m) return;
					var span = document.createElement('span');
					span.className = 'js-price';
					span.dataset.inr = m[1].replace(/,/g, '');
					span.textContent = n.nodeValue.trim();
					n.parentNode.replaceChild(span, n);
				});
			}

			function applyCurrency(c) {
				enhancePrices();
				doApply(c);
			}

			window.applyCurrency = applyCurrency;
			window.getCurrentCurrency = function () { return cur; };

			function setSelects(country) {
				document.querySelectorAll('.country-select').forEach(function (s) {
					s.value = country;
				});
			}

			// ── 1) Rates load (API -> cache) ──
			function loadRates() {
				var cached = null;
				try { cached = JSON.parse(lsGet('fx_rates') || 'null'); } catch (e) { }

				if (cached && cached.rates && (Date.now() - cached.t) < CACHE_MS) {
					rates = cached.rates;
					return Promise.resolve();
				}

				return fetch(API_URL)
					.then(function (r) {
						if (!r.ok) throw new Error('API request failed');
						return r.json();
					})
					.then(function (data) {
						if (data.result !== 'success' || !data.rates) throw new Error('Rate data unavailable');
						rates = data.rates;
						rates.INR = 1;
						lsSet('fx_rates', JSON.stringify({t: Date.now(), rates: rates}));
					})
					.catch(function (err) {
						console.warn('Currency rates load failed:', err);
						// purane (stale) rates ho to wahi use karo
						if (cached && cached.rates) rates = cached.rates;
					});
			}

			// ── 2) Country detect (sirf jab user ne khud select na kiya ho) ──
			function detectCountry() {
				var geo = lsGet('geo_country');
				if (geo) return Promise.resolve(geo);

				return fetch(GEO_URL)
					.then(function (r) {
						if (!r.ok) throw new Error('geo failed');
						return r.json();
					})
					.then(function (d) {
						if (d && d.country_code) {
							lsSet('geo_country', d.country_code);
							return d.country_code;
						}
						return null;
					})
					.catch(function () { return null; });
			}

			// ── 3) Dropdown change ──
			document.querySelectorAll('.country-select').forEach(function (select) {
				select.addEventListener('change', function () {
					var newCountry = this.value;
					var newCur = this.options[this.selectedIndex].dataset.cur;
					lsSet('cur', newCur);
					lsSet('country', newCountry);
					setSelects(newCountry);
					applyCurrency(newCur);
				});
			});


			// Naye products (filter/ajax) aane par bhi price convert ho
			var obsTimer = null;
			var observer = new MutationObserver(function () {
				clearTimeout(obsTimer);
				obsTimer = setTimeout(function () {
					observer.disconnect();
					applyCurrency(cur);
					observer.observe(document.body, {childList: true, subtree: true});
				}, 80);
			});
			observer.observe(document.body, {childList: true, subtree: true});

			// ── Start ──
			var manualCur = lsGet('cur');
			var manualCountry = lsGet('country');

			if (manualCur && SYMBOLS[manualCur]) {
				// user ne pehle select kiya tha
				cur = manualCur;
				setSelects(manualCountry || CUR_TO_COUNTRY[manualCur] || 'IN');
				loadRates().then(function () { applyCurrency(cur); });
			} else {
				// pehli baar: IP se country detect karo
				loadRates()
					.then(detectCountry)
					.then(function (code) {
						var c = (code && COUNTRY_TO_CUR[code]) ? COUNTRY_TO_CUR[code] : 'INR';
						var countryForSelect = (code && COUNTRY_TO_CUR[code]) ? code : 'IN';
						setSelects(countryForSelect);
						// agar list mein wo country nahi to default country dikhao
						var sel = document.querySelector('.country-select');
						if (sel && sel.value !== countryForSelect) setSelects(CUR_TO_COUNTRY[c] || 'IN');
						applyCurrency(c);
					});
			}
		})();
	</script>

	<script>
		/* FLOATING CURRENCY BUTTON — open / close panel */
		(function () {
			var wrap = document.getElementById('fcWrap');
			var btn = document.getElementById('fcBtn');
			if (!wrap || !btn) return;

			btn.addEventListener('click', function (e) {
				e.stopPropagation();
				wrap.classList.toggle('open');
			});

			// bahar click karne par band
			document.addEventListener('click', function (e) {
				if (!wrap.contains(e.target)) wrap.classList.remove('open');
			});

			// country chunte hi panel band
			wrap.querySelector('.country-select').addEventListener('change', function () {
				setTimeout(function () { wrap.classList.remove('open'); }, 250);
			});
		})();
	</script>

	<script>
		/* LIVE SEARCH
		   - 'images' column is a JSON array -> take the first image
		   - Image URL is built from the storage path
		   - Price bhi dikhta hai aur selected currency mein convert hota hai */

		function escHtml(str) {
			return String(str == null ? '' : str)
				.replace(/&/g, '&amp;')
				.replace(/</g, '&lt;')
				.replace(/>/g, '&gt;')
				.replace(/"/g, '&quot;')
				.replace(/'/g, '&#39;');
		}

		function setupLiveSearch(inputId, resultId) {
			let input = document.getElementById(inputId);
			let resultBox = document.getElementById(resultId);
			if (!input || !resultBox) return;

			input.addEventListener('keyup', function () {
				let query = this.value.trim();

				// Hide if empty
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
									imagePath = product.images || '';
								}

								let imageUrl = imagePath
									? `/storage/${imagePath}`
									: 'https://via.placeholder.com/55x55?text=No+Image';

								// discount price ho to wo, warna selling price (INR mein)
								let priceInr = (parseFloat(product.discount_price) > 0)
									? parseFloat(product.discount_price)
									: parseFloat(product.selling_price);

								let priceHtml = isNaN(priceInr)
									? ''
									: `<div class="search-item-price js-price" data-inr="${priceInr}">₹ ${priceInr.toFixed(2)}</div>`;

								html += `
<a href="/product-view/${product.id}" class="search-item">
    <img src="${escHtml(imageUrl)}" alt="${escHtml(product.name)}">
    <div>
        <div class="search-item-name">${escHtml(product.name)}</div>
        ${priceHtml}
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

						// search results ke price bhi selected currency mein badlo
						if (typeof window.applyCurrency === 'function') {
							window.applyCurrency(window.getCurrentCurrency());
						}
					})
					.catch(error => {
						console.log(error);
					});
			});

			// Hide on outside click
			document.addEventListener('click', function (e) {
				if (!input.contains(e.target) && !resultBox.contains(e.target)) {
					resultBox.style.display = 'none';
				}
			});
		}

		// Desktop search
		setupLiveSearch('liveSearch', 'searchResults');

		// Mobile search
		setupLiveSearch('mobileLiveSearch', 'mobileSearchResults');
	</script>

	<script>
		/* SCROLL BEHAVIOUR
		   - Desktop: add a soft shadow to the sticky menu once scrolled
		   - Mobile: hide the "Glowia Jewels / Stera" toggle while scrolled, show it again at the top
		   (two thresholds are used so it does not flicker around one value) */
		(function () {
			var navbar = document.querySelector('.luxury-navbar');
			var toggleWrap = document.getElementById('mobileToggleWrap');
			var ticking = false;

			function onScroll() {
				var y = window.scrollY || window.pageYOffset;

				if (navbar) {
					navbar.classList.toggle('scrolled', y > 80);
				}

				if (toggleWrap) {
					if (y > 60) {
						toggleWrap.classList.add('is-hidden');
					} else if (y < 15) {
						toggleWrap.classList.remove('is-hidden');
					}
				}
				ticking = false;
			}

			window.addEventListener('scroll', function () {
				if (!ticking) {
					window.requestAnimationFrame(onScroll);
					ticking = true;
				}
			}, {passive: true});

			onScroll();
		})();
	</script>

	{{-- Customer login modal (email + OTP). Must stay AFTER the Bootstrap JS above. --}}
	<style>
		#customerLoginModal .modal-content {
			border: none;
			border-radius: 16px;
			overflow: hidden;
			border-top: 3px solid var(--gold);
		}

		#customerLoginModal .modal-body {
			padding: 30px 28px 26px;
		}

		#customerLoginModal h5 {
			font-family: 'Cormorant Garamond', serif;
			font-size: 24px;
			font-weight: 700;
			letter-spacing: 1.5px;
			text-transform: uppercase;
			margin-bottom: 4px;
		}

		#customerLoginModal .cl-sub {
			font-size: 13px;
			color: var(--text-muted);
			margin-bottom: 20px;
		}

		#customerLoginModal .cl-input {
			width: 100%;
			height: 48px;
			border: 1px solid #e8e0d0;
			background: var(--bg-soft);
			border-radius: 10px;
			padding: 0 14px;
			font-size: 14px;
			outline: none;
			transition: border-color .2s, box-shadow .2s;
		}

		#customerLoginModal .cl-input:focus {
			border-color: var(--gold);
			box-shadow: 0 0 0 3px rgba(201, 168, 76, .18);
			background: #fff;
		}

		#customerLoginModal .cl-otp {
			text-align: center;
			font-size: 22px;
			letter-spacing: 12px;
			font-weight: 600;
		}

		#customerLoginModal .cl-btn {
			width: 100%;
			height: 48px;
			margin-top: 14px;
			border: none;
			border-radius: 10px;
			background: var(--dark);
			color: #fff;
			font-size: 12.5px;
			font-weight: 600;
			letter-spacing: 1.5px;
			text-transform: uppercase;
			transition: background .2s;
		}

		#customerLoginModal .cl-btn:hover {
			background: var(--gold-dark);
		}

		#customerLoginModal .cl-btn:disabled {
			opacity: .7;
			cursor: progress;
		}

		#customerLoginModal .cl-msg {
			display: none;
			font-size: 13px;
			border-radius: 8px;
			padding: 9px 12px;
			margin-bottom: 14px;
		}

		#customerLoginModal .cl-msg.error {
			display: block;
			background: #fdecea;
			color: #b3382c;
		}

		#customerLoginModal .cl-msg.ok {
			display: block;
			background: #eaf6ee;
			color: #1d7a45;
		}

		#customerLoginModal .cl-link {
			background: none;
			border: none;
			padding: 0;
			font-size: 12.5px;
			color: var(--gold-dark);
			font-weight: 600;
		}

		#customerLoginModal .cl-link:hover {
			text-decoration: underline;
		}
	</style>

	<div class="modal fade" id="customerLoginModal" tabindex="-1" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered" style="max-width:400px;">
			<div class="modal-content">
				<div class="modal-body">

					<button type="button" class="btn-close float-end" data-bs-dismiss="modal" aria-label="Close"></button>

					<h5>Sign in</h5>
					<p class="cl-sub" id="clSub">Enter your email and we will send you a 4-digit OTP.</p>

					<div class="cl-msg" id="clMsg" role="alert"></div>

					{{-- STEP 1: email --}}
					<div id="clStepEmail">
						<input type="email" id="clEmail" class="cl-input" placeholder="you@example.com" autocomplete="email">
						<button type="button" class="cl-btn" id="clSendBtn">Send OTP</button>
					</div>

					{{-- STEP 2: otp --}}
					<div id="clStepOtp" style="display:none;">
						<input type="text" id="clOtp" class="cl-input cl-otp" inputmode="numeric" maxlength="4"
							placeholder="----" autocomplete="one-time-code">
						<button type="button" class="cl-btn" id="clVerifyBtn">Verify &amp; sign in</button>
						<div class="d-flex justify-content-between mt-3">
							<button type="button" class="cl-link" id="clChangeEmail">Change email</button>
							<button type="button" class="cl-link" id="clResend">Resend OTP</button>
						</div>
					</div>

				</div>
			</div>
		</div>
	</div>

	<script>
		(function () {
			var modalEl = document.getElementById('customerLoginModal');
			if (!modalEl) return;

			var csrf = document.querySelector('meta[name="csrf-token"]');
			csrf = csrf ? csrf.getAttribute('content') : '';

			var urls = {
				send: "{{ route('send.otp') }}",
				verify: "{{ route('verify.otp') }}",
				after: "{{ route('customer.profile') }}"
			};

			var $ = function (id) { return document.getElementById(id); };
			var stepEmail = $('clStepEmail'), stepOtp = $('clStepOtp'), msg = $('clMsg'), sub = $('clSub');
			var emailIn = $('clEmail'), otpIn = $('clOtp');
			var sendBtn = $('clSendBtn'), verifyBtn = $('clVerifyBtn');

			function show(text, type) {
				msg.className = 'cl-msg ' + type;
				msg.textContent = text;
			}
			function clearMsg() { msg.className = 'cl-msg'; msg.textContent = ''; }

			function post(url, data) {
				return fetch(url, {
					method: 'POST',
					headers: {
						'Content-Type': 'application/json',
						'Accept': 'application/json',
						'X-CSRF-TOKEN': csrf
					},
					body: JSON.stringify(data)
				}).then(function (r) {
					return r.json().catch(function () { return {}; }).then(function (j) {
						if (r.status === 422 && j.errors) {
							j.message = Object.values(j.errors)[0][0];
						}
						if (!r.ok) {
							j.status = false;
							if (!j.message) j.message = 'Something went wrong. Please try again.';
						}
						return j;
					});
				}).catch(function () {
					return { status: false, message: 'Network error. Check your connection and try again.' };
				});
			}

			function sendOtp() {
				var email = emailIn.value.trim();
				if (!email) { show('Enter your email address.', 'error'); return; }
				clearMsg();
				sendBtn.disabled = true;
				sendBtn.textContent = 'Sending...';
				post(urls.send, { email: email }).then(function (res) {
					sendBtn.disabled = false;
					sendBtn.textContent = 'Send OTP';
					if (res.status) {
						stepEmail.style.display = 'none';
						stepOtp.style.display = 'block';
						sub.textContent = 'OTP sent to ' + email;
						show(res.message, 'ok');
						otpIn.value = '';
						otpIn.focus();
					} else {
						show(res.message, 'error');
					}
				});
			}

			function verifyOtp() {
				var otp = otpIn.value.trim();
				if (otp.length < 4) { show('Enter the 4-digit OTP.', 'error'); return; }
				clearMsg();
				verifyBtn.disabled = true;
				verifyBtn.textContent = 'Verifying...';
				post(urls.verify, { email: emailIn.value.trim(), otp: otp }).then(function (res) {
					if (res.status) {
						show(res.message, 'ok');
						window.location.href = urls.after;
					} else {
						verifyBtn.disabled = false;
						verifyBtn.textContent = 'Verify & sign in';
						show(res.message, 'error');
					}
				});
			}

			sendBtn.addEventListener('click', sendOtp);
			verifyBtn.addEventListener('click', verifyOtp);
			$('clResend').addEventListener('click', sendOtp);
			$('clChangeEmail').addEventListener('click', function () {
				stepOtp.style.display = 'none';
				stepEmail.style.display = 'block';
				sub.textContent = 'Enter your email and we will send you a 4-digit OTP.';
				clearMsg();
				emailIn.focus();
			});
			emailIn.addEventListener('keydown', function (e) { if (e.key === 'Enter') sendOtp(); });
			otpIn.addEventListener('keydown', function (e) { if (e.key === 'Enter') verifyOtp(); });
			otpIn.addEventListener('input', function () { this.value = this.value.replace(/\D/g, ''); });
			modalEl.addEventListener('shown.bs.modal', function () {
				if (stepEmail.style.display !== 'none') emailIn.focus();
			});

			// Open the login modal safely
			document.addEventListener('click', function (e) {
				var trigger = e.target.closest('[data-login-open]');
				if (!trigger) return;
				e.preventDefault();
				var instance = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
				instance.show();
			});

			// Guard: any data-bs-toggle="modal" button whose target does not exist
			// would crash Bootstrap. Stop it before Bootstrap sees it.
			window.addEventListener('click', function (e) {
				var btn = e.target.closest('[data-bs-toggle="modal"]');
				if (!btn) return;
				var sel = btn.getAttribute('data-bs-target') || btn.getAttribute('href');
				if (!sel || sel.charAt(0) !== '#' || sel.length < 2) return;
				try {
					if (!document.querySelector(sel)) {
						e.preventDefault();
						e.stopImmediatePropagation();
						console.warn('Modal target not found on this page:', sel);
					}
				} catch (err) { }
			}, true);
		})();
	</script>

</body>

</html>