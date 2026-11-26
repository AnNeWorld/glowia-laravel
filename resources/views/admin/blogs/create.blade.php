@extends('admin.app')

@section('content'))

<div class="container-fluid py-3">
    <h3 class="mb-3">Add New Blog</h3>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.blogs.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-4 rounded shadow-sm">
        @csrf
        @include('admin.blogs._form')
        <button type="submit" class="btn btn-dark mt-2">Publish Blog</button>
        <a href="{{ route('admin.blogs.index') }}" class="btn btn-outline-secondary mt-2">Cancel</a>
    </form>
</div>

@endsection