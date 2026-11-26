@extends('layouts.admin') {{-- apke admin layout ka naam alag ho to yahan badal dena --}}

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Import Products from CSV</h4>
        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm">Back to Products</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('warning'))
        <div class="alert alert-warning">{{ session('warning') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card mb-3">
        <div class="card-body">
            <p class="mb-2">
                <strong>Pehle apni Excel file ko CSV format me save karein</strong> —
                Excel/Google Sheets dono me "File → Save As / Download → CSV (Comma delimited)"
                option hota hai. Koi extra software install nahi karna padega.
            </p>
            <p class="mb-2"><strong>Sheet ka pehla row column headers hona chahiye:</strong></p>
            <code>
                name, category, sku, barcode, brand, selling_price, cost_price, stock_qty,
                purity, hallmark, gold_weight, gold_rate, making_charge, making_charge_type,
                gst_percent, short_description, description, meta_title, meta_keywords, meta_description
            </code>
            <p class="mt-2 mb-0 text-muted">
                Sirf <strong>name</strong> zaroori hai, baaki sab optional hain.
                <strong>category</strong> column me category ka naam likhein (ID nahi chahiye).
                Images CSV se nahi aatin — import ke baad har product me edit se photo add karni hogi.
            </p>
        </div>
    </div>

    <form action="{{ route('products.import') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label class="form-label">CSV File</label>
            <input type="file" name="excel_file" class="form-control" accept=".csv,.txt" required>
        </div>
        <button type="submit" class="btn btn-primary">Upload &amp; Import</button>
    </form>
</div>
@endsection