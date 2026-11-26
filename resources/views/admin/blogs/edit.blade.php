@extends('admin.app')

@section('content')

<div class="container-fluid py-3">
    <h3 class="mb-3">Edit Blog</h3>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data" class="bg-white p-4 rounded shadow-sm">
        @csrf
        @method('PUT')
        @include('admin.blogs._form', ['blog' => $blog])
        <button type="submit" class="btn btn-dark mt-2">Update Blog</button>
        <a href="{{ route('admin.blogs.index') }}" class="btn btn-outline-secondary mt-2">Cancel</a>
    </form>
</div>

@endsection