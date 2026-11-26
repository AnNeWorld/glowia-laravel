@extends('layout.app')
@section('content')


    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            background: #f8f6f2;
            font-family: 'Segoe UI', system-ui, -apple-system, Roboto, sans-serif;
            color: #1e1e2a;
        }
        .blog-detail-hero {
            border-radius: 24px;
            overflow: hidden;
            height: 380px;
            margin-bottom: 2rem;
            box-shadow: 0 12px 30px rgba(0,0,0,0.08);
        }
        .blog-detail-hero img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .blog-badge {
            display: inline-block;
            background: #1e1e2a;
            color: #f1ede4;
            padding: 4px 14px;
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
            border-radius: 30px;
            margin-bottom: 1rem;
        }
        .blog-detail-title {
            font-size: 2.1rem;
            font-weight: 700;
            line-height: 1.35;
            margin-bottom: 1rem;
        }
        .blog-detail-meta {
            display: flex;
            gap: 18px;
            flex-wrap: wrap;
            font-size: 0.85rem;
            color: #887e6d;
            margin-bottom: 1.8rem;
        }
        .blog-detail-content {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 8px 25px rgba(0,0,0,0.04);
            font-size: 1rem;
            line-height: 1.85;
            color: #333340;
            margin-bottom: 2rem;
        }
        .blog-detail-content p { margin-bottom: 1.2rem; }

        .sidebar-widget {
            background: white;
            border-radius: 20px;
            padding: 1.5rem;
            box-shadow: 0 8px 25px rgba(0,0,0,0.04);
            margin-bottom: 1.8rem;
        }
        .sidebar-title {
            font-size: 1rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 1.2rem;
            border-bottom: 2px solid #f1ede4;
            padding-bottom: 0.5rem;
        }
        .popular-post-item {
            display: flex;
            gap: 12px;
            margin-bottom: 1rem;
            align-items: center;
            text-decoration: none;
        }
        .popular-post-item:last-child { margin-bottom: 0; }
        .popular-post-img {
            width: 60px;
            height: 60px;
            border-radius: 10px;
            object-fit: cover;
            flex-shrink: 0;
        }
        .popular-post-info h4 {
            font-size: 0.85rem;
            font-weight: 600;
            color: #1e1e2a;
            margin-bottom: 2px;
            line-height: 1.3;
        }
        .popular-post-info span { font-size: 0.72rem; color: #887e6d; }

        /* Related posts */
        .related-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(0,0,0,0.04);
            text-decoration: none;
            display: block;
            color: inherit;
        }
        .related-card img { width: 100%; height: 150px; object-fit: cover; }
        .related-card .p { padding: 1rem; }
        .related-card h5 { font-size: 0.95rem; font-weight: 700; margin-bottom: 0; color: #1e1e2a; }

        /* Comments */
        .comment-box {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 8px 25px rgba(0,0,0,0.04);
        }
        .comment-item {
            border-bottom: 1px solid #f1ede4;
            padding: 1rem 0;
        }
        .comment-item:last-child { border-bottom: none; }
        .comment-item h5 { font-size: 0.9rem; font-weight: 700; margin-bottom: 2px; }
        .comment-item span { font-size: 0.75rem; color: #887e6d; }
        .comment-item p { font-size: 0.88rem; color: #444; margin-top: 6px; margin-bottom: 0; }

        .btn-gold-solid {
            background: #c5a267;
            color: white;
            font-weight: 700;
            font-size: 0.85rem;
            text-transform: uppercase;
            padding: 10px 28px;
            border-radius: 50px;
            border: none;
        }
        .btn-gold-solid:hover { background: #a8895a; color: white; }
    </style>

<div class="container py-4">

    <a href="{{ route('blogs') }}" class="text-decoration-none" style="color:#887e6d; font-size:0.85rem;">
        <i class="fas fa-arrow-left me-1"></i> Back to Blog
    </a>

    <div class="row mt-3">
        <div class="col-lg-8">

            <span class="blog-badge">{{ $blog->category }}</span>
            <h1 class="blog-detail-title">{{ $blog->title }}</h1>

            <div class="blog-detail-meta">
                <span><i class="far fa-calendar-alt me-1"></i> {{ $blog->created_at->format('M d, Y') }}</span>
                <span><i class="far fa-clock me-1"></i> {{ $blog->read_time }} min read</span>
                <span><i class="far fa-eye me-1"></i> {{ number_format($blog->views) }} views</span>
            </div>

            <div class="blog-detail-hero">
                <img src="{{ $blog->image ? asset('storage/' . $blog->image) : asset('images/blog-placeholder.jpg') }}" alt="{{ $blog->title }}">
            </div>

            <div class="blog-detail-content">
                {!! nl2br(e($blog->content)) !!}
            </div>

            {{-- Comments --}}
            <div class="comment-box mb-4">
                <h3 class="sidebar-title">Comments ({{ $blog->approvedComments->count() }})</h3>

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @forelse($blog->approvedComments as $comment)
                    <div class="comment-item">
                        <h5>{{ $comment->name }}</h5>
                        <span>{{ $comment->created_at->diffForHumans() }}</span>
                        <p>{{ $comment->comment }}</p>
                    </div>
                @empty
                    <p class="text-muted" style="font-size:0.9rem;">Sabse pehle comment karo!</p>
                @endforelse

                <hr class="my-4">

                <h4 class="sidebar-title" style="border:none;">Leave a Comment</h4>
                <form action="{{ route('blog.comment.store', $blog->id) }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <input type="text" name="name" class="form-control" placeholder="Your Name" required value="{{ old('name') }}">
                        </div>
                        <div class="col-md-6">
                            <input type="email" name="email" class="form-control" placeholder="Your Email" required value="{{ old('email') }}">
                        </div>
                        <div class="col-12">
                            <textarea name="comment" rows="4" class="form-control" placeholder="Write your comment..." required>{{ old('comment') }}</textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn-gold-solid">Post Comment</button>
                        </div>
                    </div>
                </form>
            </div>

            {{-- Related posts --}}
            @if($relatedBlogs->count())
                <h3 class="sidebar-title" style="border:none;">Related Posts</h3>
                <div class="row">
                    @foreach($relatedBlogs as $related)
                        <div class="col-md-4 mb-3">
                            <a href="{{ route('blog.show', $related->slug) }}" class="related-card">
                                <img src="{{ $related->image ? asset('storage/' . $related->image) : asset('images/blog-placeholder.jpg') }}" alt="{{ $related->title }}">
                                <div class="p">
                                    <h5>{{ Str::limit($related->title, 45) }}</h5>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif

        </div>

        {{-- Sidebar --}}
        <div class="col-lg-4">
            <div class="sidebar-widget">
                <h3 class="sidebar-title">Popular Posts</h3>
                @foreach($popularPosts as $post)
                    <a href="{{ route('blog.show', $post->slug) }}" class="popular-post-item">
                        <img src="{{ $post->image ? asset('storage/' . $post->image) : asset('images/blog-placeholder.jpg') }}" class="popular-post-img" alt="Post">
                        <div class="popular-post-info">
                            <h4>{{ Str::limit($post->title, 45) }}</h4>
                            <span>{{ $post->created_at->format('M d, Y') }}</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>


@endsection