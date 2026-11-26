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
            <h2>Terms &amp; Conditions</h2>
            <p class="policy-updated mb-0">Last Updated: November 2026 | Glowia Jewels</p>

            <p class="mt-3">
                Welcome to Glowia Jewels. By accessing or placing an order on
                <a href="https://glowiajewels.com/">glowiajewels.com</a>, you agree to the following terms and conditions.
                Please read them carefully before using our website.
            </p>

            <h5>1. General</h5>
            <ul>
                <li>This website is operated by Glowia Jewels (925 Sterling Silver Jewellery).</li>
                <li>You must be at least 18 years old, or use the website under the supervision of a parent or guardian.</li>
                <li>We may update these terms at any time. Continued use of the website means you accept the updated terms.</li>
            </ul>

            <h5>2. Products &amp; Descriptions</h5>
            <ul>
                <li>We make every effort to display product colours, images and details accurately. Slight variations may occur due to screen settings or the handcrafted nature of jewellery.</li>
                <li>All products are subject to availability. We may limit quantities or discontinue a product at any time.</li>
                <li>Our jewellery is made of 925 Sterling Silver. Natural tarnishing over time is normal and depends on usage and care.</li>
            </ul>

            <h5>3. Pricing &amp; Payments</h5>
            <ul>
                <li>All prices are listed in Indian Rupees (₹) and are subject to change without prior notice.</li>
                <li>Applicable taxes and shipping charges are shown at checkout.</li>
                <li>Payments must be made through the payment methods available on the website. We do not store your card or banking details.</li>
                <li>We reserve the right to cancel an order in case of pricing errors, stock issues or suspected fraudulent activity. Any amount paid will be refunded.</li>
            </ul>

            <h5>4. Orders &amp; Cancellations</h5>
            <ul>
                <li>An order is confirmed only after successful payment or confirmation from us.</li>
                <li>Orders that are already dispatched, and personalised or customised orders, cannot be cancelled.</li>
            </ul>

            <h5>5. Shipping, Returns &amp; Refunds</h5>
            <p>
                Shipping, return, exchange and refund terms are governed by our
                <a href="https://glowiajewels.com/shipping-and-delivery">Shipping &amp; Delivery</a> and
                <a href="https://glowiajewels.com/returns-and-exchanges">Returns &amp; Exchanges</a> policies.
            </p>

            <h5>6. User Accounts</h5>
            <ul>
                <li>You are responsible for keeping your account details and password confidential.</li>
                <li>You agree to provide accurate and complete information while creating an account or placing an order.</li>
                <li>We may suspend or terminate accounts that violate these terms.</li>
            </ul>

            <h5>7. Intellectual Property</h5>
            <p>
                All content on this website, including logos, images, designs, text and product photographs, belongs to
                Glowia Jewels and may not be copied, reproduced or used without our written permission.
            </p>

            <h5>8. Prohibited Use</h5>
            <ul>
                <li>Do not use the website for any unlawful purpose or to harm, disrupt or gain unauthorised access to the site.</li>
                <li>Do not submit false information, fake orders or misleading reviews.</li>
            </ul>

            <h5>9. Limitation of Liability</h5>
            <p>
                To the extent permitted by law, Glowia Jewels shall not be liable for any indirect or consequential loss
                arising from the use of this website or our products. Our liability is limited to the value of the product
                purchased.
            </p>

            <h5>10. Governing Law</h5>
            <p>
                These terms are governed by the laws of India. Any dispute shall be subject to the jurisdiction of the
                courts in Lucknow, Uttar Pradesh.
            </p>

            <h5>11. Contact Us</h5>
            <p class="mb-1"><strong>Glowia Jewels – 925 Sterling Silver Jewellery</strong></p>
            <ul class="list-unstyled ps-0">
                <li>Website: <a href="https://glowiajewels.com/">https://glowiajewels.com/</a></li>
                <li>Email: <a href="mailto:info@glowiajewels.com">info@glowiajewels.com</a></li>
                <li>Phone / WhatsApp: <a href="tel:+919120670022">+91 91206 70022</a></li>
                <li>Grievance Officer: <a href="tel:+919120670022">+91 91206 70022</a></li>
            </ul>

            <div class="policy-note">Thank you for shopping with Glowia Jewels!</div>
        </div>
    </div>
</div>
@endsection