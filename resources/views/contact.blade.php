@extends('layout.app')

@section('content')

<!--<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">-->
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>

<style>

:root{
    --cream:#FAF6EC;
    --surface:#FFFFFF;
    --charcoal:#241C0F;
    --gold:#c9993e;
    --gold-light:#e8c97a;
    --gold-deep:#9a7228;
    --line:#e8d9bc;
    --ink:#3a2800;
    --ink-soft:#7a5c2e;
    --muted:#9a8060;
}

body{
    font-family:'Poppins', sans-serif;
    background:
        radial-gradient(circle at 10% 5%, rgba(201,153,62,0.08), transparent 40%),
        radial-gradient(circle at 95% 90%, rgba(201,153,62,0.06), transparent 45%),
        var(--cream);
}

.contact-eyebrow{
    font-family:'Poppins',sans-serif;
    font-size:11px;
    letter-spacing:.3em;
    text-transform:uppercase;
    color:var(--gold-deep);
    display:flex;
    align-items:center;
    gap:10px;
    margin-bottom:8px;
    font-weight:600;
}

.contact-eyebrow::before{
    content:"";
    width:24px;
    height:1px;
    background:var(--gold);
}

.contact-title{
    font-family:'Playfair Display', serif;
    font-size:38px;
    font-weight:700;
    color:var(--charcoal);
    margin-bottom:36px;
}

/* ---------- Brand / Info Card ---------- */

.brand-card{
    background:linear-gradient(160deg, var(--charcoal), #1c1608 65%);
    color:#F3ECDC;
    border-radius:20px;
    padding:34px;
    position:relative;
    overflow:hidden;
    margin-bottom:24px;
}

.brand-card::before{
    content:"";
    position:absolute;
    top:-40%;
    right:-20%;
    width:60%;
    height:180%;
    background:linear-gradient(75deg,transparent 40%,rgba(232,201,122,0.12) 50%,transparent 60%);
}

.brand-logo-row{
    display:flex;
    align-items:center;
    gap:14px;
    margin-bottom:22px;
    position:relative;
}

.brand-icon{
    width:52px; height:52px;
    background:linear-gradient(135deg, var(--gold-light), var(--gold));
    border-radius:50%;
    display:flex; align-items:center; justify-content:center;
    font-size:20px;
    color:#3a2800;
    flex-shrink:0;
}

.brand-name{
    font-family:'Playfair Display', serif;
    font-size:24px;
    font-weight:700;
    color:#fff;
    line-height:1.1;
}

.brand-tag{
    font-size:11px;
    letter-spacing:.15em;
    text-transform:uppercase;
    color:var(--gold-light);
    opacity:.8;
}

.info-row{
    display:flex;
    align-items:flex-start;
    gap:14px;
    margin-bottom:18px;
    position:relative;
}

.info-row:last-child{ margin-bottom:0; }

.info-icon{
    width:38px; height:38px;
    border-radius:10px;
    background:rgba(232,201,122,0.14);
    display:flex; align-items:center; justify-content:center;
    color:var(--gold-light);
    font-size:15px;
    flex-shrink:0;
}

.info-label{
    font-size:10.5px;
    letter-spacing:.14em;
    text-transform:uppercase;
    color:var(--gold-light);
    opacity:.75;
    margin-bottom:3px;
}

.info-value{
    font-size:14.5px;
    color:#F3ECDC;
    line-height:1.5;
}

.info-value a{
    color:#F3ECDC;
    text-decoration:none;
    font-weight:500;
    transition:color .2s ease;
}

.info-value a:hover{
    color:var(--gold-light);
}

.brand-card hr{
    border-color:rgba(232,201,122,0.18);
    margin:22px 0;
}

.hours-row{
    display:flex;
    justify-content:space-between;
    font-size:13px;
    color:#DCD2B8;
    padding:4px 0;
}

.hours-row span:last-child{ color:var(--gold-light); }

/* ---------- Map ---------- */

.map-card{
    border-radius:20px;
    overflow:hidden;
    border:1px solid var(--line);
    box-shadow:0 14px 40px -20px rgba(58,40,0,0.25);
    margin-bottom:24px;
}

.map-card iframe{
    width:100%;
    height:280px;
    border:0;
    display:block;
    filter:saturate(1.05);
}

.map-directions{
    background:var(--surface);
    padding:14px 20px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:10px;
    flex-wrap:wrap;
}

.map-directions span{
    font-size:12.5px;
    color:var(--ink-soft);
}

.map-directions a{
    font-size:12px;
    font-weight:600;
    letter-spacing:.06em;
    text-transform:uppercase;
    color:var(--gold-deep);
    text-decoration:none;
    display:flex;
    align-items:center;
    gap:6px;
}

.map-directions a:hover{ color:var(--gold); }

/* ---------- Form Card ---------- */

.card-box {
    background: var(--surface);
    border-radius: 20px;
    box-shadow: 0 4px 30px rgba(180,140,60,0.12);
    border-top: 4px solid var(--gold);
    padding: 2.5rem;
    height:100%;
}

.icon-circle {
    width: 60px; height: 60px;
    background: linear-gradient(135deg, #f5e6c8, var(--gold-light));
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 1rem;
    font-size: 24px;
    color:var(--ink);
}

.form-header h2 {
    font-family: 'Playfair Display', serif;
    color: var(--ink); font-size: 26px; margin-bottom: 4px;
}

.form-header p { color: var(--muted); font-size: 12px; letter-spacing: 1px; }

.sep { display: flex; align-items: center; gap: 8px; justify-content: center; margin: 1.5rem 0; }
.sep-line { width: 80px; height: 1px; background: linear-gradient(to right, transparent, var(--gold)); }
.sep-line.r { background: linear-gradient(to left, transparent, var(--gold)); }
.sep-dot { width: 6px; height: 6px; background: var(--gold); border-radius: 50%; }

label {
    font-size: 12px; font-weight: 500;
    letter-spacing: 1px; text-transform: uppercase;
    color: var(--ink-soft); margin-bottom: 5px; display: block;
}

.form-control, .form-select {
    border: 1.5px solid var(--line);
    border-radius: 8px;
    font-size: 14px; padding: 10px 14px; color: var(--ink);
    transition: border-color .25s, box-shadow .25s;
}

.form-control:focus, .form-select:focus {
    border-color: var(--gold);
    box-shadow: 0 0 0 3px rgba(201,153,62,.12);
    outline: none;
}

.form-control::placeholder { color: #c4ad8a; }

.btn-gold {
    background: linear-gradient(135deg, var(--gold), var(--gold-light), var(--gold));
    background-size: 200%;
    color: #fff; border: none; border-radius: 50px;
    padding: 13px 50px;
    font-size: 13px; font-weight: 500;
    letter-spacing: 2px; text-transform: uppercase;
    cursor: pointer; transition: all .4s;
}

.btn-gold:hover {
    background-position: right;
    box-shadow: 0 6px 20px rgba(201,153,62,.4);
    transform: translateY(-1px); color: #fff;
}

@media (max-width: 991px) {
    .brand-card, .map-card{ margin-bottom:20px; }
}

@media (max-width: 576px) {
    .btn-gold { width: 100%; }
    .contact-title{ font-size:30px; }
}

</style>

<div class="container py-5">

    <p class="contact-eyebrow">Glowia Jewels</p>
    <h1 class="contact-title">Get In Touch</h1>

    <div class="row g-4">

        <!-- LEFT: Brand info + Map -->
        <div class="col-lg-5">

            <div class="brand-card">

                <div class="brand-logo-row">
                    <div class="brand-icon">
                        <i class="fa-solid fa-gem"></i>
                    </div>
                    <div>
                        <div class="brand-name">Glowia Jewels</div>
                        <div class="brand-tag">Fine Jewellery House</div>
                    </div>
                </div>

                <div class="info-row">
                    <div class="info-icon">
                        <i class="fa-solid fa-location-dot"></i>
                    </div>
                    <div>
                        <div class="info-label">Visit Our Store</div>
                        <div class="info-value">
                            Tej Kumar Plaza, Hazratganj,<br>
                            Lucknow, Uttar Pradesh
                        </div>
                    </div>
                </div>

                <div class="info-row">
                    <div class="info-icon">
                        <i class="fa-solid fa-phone"></i>
                    </div>
                    <div>
                        <div class="info-label">Call Us</div>
                        <div class="info-value">
                            <a href="tel:+919120670022">+91 91206 70022</a>
                        </div>
                    </div>
                </div>

                <div class="info-row">
                    <div class="info-icon">
                        <i class="fa-solid fa-envelope"></i>
                    </div>
                    <div>
                        <div class="info-label">Email Us</div>
                        <div class="info-value">
                            <a href="mailto:info@glowiajewels.com">info@glowiajewels.com</a>
                        </div>
                    </div>
                </div>

                <hr>

                <div class="hours-row">
                    <span>Mon - Sat</span>
                    <span>10:00 AM - 8:00 PM</span>
                </div>
                <!--<div class="hours-row">-->
                <!--    <span>Sunday</span>-->
                <!--    <span>By Appointment</span>-->
                <!--</div>-->

            </div>

            <div class="map-card">
                <iframe
                    src="https://www.google.com/maps?q=Tej+Kumar+Plaza,+Hazratganj,+Lucknow,+Uttar+Pradesh&output=embed"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
                <div class="map-directions">
                    <span><i class="fa-solid fa-location-crosshairs"></i> Hazratganj, Lucknow</span>
                    <a href="https://www.google.com/maps/dir/?api=1&destination=Tej+Kumar+Plaza,+Hazratganj,+Lucknow,+Uttar+Pradesh"
                       target="_blank" rel="noopener">
                        Get Directions <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>

        </div>

        <!-- RIGHT: Inquiry Form -->
        <div class="col-lg-7">

            <div class="card-box">

                <div class="form-header text-center mb-2">
                    <div class="icon-circle">
                        <i class="fa-solid fa-gem"></i>
                    </div>
                    <h2>Jewellery Inquiry Form</h2>
                    <p>WE'D LOVE TO HELP YOU FIND YOUR PERFECT PIECE</p>
                </div>

                <div class="sep">
                    <div class="sep-line"></div>
                    <div class="sep-dot"></div>
                    <div class="sep-line r"></div>
                </div>

                @if(session('success'))
                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        Swal.fire({
                            background: '#fffaf2', color: '#3a2800',
                            confirmButtonColor: '#c9993e',
                            title: 'Inquiry Sent! 💍',
                            text: '{{ session('success') }}',
                            icon: 'success',
                            iconColor: '#c9993e',
                            confirmButtonText: 'Wonderful!',
                            footer: '<span style="color:#c4ad8a;font-size:11px;letter-spacing:2px">FINE JEWELLERY HOUSE</span>'
                        });
                    });
                </script>
                @endif

                <form action="{{ route('contact.store') }}" method="POST" id="inquiryForm">
                    @csrf
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label>Name</label>
                            <input type="text" name="name" id="f_name" class="form-control"
                                   placeholder="Enter your name" value="{{ old('name') }}">
                        </div>

                        <div class="col-md-6">
                            <label>Phone</label>
                            <input type="tel" name="phone" id="f_phone" class="form-control"
                                   placeholder="Enter phone number" value="{{ old('phone') }}">
                        </div>

                        <div class="col-md-6">
                            <label>Email</label>
                            <input type="email" name="email" id="f_email" class="form-control"
                                   placeholder="Enter email" value="{{ old('email') }}">
                        </div>

                        <div class="col-md-6">
                            <label>City</label>
                            <input type="text" name="city" id="f_city" class="form-control"
                                   placeholder="Enter city" value="{{ old('city') }}">
                        </div>

                        <div class="col-md-6">
                            <label>Jewellery Type</label>
                            <select name="jewellery_type" id="f_type" class="form-select">
                                <option value="">Select type</option>
                                <option {{ old('jewellery_type')=='Gold Jewellery'?'selected':'' }}>Gold Jewellery</option>
                                <option {{ old('jewellery_type')=='Diamond Jewellery'?'selected':'' }}>Diamond Jewellery</option>
                                <option {{ old('jewellery_type')=='Silver Jewellery'?'selected':'' }}>Silver Jewellery</option>
                                <option {{ old('jewellery_type')=='Bridal Jewellery'?'selected':'' }}>Bridal Jewellery</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label>Budget</label>
                            <select name="budget" id="f_budget" class="form-select">
                                <option value="">Select budget</option>
                                <option {{ old('budget')=='10K - 50K'?'selected':'' }}>10K - 50K</option>
                                <option {{ old('budget')=='50K - 1 Lakh'?'selected':'' }}>50K - 1 Lakh</option>
                                <option {{ old('budget')=='1 Lakh - 5 Lakh'?'selected':'' }}>1 Lakh - 5 Lakh</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label>Message</label>
                            <textarea name="message" id="f_msg" class="form-control"
                                      rows="4" placeholder="Write your message...">{{ old('message') }}</textarea>
                        </div>

                        <div class="col-12 text-center mt-2">
                            <button type="button" class="btn-gold" onclick="doSubmit()">
                                Submit Inquiry ✦
                            </button>
                        </div>

                    </div>
                </form>

            </div>

        </div>

    </div>

</div>

<script>
const sw = { background:'#fffaf2', color:'#3a2800', confirmButtonColor:'#c9993e' };

function doSubmit() {
    const name   = document.getElementById('f_name').value.trim();
    const phone  = document.getElementById('f_phone').value.trim();
    const email  = document.getElementById('f_email').value.trim();
    const city   = document.getElementById('f_city').value.trim();
    const type   = document.getElementById('f_type').value;
    const budget = document.getElementById('f_budget').value;
    const msg    = document.getElementById('f_msg').value.trim();

    if (!name || !phone || !email || !city || !type || !budget || !msg) {
        Swal.fire({ ...sw, title:'Oops!', text:'Please fill in all the fields.', icon:'warning', iconColor:'#c9993e', confirmButtonText:'Got it' });
        return;
    }

    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        Swal.fire({ ...sw, title:'Invalid Email', text:'Please enter a valid email address.', icon:'error', confirmButtonText:'Fix it' });
        return;
    }

    Swal.fire({
        ...sw,
        title: 'Submitting...',
        allowOutsideClick: false,
        didOpen: () => Swal.showLoading()
    });

    document.getElementById('inquiryForm').submit();
}
</script>

@endsection