@extends('layout.app')

@section('content')

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>

<style>
    .collection-banner{
        background:#111;
        color:#fff;
        padding:80px 0;
        text-align:center;
    }

    .collection-banner h1{
        font-size:48px;
        font-weight:700;
    }

    .collection-card{
        background:#fff;
        border-radius:15px;
        overflow:hidden;
        box-shadow:0 0 15px rgba(0,0,0,0.08);
        transition:0.3s;
        height:100%;
    }

    .collection-card:hover{
        transform:translateY(-5px);
    }

    .collection-card img{
        width:100%;
        height:280px;
        object-fit:cover;
    }

    .collection-content{
        padding:20px;
    }

    .collection-content h4{
        font-size:22px;
        margin-bottom:10px;
    }

    .collection-content p{
        color:#666;
        margin-bottom:15px;
        min-height:48px;
    }

    .btn-gold{
        background:#caa45f;
        color:#fff;
        padding:10px 25px;
        border:none;
        border-radius:30px;
        text-decoration:none;
        display:inline-block;
    }

    .btn-gold:hover{
        background:#b58d45;
        color:#fff;
    }

    .no-collection{
        text-align:center;
        padding:60px 0;
        color:#888;
        font-size:20px;
    }
</style>

<!-- Banner -->
<section class="collection-banner">
    <div class="container">
        <h1>Our Jewellery Collection</h1>
        <p>Explore Exclusive Gold, Diamond &amp; Bridal Collections</p>
    </div>
</section>

<!-- Collection Section -->
<section class="py-5 bg-light">
    <div class="container">

        @if($collections->count())
            <div class="row g-4">
                @foreach($collections as $collection)
                    <div class="col-lg-4 col-md-6">
                        <div class="collection-card">

                            <img src="{{ $collection->image ? asset('storage/'.$collection->image) : asset('images/default.jpg') }}"
                                 alt="{{ $collection->title }}">

                            <div class="collection-content">
                                <h4>
                                    @if($collection->icon)
                                        <i class="{{ $collection->icon }}"></i>
                                    @endif
                                    {{ $collection->title }}
                                </h4>

                                <p>{{ $collection->description }}</p>

                                <a href="#" class="btn-gold">
                                    View Collection
                                </a>
                            </div>

                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="no-collection">
                No collections available right now.
            </div>
        @endif

    </div>
</section>

@endsection