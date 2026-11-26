@extends('layout.app')
@section('content')


    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body { background: #f8f6f2; font-family: 'Segoe UI', system-ui, -apple-system, Roboto, sans-serif; color: #1e1e2a; }
        .blog-hero {
            position: relative;
            background: linear-gradient(rgba(0,0,0,0.35), rgba(0,0,0,0.35)), url('https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
            border-radius: 28px; padding: 4rem 2rem; color: white; margin-bottom: 2.5rem; box-shadow: 0 12px 30px rgba(0,0,0,0.08);
        }
        .blog-hero span.sub-title { font-size: 0.85rem; letter-spacing: 2px; text-transform: uppercase; color: #e9dbc3; font-weight: 600; }
        .blog-hero h1 { font-size: 2.6rem; font-weight: 700; margin-top: 0.5rem; margin-bottom: 1rem; color: white; }
        .blog-hero p { color: #f1ede4; max-width: 600px; font-size: 1rem; margin-bottom: 0; }
        .filter-tabs { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 2rem; align-items: center; justify-content: space-between; }
        .filter-group { display: flex; gap: 8px; flex-wrap: wrap; }
        .filter-btn { background: #f1ede4; border: none; padding: 8px 18px; border-radius: 50px; font-size: 0.85rem; font-weight: 600; color: #4a453b; transition: all 0.2s ease; text-decoration:none; }
        .filter-btn.active, .filter-btn:hover { background: #c5a267; color: white; }
        .search-box { position: relative; min-width: 260px; }
        .search-box input { width: 100%; padding: 8px 16px 8px 38px; border-radius: 50px; border: 1px solid #e0d5c1; background: white; font-size: 0.85rem; outline: none; }
        .search-box i { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #887e6d; font-size: 0.85rem; }
        .blog-card { background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 8px 25px rgba(0,0,0,0.04); border: none; margin-bottom: 1.8rem; transition: transform 0.2s ease, box-shadow 0.2s ease; display: flex; flex-direction: column; height: 100%; }
        .blog-card:hover { transform: translateY(-4px); box-shadow: 0 12px 30px rgba(0,0,0,0.08); }
        .blog-img-wrap { position: relative; overflow: hidden; height: 220px; }
        .blog-img-wrap img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.4s ease; }
        .blog-card:hover .blog-img-wrap img { transform: scale(1.03); }
        .blog-badge { position: absolute; top: 14px; left: 14px; background: rgba(30, 30, 42, 0.85); color: #f1ede4; padding: 4px 12px; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 1px; font-weight: 600; border-radius: 30px; backdrop-filter: blur(4px); }
        .blog-content { padding: 1.5rem; display: flex; flex-direction: column; flex-grow: 1; }
        .blog-meta { display: flex; justify-content: space-between; font-size: 0.78rem; color: #887e6d; margin-bottom: 0.6rem; }
        .blog-title { font-size: 1.25rem; font-weight: 700; color: #1e1e2a; margin-bottom: 0.6rem; line-height: 1.4; }
        .blog-title a { text-decoration: none; color: inherit; }
        .blog-title a:hover { color: #c5a267; }
        .blog-desc { font-size: 0.9rem; color: #555562; line-height: 1.5; margin-bottom: 1.2rem; flex-grow: 1; }
        .read-more { text-decoration: none; font-size: 0.85rem; font-weight: 700; color: #1e1e2a; display: inline-flex; align-items: center; gap: 6px; text-transform: uppercase; letter-spacing: 0.5px; margin-top: auto; }
        .read-more:hover { color: #c5a267; }
        .sidebar-widget { background: white; border-radius: 20px; padding: 1.5rem; box-shadow: 0 8px 25px rgba(0,0,0,0.04); margin-bottom: 1.8rem; }
        .sidebar-title { font-size: 1rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 1.2rem; color: #1e1e2a; border-bottom: 2px solid #f1ede4; padding-bottom: 0.5rem; }
        .category-list { list-style: none; padding: 0; margin: 0; }
        .category-list li { margin-bottom: 0.6rem; }
        .category-list li a { display: flex; justify-content: space-between; align-items: center; text-decoration: none; font-size: 0.88rem; color: #4a453b; padding: 6px 10px; border-radius: 8px; transition: background 0.2s; }
        .category-list li a:hover { background: #f8f6f2; color: #c5a267; }
        .category-list li span { font-size: 0.75rem; background: #f1ede4; padding: 2px 8px; border-radius: 10px; color: #756a58; }
        .popular-post-item { display: flex; gap: 12px; margin-bottom: 1rem; align-items: center; text-decoration: none; }
        .popular-post-item:last-child { margin-bottom: 0; }
        .popular-post-img { width: 60px; height: 60px; border-radius: 10px; object-fit: cover; flex-shrink: 0; }
        .popular-post-info h4 { font-size: 0.85rem; font-weight: 600; color: #1e1e2a; margin-bottom: 2px; line-height: 1.3; }
        .popular-post-info h4:hover { color: #c5a267; }
        .popular-post-info span { font-size: 0.72rem; color: #887e6d; }
        @media (max-width: 992px) { .blog-hero { padding: 3rem 1.5rem; } .blog-hero h1 { font-size: 2rem; } }
    </style>

<div class="container py-4">
    <div class="blog-hero">
        <span class="sub-title">Our Blog</span>
        <h1>Stories That Sparkle,<br>Just Like You</h1>
        <p>Explore the latest trends, timeless tips and inspiring stories from the world of fine jewelry.</p>
    </div>

    <div class="filter-tabs">
        <div class="filter-group">
            <a href="{{ route('blogs') }}" class="filter-btn {{ !request('category') ? 'active' : '' }}">All Posts</a>
            @foreach($categories as $cat => $count)
                <a href="{{ route('blogs', ['category' => $cat]) }}" class="filter-btn {{ request('category') == $cat ? 'active' : '' }}">{{ $cat }}</a>
            @endforeach
        </div>
        <form action="{{ route('blogs') }}" method="GET" class="search-box">
            <i class="fas fa-search"></i>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search articles...">
        </form>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="row">
                @forelse($blogs as $blog)
                    <div class="col-md-6 mb-4">
                        <div class="card blog-card">
                            <div class="blog-img-wrap">
                                <span class="blog-badge">{{ $blog->category }}</span>
                                <img src="{{ $blog->image ? asset('storage/' . $blog->image) : asset('images/blog-placeholder.jpg') }}" alt="{{ $blog->title }}">
                            </div>
                            <div class="blog-content">
                                <div class="blog-meta">
                                    <span><i class="far fa-calendar-alt me-1"></i> {{ $blog->created_at->format('M d, Y') }}</span>
                                    <span><i class="far fa-clock me-1"></i> {{ $blog->read_time }} min read</span>
                                </div>
                                <h2 class="blog-title"><a href="{{ route('blog.show', $blog->slug) }}">{{ $blog->title }}</a></h2>
                                <p class="blog-desc">{{ $blog->excerpt ?? Str::limit(strip_tags($blog->content), 110) }}</p>
                                <a href="{{ route('blog.show', $blog->slug) }}" class="read-more">Read More <i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <p class="text-muted">Abhi koi blog post nahi hai.</p>
                    </div>
                @endforelse
            </div>

            <div class="d-flex justify-content-center mt-2 mb-4">
                {{ $blogs->links() }}
            </div>
        </div>

        <div class="col-lg-4">
            <div class="sidebar-widget">
                <h3 class="sidebar-title">Categories</h3>
                <ul class="category-list">
                    <li><a href="{{ route('blogs') }}">All Posts <span>{{ $categories->sum() }}</span></a></li>
                    @foreach($categories as $cat => $count)
                        <li><a href="{{ route('blogs', ['category' => $cat]) }}">{{ $cat }} <span>{{ $count }}</span></a></li>
                    @endforeach
                </ul>
            </div>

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