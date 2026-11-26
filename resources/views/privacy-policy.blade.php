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
            <h2>Privacy Policy</h2>
            <p class="policy-updated mb-0">Last Updated: November 2026 | Glowia Jewels</p>

            <p class="mt-3">
                At Glowia Jewels, we respect your privacy. This policy explains what information we collect, how we use
                it and how we protect it when you use <a href="https://glowiajewels.com/">glowiajewels.com</a>.
            </p>

            <h5>1. Information We Collect</h5>
            <ul>
                <li><strong>Personal details:</strong> name, phone number, email address, billing and shipping address.</li>
                <li><strong>Order details:</strong> products purchased, order value and order history.</li>
                <li><strong>Payment information:</strong> processed securely by our payment partners. We do not store your card, UPI or banking details.</li>
                <li><strong>Technical data:</strong> IP address, browser type, device information and pages visited, collected through cookies and similar tools.</li>
            </ul>

            <h5>2. How We Use Your Information</h5>
            <ul>
                <li>To process, ship and deliver your orders.</li>
                <li>To send order updates and tracking details via WhatsApp, Email or SMS.</li>
                <li>To provide customer support and handle returns, refunds and complaints.</li>
                <li>To improve our website, products and shopping experience.</li>
                <li>To send offers and promotions, only where you have agreed to receive them.</li>
                <li>To prevent fraud and comply with legal requirements.</li>
            </ul>

            <h5>3. Sharing of Information</h5>
            <p>We do not sell or rent your personal information. We share it only with trusted partners who help us run our business, such as:</p>
            <ul>
                <li>Courier and logistics partners, to deliver your order.</li>
                <li>Payment gateways, to process your payment.</li>
                <li>Communication services, to send order updates.</li>
                <li>Government or legal authorities, when required by law.</li>
            </ul>

            <h5>4. Cookies</h5>
            <p>
                We use cookies to keep your cart, remember your preferences and understand how visitors use our website.
                You can disable cookies in your browser settings, but some features of the website may not work properly.
            </p>

            <h5>5. Data Security</h5>
            <p>
                We take reasonable technical and organisational steps to protect your information from unauthorised
                access, loss or misuse. However, no method of transmission over the internet is completely secure.
            </p>

            <h5>6. Data Retention</h5>
            <p>
                We keep your information only as long as needed to fulfil orders, meet legal and accounting requirements
                and resolve disputes.
            </p>

            <h5>7. Your Rights</h5>
            <ul>
                <li>You may request access to, correction of, or deletion of your personal information.</li>
                <li>You may withdraw your consent to marketing messages at any time.</li>
                <li>To exercise these rights, contact us using the details below.</li>
            </ul>

            <h5>8. Third-Party Links</h5>
            <p>
                Our website may contain links to other websites. We are not responsible for the privacy practices or
                content of those websites.
            </p>

            <h5>9. Children's Privacy</h5>
            <p>
                Our website is not intended for children under 18. We do not knowingly collect personal information from
                minors without parental consent.
            </p>

            <h5>10. Changes to This Policy</h5>
            <p>
                We may update this Privacy Policy from time to time. The latest version will always be available on this
                page with the updated date.
            </p>

            <h5>11. Contact &amp; Grievance Officer</h5>
            <p class="mb-1"><strong>Glowia Jewels – 925 Sterling Silver Jewellery</strong></p>
            <ul class="list-unstyled ps-0">
                <li>Website: <a href="https://glowiajewels.com/">https://glowiajewels.com/</a></li>
                <li>Email: <a href="mailto:info@glowiajewels.com">info@glowiajewels.com</a></li>
                <li>Phone / WhatsApp: <a href="tel:+919120670022">+91 91206 70022</a></li>
                <li>Grievance Officer: <a href="tel:+919120670022">+91 91206 70022</a></li>
            </ul>

            <div class="policy-note">Thank you for trusting Glowia Jewels!</div>
        </div>
    </div>
</div>
@endsection