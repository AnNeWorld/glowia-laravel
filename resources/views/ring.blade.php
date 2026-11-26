@extends('layout.app')
@section('content')


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Luxury Rings Collection</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Segoe UI', sans-serif;
        }

        body{
            background:#f8fafc;
            color:#111827;
        }

        /* HEADER */

        .header{
            background:linear-gradient(to right,#ffffff,#f1f5f9);
            padding:45px 20px;
            text-align:center;
            border-bottom:1px solid #e5e7eb;
        }

        .header h1{
            font-size:34px;
            margin-bottom:8px;
            font-weight:700;
        }

        .header p{
            color:#6b7280;
            font-size:15px;
        }

        /* FILTER */

        .filter-bar{
            display:flex;
            justify-content:center;
            flex-wrap:wrap;
            gap:12px;
            padding:25px 15px;
        }

        .filter-bar button{
            border:none;
            background:#fff;
            border:1px solid #e5e7eb;
            padding:10px 18px;
            border-radius:30px;
            cursor:pointer;
            transition:0.3s;
            font-size:14px;
            color:#374151;
        }

        .filter-bar button:hover{
            background:#111827;
            color:#fff;
        }

        /* CONTAINER */

        .container{
            width:100%;
            max-width:1300px;
            margin:auto;
            padding:20px;
        }

        /* GRID */

        .grid{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
            gap:25px;
        }

        /* CARD */

        .card{
            background:#fff;
            border-radius:22px;
            overflow:hidden;
            position:relative;
            transition:0.3s;
            box-shadow:0 10px 30px rgba(0,0,0,0.06);
            border:1px solid #eef2f7;
        }

        .card:hover{
            transform:translateY(-8px);
            box-shadow:0 18px 40px rgba(0,0,0,0.10);
        }

        /* IMAGE BOX */

        .image-box{
            width:100%;
            height:320px;
            background:#f3f4f6;
            display:flex;
            align-items:center;
            justify-content:center;
            overflow:hidden;
        }

        .image-box img{
            width:100%;
            height:100%;
            object-fit:contain;
            padding:15px;
            transition:0.4s;
        }

        .card:hover .image-box img{
            transform:scale(1.05);
        }

        /* BADGE */

        .badge{
            position:absolute;
            top:15px;
            left:15px;
            background:#111827;
            color:#fff;
            padding:6px 12px;
            border-radius:30px;
            font-size:11px;
            letter-spacing:1px;
            z-index:2;
        }

        /* BODY */

        .card-body{
            padding:22px;
            text-align:center;
        }

        .title{
            font-size:20px;
            font-weight:600;
            margin-bottom:10px;
        }

        .price{
            color:#16a34a;
            font-size:20px;
            font-weight:700;
            margin-bottom:18px;
        }

        /* BUTTONS */

        .btn-group{
            display:flex;
            justify-content:center;
            gap:12px;
        }

        .btn{
            padding:10px 18px;
            border-radius:10px;
            text-decoration:none;
            font-size:14px;
            transition:0.3s;
            font-weight:600;
        }

        .view{
            background:#111827;
            color:#fff;
        }

        .view:hover{
            background:#374151;
        }

        .cart{
            border:1px solid #d1d5db;
            background:#fff;
            color:#111827;
        }

        .cart:hover{
            background:#f3f4f6;
        }

        /* MOBILE */

        @media(max-width:768px){

            .header h1{
                font-size:28px;
            }

            .image-box{
                height:260px;
            }

        }

    </style>
</head>

<body>

    <!-- HEADER -->

    <div class="header">
        <h1>💎 Luxury Rings Collection</h1>
        <p>Premium Jewellery Crafted With Elegance</p>
    </div>

    <!-- FILTER -->

    <div class="filter-bar">
        <button>All</button>
        <button>Gold</button>
        <button>Diamond</button>
        <button>Silver</button>
        <button>Trending</button>
    </div>

    <!-- PRODUCTS -->

    <div class="container">

        <div class="grid">

            <!-- CARD 1 -->

            <div class="card">

                <span class="badge">NEW</span>

                <div class="image-box">
                    <img src="{{ asset('images/r6.jpg') }}" alt="Ring">
                </div>

                <div class="card-body">

                    <div class="title">Royal Silver Ring</div>

                    <div class="price">₹5,999</div>

                    <div class="btn-group">
                        <a href="#" class="btn view">View</a>
                        <a href="#" class="btn cart">Add Cart</a>
                    </div>

                </div>

            </div>

            <!-- CARD 2 -->

            <div class="card">

                <span class="badge">HOT</span>

                <div class="image-box">
                    <img src="{{ asset('images/r1.jpg') }}" alt="Ring">
                </div>

                <div class="card-body">

                    <div class="title">Diamond Shine Ring</div>

                    <div class="price">₹12,999</div>

                    <div class="btn-group">
                        <a href="#" class="btn view">View</a>
                        <a href="#" class="btn cart">Add Cart</a>
                    </div>

                </div>

            </div>

            <!-- CARD 3 -->

            <div class="card">

                <div class="image-box">
                    <img src="{{ asset('images/r2.jpg') }}" alt="Ring">
                </div>

                <div class="card-body">

                    <div class="title">Classic Silver Ring</div>

                    <div class="price">₹2,499</div>

                    <div class="btn-group">
                        <a href="#" class="btn view">View</a>
                        <a href="#" class="btn cart">Add Cart</a>
                    </div>

                </div>

            </div>

        </div>

    </div>

</body>
</html>
@endsection