@extends('layout.app')

@section('content')
<style>
    .policy-wrap { max-width: 860px; margin: 0 auto; }
    .policy-card { background: #fff; border: 1px solid #f0e5d8; border-radius: 16px; padding: 2rem; box-shadow: 0 6px 18px rgba(0,0,0,.04); }
    .policy-card h2 { color: #7a1f2b; font-weight: 700; }
    .policy-updated { color: #8a8a96; font-size: .9rem; }
    .policy-card h5 { color: #7a1f2b; font-weight: 600; margin-top: 1.8rem; padding-bottom: .4rem; border-bottom: 2px solid #ecdfc8; }
    .policy-card ul { padding-left: 1.2rem; }
    .policy-card li, .policy-card p { margin-bottom: .45rem; line-height: 1.7; color: #3a3a46; }
    .policy-card a { color: #7a1f2b; font-weight: 600; }
    .policy-note { background: #fbf3e4; border-left: 4px solid #c5a267; padding: 12px 16px; border-radius: 8px; margin-top: 1.5rem; }
    @media (max-width: 576px) { .policy-card { padding: 1.25rem; } }
</style>

<div class="container py-5">
    <div class="policy-wrap">
        <div class="policy-card">
            <h2>Returns &amp; Exchanges</h2>
            <p class="policy-updated mb-0">Last Updated: November 2026 | Glowia Jewels</p>

            <h5>1. Return Policy</h5>
            <ul>
                <li>We offer a 3-day return policy from the date of delivery on eligible, unused and unworn products.</li>
                <li>Products must be returned in original condition with packaging and tags.</li>
                <li>Personalised, customised and hygiene-sensitive products are not eligible for change-of-mind returns.</li>
                <li>Damaged, defective or incorrect products are eligible for an appropriate resolution under applicable consumer laws.</li>
            </ul>

            <h5>2. Refund Policy</h5>
            <ul>
                <li>Refunds are initiated after the returned product is received and inspected.</li>
                <li>Approved refunds are generally processed within 5–7 working days.</li>
                <li>Refunds are issued to the original payment method wherever possible.</li>
            </ul>

            <h5>3. Replacement &amp; Exchange</h5>
            <ul>
                <li>Replacement or exchange requests are accepted for eligible products, subject to availability and verification.</li>
            </ul>

            <h5>4. Return Process</h5>
            <p>
                Contact our Customer Support with your order number to initiate a return. Reverse pickup will be
                arranged wherever available. If unavailable, return shipping instructions will be provided.
            </p>

            <h5>5. Damaged or Missing Products</h5>
            <p>
                Please report damaged, incorrect or missing products within 48 hours of delivery. Photos and an
                unboxing video are recommended to help investigate your complaint.
            </p>

            <h5>6. Customer Support</h5>
            <p class="mb-1"><strong>Glowia Jewels – 925 Sterling Silver Jewellery</strong></p>
            <ul class="list-unstyled ps-0">
                <li>Website: <a href="https://glowiajewels.com/">https://glowiajewels.com/</a></li>
                <li>Email: <a href="mailto:info@glowiajewels.com">info@glowiajewels.com</a></li>
                <li>Phone / WhatsApp: <a href="tel:+919120670022">+91 91206 70022</a></li>
                <li>Grievance Officer: <a href="tel:+919120670022">+91 91206 70022</a></li>
            </ul>

            <div class="policy-note">
                Glowia Jewels reserves the right to update this policy when necessary, subject to applicable laws.
                Thank you for shopping with Glowia Jewels!
            </div>
        </div>
    </div>
</div>
@endsection