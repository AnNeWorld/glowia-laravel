@extends('layout.app')

@section('content')

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Font Awesome -->
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>

<style>

    *{
        box-sizing:border-box;
        margin:0;
        padding:0;
    }

    body{
        background:#f8f5ef;
        font-family:'Poppins', Arial, sans-serif;
    }

    /* ── BANNER ── */

    .earing-banner{
        background:linear-gradient(135deg,#f5ead8,#fdf3e3);
        padding:110px 0;
        text-align:center;
        position:relative;
        overflow:hidden;
    }

    .earing-banner::before{
        content:'';
        position:absolute;
        width:450px;
        height:450px;
        background:rgba(255,255,255,0.45);
        border-radius:50%;
        top:-180px;
        right:-100px;
    }

    .earing-banner::after{
        content:'';
        position:absolute;
        width:300px;
        height:300px;
        background:rgba(255,255,255,0.35);
        border-radius:50%;
        bottom:-120px;
        left:-80px;
    }

    .earing-banner .container{
        position:relative;
        z-index:2;
    }

    .earing-banner h1{
        font-size:58px;
        font-weight:700;
        margin-bottom:15px;
        letter-spacing:1px;
        color:#3f2d08;
    }

    .earing-banner p{
        font-size:20px;
        color:#7c6c4b;
    }

    /* ── SECTION ── */

    .earing-section{
        background:#f8f5ef;
        padding:80px 0;
    }

    /* ── CARD ── */

    .earing-card{
        background:#fff;
        border-radius:22px;
        overflow:hidden;
        box-shadow:0 8px 25px rgba(199,155,69,0.12);
        transition:0.4s;
        height:100%;
        border:1px solid #eee3c8;
    }

    .earing-card:hover{
        transform:translateY(-10px);
        box-shadow:0 15px 35px rgba(199,155,69,0.22);
    }

    /* ── IMAGE ── */

    .earing-img{
        overflow:hidden;
        width:100%;
        aspect-ratio:1 / 1;
        background:#fcfaf5;
        display:flex;
        align-items:center;
        justify-content:center;
    }

    .earing-img img{
        width:100%;
        height:100%;
        object-fit:contain;
        padding:14px;
        transition:transform 0.5s ease;
        display:block;
    }

    .earing-card:hover .earing-img img{
        transform:scale(1.07);
    }

    /* ── CONTENT ── */

    .earing-content{
        padding:24px;
    }

    .earing-content h4{
        font-size:20px;
        font-weight:700;
        margin-bottom:10px;
        color:#3f2d08;
        display:flex;
        align-items:center;
        gap:8px;
    }

    .earing-content h4 i{
        color:#c79b45;
        font-size:18px;
    }

    .earing-content p{
        color:#7c6c4b;
        line-height:1.8;
        margin-bottom:16px;
        font-size:14px;
    }

    .price{
        font-size:24px;
        font-weight:700;
        color:#573d0d;
        margin-bottom:18px;
    }

    /* ── BUTTON ── */

    .btn-gold{
        background:linear-gradient(to right,#c79639,#e7c56f);
        color:#fff;
        padding:11px 26px;
        border-radius:40px;
        text-decoration:none;
        display:inline-block;
        font-weight:600;
        font-size:14px;
        transition:0.3s;
        border:none;
    }

    .btn-gold:hover{
        background:linear-gradient(to right,#b5871f,#d4b05a);
        color:#fff;
        transform:translateY(-2px);
    }

    /* ── RESPONSIVE ── */

    @media(max-width:992px){

        .earing-banner h1{
            font-size:44px;
        }

    }

    @media(max-width:768px){

        .earing-banner{
            padding:70px 20px;
        }

        .earing-banner h1{
            font-size:32px;
        }

        .earing-banner p{
            font-size:15px;
        }

        .earing-section{
            padding:50px 0;
        }

        .earing-content h4{
            font-size:18px;
        }

        .price{
            font-size:20px;
        }

    }

    @media(max-width:480px){

        .earing-banner h1{
            font-size:26px;
        }

        .earing-content{
            padding:18px;
        }

    }

</style>

<!-- Banner -->

<section class="earing-banner">

    <div class="container">

        <h1>Elegant Earrings Collection</h1>

        <p>
            Discover Luxury Gold, Diamond &amp; Bridal Earrings
        </p>

    </div>

</section>

<!-- Product Section -->

<section class="earing-section">

    <div class="container">

        <div class="row g-4">

            <!-- Card 1 -->

            <div class="col-lg-4 col-md-6 col-12">

                <div class="earing-card">

                    <div class="earing-img">

                        <img src="{{ asset('images/er5.jpg') }}" alt="Silver Earrings">

                    </div>

                    <div class="earing-content">

                        <h4>
                            <i class="fa-solid fa-gem"></i>
                            Silver Earrings
                        </h4>

                        <p>
                            Premium handcrafted silver earrings with elegant traditional design.
                        </p>

                        <div class="price">
                            ₹24,999
                        </div>

                        <a href="#" class="btn-gold">
                            View Details
                        </a>

                    </div>

                </div>

            </div>

            <!-- Card 2 -->

            <div class="col-lg-4 col-md-6 col-12">

                <div class="earing-card">

                    <div class="earing-img">

                        <img src="{{ asset('images/e11.jpg') }}" alt="Diamond Earrings">

                    </div>

                    <div class="earing-content">

                        <h4>
                            <i class="fa-solid fa-ring"></i>
                            Diamond Earrings
                        </h4>

                        <p>
                            Elegant diamond earrings crafted with luxury finishing and shine.
                        </p>

                        <div class="price">
                            ₹48,999
                        </div>

                        <a href="#" class="btn-gold">
                            View Details
                        </a>

                    </div>

                </div>

            </div>

            <!-- Card 3 -->

            <div class="col-lg-4 col-md-6 col-12">

                <div class="earing-card">

                    <div class="earing-img">

                        <img src="{{ asset('images/e13.jpg') }}" alt="Bridal Earrings">

                    </div>

                    <div class="earing-content">

                        <h4>
                            <i class="fa-solid fa-crown"></i>
                            Bridal Earrings
                        </h4>

                        <p>
                            Royal bridal earrings specially designed for wedding collections.
                        </p>

                        <div class="price">
                            ₹65,999
                        </div>

                        <a href="#" class="btn-gold">
                            View Details
                        </a>

                    </div>

                </div>

            </div>

            <!-- Card 4 -->

            <div class="col-lg-4 col-md-6 col-12">

                <div class="earing-card">

                    <div class="earing-img">

                        <img src="{{ asset('images/e14.jpg') }}" alt="Party Wear Earrings">

                    </div>

                    <div class="earing-content">

                        <h4>
                            <i class="fa-solid fa-star"></i>
                            Party Wear
                        </h4>

                        <p>
                            Stylish party wear earrings with modern fashionable look.
                        </p>

                        <div class="price">
                            ₹19,999
                        </div>

                        <a href="#" class="btn-gold">
                            View Details
                        </a>

                    </div>

                </div>

            </div>

            <!-- Card 5 -->

            <div class="col-lg-4 col-md-6 col-12">

                <div class="earing-card">

                    <div class="earing-img">

                        <img src="{{ asset('images/e15.jpg') }}" alt="Daily Wear Earrings">

                    </div>

                    <div class="earing-content">

                        <h4>
                            <i class="fa-solid fa-heart"></i>
                            Daily Wear
                        </h4>

                        <p>
                            Lightweight earrings perfect for daily elegant styling.
                        </p>

                        <div class="price">
                            ₹12,999
                        </div>

                        <a href="#" class="btn-gold">
                            View Details
                        </a>

                    </div>

                </div>

            </div>

            <!-- Card 6 -->

            <div class="col-lg-4 col-md-6 col-12">

                <div class="earing-card">

                    <div class="earing-img">

                        <img src="{{ asset('images/e17.jpg') }}" alt="Designer Earrings">

                    </div>

                    <div class="earing-content">

                        <h4>
                            <i class="fa-solid fa-gift"></i>
                            Designer Earrings
                        </h4>

                        <p>
                            Unique designer earrings crafted for premium fashion lovers.
                        </p>

                        <div class="price">
                            ₹29,999
                        </div>

                        <a href="#" class="btn-gold">
                            View Details
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection