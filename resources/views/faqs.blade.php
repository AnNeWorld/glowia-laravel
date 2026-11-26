@extends('layout.app')

@section('content')

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

<style>
    body {
        background: #f8f6f2;
        font-family: 'Segoe UI', system-ui, -apple-system, Roboto, sans-serif;
        color: #1e1e2a;
    }

    .faq-wrapper { padding: 60px 0; }

    .faq-card {
        background: #ffffff;
        border-radius: 28px;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.05);
        border: none;
        overflow: hidden;
    }

    .faq-card-body { padding: 40px; }

    .faq-title {
        font-size: 2rem;
        font-weight: 600;
        border-left: 5px solid #c5a267;
        padding-left: 1.2rem;
        margin-bottom: 10px;
        color: #1e1e2a;
    }

    .faq-subtitle {
        color: #777;
        font-size: 15px;
        margin-bottom: 35px;
    }

    .faq-section-title {
        font-size: 1.4rem;
        font-weight: 600;
        color: #2c2c38;
        margin-top: 30px;
        margin-bottom: 18px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .faq-section-title i { color: #c5a267; font-size: 18px; }

    .accordion {
        --bs-accordion-border-color: #eee6db;
        --bs-accordion-btn-focus-box-shadow: none;
    }

    .accordion-item {
        border: 1px solid #eee6db !important;
        border-radius: 16px !important;
        margin-bottom: 14px;
        overflow: hidden;
        background: #fff;
    }

    .accordion-button {
        background: #fff;
        color: #2c2c38;
        font-size: 16px;
        font-weight: 600;
        padding: 20px 22px;
        box-shadow: none !important;
    }

    .accordion-button:not(.collapsed) {
        background: #fefaf5;
        color: #b28b4c;
    }

    .accordion-button::after { background-size: 14px; }

    .accordion-body {
        background: #fefaf5;
        color: #555;
        font-size: 15px;
        line-height: 1.7;
        padding: 0 22px 22px;
    }

    .contact-card {
        background: #fefaf5;
        border-radius: 24px;
        padding: 25px;
        border: 1px solid #f0e5d8;
        margin-top: 35px;
    }

    .contact-card h4 {
        font-size: 20px;
        font-weight: 600;
        color: #2c2c38;
        margin-bottom: 10px;
    }

    .contact-card p { color: #555; margin-bottom: 18px; }

    .contact-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 12px;
    }

    .contact-item i {
        width: 28px;
        color: #c5a267;
        margin-top: 4px;
    }

    .contact-item a {
        text-decoration: none;
        color: #1e1e2a;
        font-weight: 500;
    }

    .contact-item a:hover { color: #b28b4c; text-decoration: underline; }

    .support-time {
        color: #777;
        font-size: 14px;
        margin-top: 18px;
        margin-bottom: 0;
    }

    .faq-note {
        background: #fff8ed;
        border-left: 4px solid #c5a267;
        padding: 16px 18px;
        border-radius: 10px;
        color: #555;
        font-size: 14px;
        line-height: 1.6;
        margin-top: 25px;
    }

    @media (max-width: 768px) {
        .faq-wrapper { padding: 35px 0; }
        .faq-card-body { padding: 22px 18px; }
        .faq-title { font-size: 1.6rem; padding-left: 0.9rem; }
        .faq-section-title { font-size: 1.2rem; }
        .accordion-button { font-size: 15px; padding: 17px; }
        .accordion-body { font-size: 14px; padding: 0 17px 18px; }
        .contact-card { padding: 20px; }
    }
</style>

<div class="container faq-wrapper">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card faq-card">
                <div class="faq-card-body">

                    <!-- Page Heading -->
                    <h1 class="faq-title">
                        <i class="fas fa-question-circle me-2" style="color:#c5a267;"></i>
                        Frequently Asked Questions
                    </h1>

                    <p class="faq-subtitle">
                        Find answers to the most common questions about Glowia Jewels,
                        orders, returns, exchanges, payments and delivery.
                    </p>

                    <!-- ORDERS & PRODUCTS -->
                    <h3 class="faq-section-title">
                        <i class="fas fa-shopping-bag"></i>
                        Orders & Products
                    </h3>

                    <div class="accordion" id="ordersAccordion">

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#orderOne"
                                    aria-expanded="true" aria-controls="orderOne">
                                    How can I place an order?
                                </button>
                            </h2>
                            <div id="orderOne" class="accordion-collapse collapse show"
                                 data-bs-parent="#ordersAccordion">
                                <div class="accordion-body">
                                    You can place an order directly through the Glowia Jewels
                                    website. Select your desired product, add it to your cart,
                                    proceed to checkout, enter your delivery details and complete
                                    the payment.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#orderTwo">
                                    Can I modify or cancel my order?
                                </button>
                            </h2>
                            <div id="orderTwo" class="accordion-collapse collapse"
                                 data-bs-parent="#ordersAccordion">
                                <div class="accordion-body">
                                    Order modification or cancellation may be possible if the
                                    order has not yet been processed or shipped. Please contact
                                    our customer support as soon as possible after placing your order.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#orderThree">
                                    How can I check my order status?
                                </button>
                            </h2>
                            <div id="orderThree" class="accordion-collapse collapse"
                                 data-bs-parent="#ordersAccordion">
                                <div class="accordion-body">
                                    Once your order has been shipped, you will receive the
                                    relevant tracking details. You can use the provided tracking
                                    information to check the status of your shipment.
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- RETURNS & EXCHANGES -->
                    <h3 class="faq-section-title">
                        <i class="fas fa-undo-alt"></i>
                        Returns & Exchanges
                    </h3>

                    <div class="accordion" id="returnsAccordion">

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#returnOne">
                                    What is Glowia Jewels' return policy?
                                </button>
                            </h2>
                            <div id="returnOne" class="accordion-collapse collapse"
                                 data-bs-parent="#returnsAccordion">
                                <div class="accordion-body">
                                    Glowia Jewels offers a 3-days return policy for unused and
                                    unworn eligible products in their original packaging with tags
                                    intact. Certain products such as personalised jewellery,
                                    perfumes, candles, coins, utensils and God idols are
                                    non-returnable unless they arrive defective or incorrect.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#returnTwo">
                                    How do I request a return?
                                </button>
                            </h2>
                            <div id="returnTwo" class="accordion-collapse collapse"
                                 data-bs-parent="#returnsAccordion">
                                <div class="accordion-body">
                                    You can initiate a return through our website or by contacting
                                    Customer Support. After the request is approved, please ensure
                                    that you are available for the reverse pickup.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#returnThree">
                                    Can I exchange my product?
                                </button>
                            </h2>
                            <div id="returnThree" class="accordion-collapse collapse"
                                 data-bs-parent="#returnsAccordion">
                                <div class="accordion-body">
                                    Yes. Eligible products can be requested for replacement or
                                    exchange under the same conditions applicable to returns.
                                    The replacement or exchange will be processed after the
                                    original product is received and verified.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#returnFour">
                                    When will I receive my refund?
                                </button>
                            </h2>
                            <div id="returnFour" class="accordion-collapse collapse"
                                 data-bs-parent="#returnsAccordion">
                                <div class="accordion-body">
                                    Refunds are initiated only after the returned product reaches
                                    our warehouse and successfully passes the quality inspection.
                                    The refund amount is calculated based on the original invoice price.
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- DELIVERY -->
                    <h3 class="faq-section-title">
                        <i class="fas fa-truck"></i>
                        Delivery & Shipping
                    </h3>

                    <div class="accordion" id="deliveryAccordion">

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#deliveryOne">
                                    How long does delivery take?
                                </button>
                            </h2>
                            <div id="deliveryOne" class="accordion-collapse collapse"
                                 data-bs-parent="#deliveryAccordion">
                                <div class="accordion-body">
                                    Delivery time may vary depending on your location and the
                                    availability of the product. You will receive tracking
                                    information once your order has been shipped.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#deliveryTwo">
                                    Is reverse pickup available everywhere?
                                </button>
                            </h2>
                            <div id="deliveryTwo" class="accordion-collapse collapse"
                                 data-bs-parent="#deliveryAccordion">
                                <div class="accordion-body">
                                    Reverse pickup is available for most pin codes. In areas where
                                    reverse pickup is not available, you may ship the product using
                                    India Post or a reliable courier. Reasonable shipping costs
                                    may be reimbursed up to ₹70.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#deliveryThree">
                                    What should I do if my parcel is empty or an item is missing?
                                </button>
                            </h2>
                            <div id="deliveryThree" class="accordion-collapse collapse"
                                 data-bs-parent="#deliveryAccordion">
                                <div class="accordion-body">
                                    Please contact Glowia Jewels within 48 hours of delivery.
                                    A 360-degree unboxing video of the sealed package is required
                                    for investigation and claim verification.
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- PAYMENT -->
                    <h3 class="faq-section-title">
                        <i class="fas fa-credit-card"></i>
                        Payment
                    </h3>

                    <div class="accordion" id="paymentAccordion">

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#paymentOne">
                                    What payment methods are available?
                                </button>
                            </h2>
                            <div id="paymentOne" class="accordion-collapse collapse"
                                 data-bs-parent="#paymentAccordion">
                                <div class="accordion-body">
                                    Available payment methods will be displayed during the
                                    checkout process. Select your preferred payment option
                                    and complete the transaction securely.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#paymentTwo">
                                    What happens if my payment is successful but the order is not created?
                                </button>
                            </h2>
                            <div id="paymentTwo" class="accordion-collapse collapse"
                                 data-bs-parent="#paymentAccordion">
                                <div class="accordion-body">
                                    If your payment has been successfully deducted but your order
                                    has not been created, please contact Customer Support with
                                    your payment or transaction details so that our team can
                                    investigate the issue.
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- PRODUCT INFORMATION -->
                    <h3 class="faq-section-title">
                        <i class="fas fa-gem"></i>
                        Product Information
                    </h3>

                    <div class="accordion" id="productAccordion">

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#productOne">
                                    Are all products genuine?
                                </button>
                            </h2>
                            <div id="productOne" class="accordion-collapse collapse"
                                 data-bs-parent="#productAccordion">
                                <div class="accordion-body">
                                    Glowia Jewels aims to provide customers with quality jewellery
                                    and products. Product details and specifications are provided
                                    on the respective product pages.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#productTwo">
                                    Can personalised jewellery be returned?
                                </button>
                            </h2>
                            <div id="productTwo" class="accordion-collapse collapse"
                                 data-bs-parent="#productAccordion">
                                <div class="accordion-body">
                                    Personalised jewellery is generally non-returnable because
                                    it is specially made according to the customer's requirements.
                                    Exceptions may apply if the product arrives defective or incorrect.
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- MARKETPLACE -->
                    <h3 class="faq-section-title">
                        <i class="fas fa-store"></i>
                        Marketplace Orders
                    </h3>

                    <div class="accordion" id="marketplaceAccordion">

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#marketplaceOne">
                                    I purchased a Glowia Jewels product from another marketplace.
                                    Can I return it through your website?
                                </button>
                            </h2>
                            <div id="marketplaceOne" class="accordion-collapse collapse"
                                 data-bs-parent="#marketplaceAccordion">
                                <div class="accordion-body">
                                    If you purchased a Glowia Jewels product through a
                                    third-party marketplace, the return and exchange policy
                                    of that marketplace will apply.
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- NOTE -->
                    <div class="faq-note">
                        <i class="fas fa-info-circle me-2" style="color:#c5a267;"></i>
                        <strong>Important:</strong>
                        For complete details regarding returns, exchanges, refunds and
                        non-returnable products, please refer to our Returns & Exchanges Policy.
                    </div>

                    <!-- CONTACT SUPPORT -->
                    <div class="contact-card">

                        <h4>
                            <i class="fas fa-headset me-2" style="color:#c5a267;"></i>
                            Still Have Questions?
                        </h4>

                        <p>
                            If you couldn't find the answer you're looking for,
                            feel free to contact our Customer Support team.
                        </p>

                        <div class="contact-item">
                            <i class="fas fa-gem"></i>
                            <span><strong>Glowia Jewels</strong> – Fine Jewellery House</span>
                        </div>

                        <div class="contact-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>
                                <strong>Visit Our Store:</strong>
                                Tej Kumar Plaza, Hazratganj, Lucknow, Uttar Pradesh
                            </span>
                        </div>

                        <div class="contact-item">
                            <i class="fas fa-phone-alt"></i>
                            <span>
                                <strong>Call Us:</strong>
                                <a href="tel:+919120670022">+91 91206 70022</a>
                            </span>
                        </div>

                        <div class="contact-item">
                            <i class="fas fa-envelope"></i>
                            <span>
                                <strong>Email Us:</strong>
                                <a href="mailto:info@glowiajewels.com">info@glowiajewels.com</a>
                            </span>
                        </div>

                        <div class="contact-item">
                            <i class="fas fa-globe"></i>
                            <span>
                                <strong>Website:</strong>
                                <a href="https://glowiajewels.com" target="_blank">glowiajewels.com</a>
                            </span>
                        </div>

                        <p class="support-time">
                            <i class="fas fa-clock me-1"></i>
                            Support available: Mon–Sat, 10 AM – 7 PM (IST)
                        </p>

                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

@endsection