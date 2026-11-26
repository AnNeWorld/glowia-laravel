@extends('layout.app')

@section('content')
<style>
    .policy-wrap { max-width: 860px; margin: 0 auto; }
    .policy-card { background: #fff; border: 1px solid #f0e5d8; border-radius: 16px; padding: 2rem; box-shadow: 0 6px 18px rgba(0,0,0,.04); }
    .policy-card h2 { color: #7a1f2b; font-weight: 700; }
    .policy-updated { color: #8a8a96; font-size: .9rem; }
    .policy-card h5 { color: #7a1f2b; font-weight: 600; margin-top: 1.8rem; padding-bottom: .4rem; border-bottom: 2px solid #ecdfc8; }
    .policy-card ul { padding-left: 1.2rem; }
    .policy-card li { margin-bottom: .45rem; line-height: 1.7; color: #3a3a46; }
    .policy-card a { color: #7a1f2b; font-weight: 600; }
    .policy-note { background: #fbf3e4; border-left: 4px solid #c5a267; padding: 12px 16px; border-radius: 8px; margin-top: 1.5rem; }
    @media (max-width: 576px) { .policy-card { padding: 1.25rem; } }
</style>

<div class="container py-5">
    <div class="policy-wrap">
        <div class="policy-card">
            <h2>Shipping &amp; Delivery</h2>
            <p class="policy-updated mb-0">Last Updated: November 2026 | Glowia Jewels</p>

            <h5>1. Shipping &amp; Processing</h5>
            <ul>
                <li>Orders are processed and dispatched within 48 hours of confirmation.</li>
                <li>Delivery time depends on the customer's location.</li>
                <li>Personalised and customised orders may take longer.</li>
                <li>Tracking details will be shared via WhatsApp, Email or SMS.</li>
            </ul>

            <h5>2. Shipping Charges</h5>
            <ul>
                <li>Free shipping is available on eligible orders and promotions.</li>
                <li>Applicable shipping charges will be displayed at checkout.</li>
                <li>International shipping and customs charges may apply.</li>
            </ul>

            <h5>3. Damaged or Missing Products</h5>
            <ul>
                <li>Please report damaged, incorrect or missing products within 48 hours of delivery.</li>
                <li>Photos and an unboxing video are recommended to help investigate your complaint.</li>
            </ul>

            <h5>4. Customer Support</h5>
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