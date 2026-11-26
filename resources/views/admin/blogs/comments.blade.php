@extends('admin.app')

@section('content')

@php
    $filterKeys = ['search', 'status', 'blog_id', 'date_from', 'date_to'];
    $hasFilters = collect(request()->only($filterKeys))->filter()->isNotEmpty();
@endphp

<style>
    .stat-card { border: 0; border-radius: 12px; box-shadow: 0 1px 4px rgba(0,0,0,.08); }
    .stat-icon { width: 44px; height: 44px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 18px; }
    .filter-card { border: 0; border-radius: 12px; box-shadow: 0 1px 4px rgba(0,0,0,.08); }
    .filter-card label { font-size: 12px; font-weight: 600; color: #6c757d; margin-bottom: 4px; }
    .comment-table th { font-size: 12px; text-transform: uppercase; letter-spacing: .4px; color: #6c757d; white-space: nowrap; }
    .comment-table td { vertical-align: middle; }
    .chip { display: inline-flex; align-items: center; gap: 6px; background: #f1f3f5; border-radius: 20px; padding: 3px 10px; font-size: 12px; }
    .chip a { color: #868e96; text-decoration: none; }
    .chip a:hover { color: #dc3545; }
</style>

<div class="container-fluid py-3">

    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h3 class="mb-0">Blog Comments</h3>
            <small class="text-muted">Comments moderate karo</small>
        </div>
        <a href="{{ route('admin.blogs.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Back to Blogs
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Stats --}}
    <div class="row g-3 mb-3">
        <div class="col-6 col-lg-3">
            <a href="{{ route('admin.blogs.comments') }}" class="text-decoration-none">
                <div class="card stat-card"><div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary"><i class="far fa-comments"></i></div>
                    <div><div class="text-muted small">Total</div><div class="h5 mb-0 text-dark">{{ number_format($stats['total']) }}</div></div>
                </div></div>
            </a>
        </div>
        <div class="col-6 col-lg-3">
            <a href="{{ route('admin.blogs.comments', ['status' => 'pending']) }}" class="text-decoration-none">
                <div class="card stat-card"><div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-warning bg-opacity-10 text-warning"><i class="far fa-clock"></i></div>
                    <div><div class="text-muted small">Pending</div><div class="h5 mb-0 text-dark">{{ number_format($stats['pending']) }}</div></div>
                </div></div>
            </a>
        </div>
        <div class="col-6 col-lg-3">
            <a href="{{ route('admin.blogs.comments', ['status' => 'approved']) }}" class="text-decoration-none">
                <div class="card stat-card"><div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-success bg-opacity-10 text-success"><i class="fas fa-check-circle"></i></div>
                    <div><div class="text-muted small">Approved</div><div class="h5 mb-0 text-dark">{{ number_format($stats['approved']) }}</div></div>
                </div></div>
            </a>
        </div>
        <div class="col-6 col-lg-3">
            <a href="{{ route('admin.blogs.comments', ['status' => 'rejected']) }}" class="text-decoration-none">
                <div class="card stat-card"><div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-danger bg-opacity-10 text-danger"><i class="fas fa-ban"></i></div>
                    <div><div class="text-muted small">Rejected</div><div class="h5 mb-0 text-dark">{{ number_format($stats['rejected']) }}</div></div>
                </div></div>
            </a>
        </div>
    </div>

    {{-- Filters --}}
    <div class="card filter-card mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.blogs.comments') }}" id="filterForm">
                <div class="row g-3 align-items-end">

                    <div class="col-12 col-md-6 col-lg-4">
                        <label>Search</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                            <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                                   placeholder="Name, email ya comment...">
                        </div>
                    </div>

                    <div class="col-6 col-md-3 col-lg-2">
                        <label>Status</label>
                        <select name="status" class="form-select auto-submit">
                            <option value="">All</option>
                            <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                            <option value="approved" @selected(request('status') === 'approved')>Approved</option>
                            <option value="rejected" @selected(request('status') === 'rejected')>Rejected</option>
                        </select>
                    </div>

                    <div class="col-6 col-md-3 col-lg-3">
                        <label>Blog</label>
                        <select name="blog_id" class="form-select auto-submit">
                            <option value="">All Blogs</option>
                            @foreach($blogs as $b)
                                <option value="{{ $b->id }}" @selected((string) request('blog_id') === (string) $b->id)>{{ Str::limit($b->title, 35) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-6 col-md-3 col-lg-3">
                        <label>Sort By</label>
                        <select name="sort" class="form-select auto-submit">
                            <option value="">Newest First</option>
                            <option value="oldest" @selected(request('sort') === 'oldest')>Oldest First</option>
                            <option value="name_asc" @selected(request('sort') === 'name_asc')>Name A → Z</option>
                            <option value="name_desc" @selected(request('sort') === 'name_desc')>Name Z → A</option>
                        </select>
                    </div>

                    <div class="col-6 col-md-3 col-lg-2">
                        <label>From Date</label>
                        <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control auto-submit">
                    </div>

                    <div class="col-6 col-md-3 col-lg-2">
                        <label>To Date</label>
                        <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control auto-submit">
                    </div>

                    <div class="col-6 col-md-3 col-lg-2">
                        <label>Per Page</label>
                        <select name="per_page" class="form-select auto-submit">
                            @foreach([15, 25, 50, 100] as $n)
                                <option value="{{ $n }}" @selected((int) request('per_page', 15) === $n)>{{ $n }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-md-6 col-lg-6 d-flex gap-2 justify-content-lg-end">
                        <button type="submit" class="btn btn-dark"><i class="fas fa-filter"></i> Apply</button>
                        <a href="{{ route('admin.blogs.comments') }}" class="btn btn-outline-secondary"><i class="fas fa-undo"></i> Reset</a>
                    </div>
                </div>
            </form>

            {{-- Active filter chips --}}
            @if($hasFilters)
                <div class="d-flex flex-wrap align-items-center gap-2 mt-3 pt-3 border-top">
                    <small class="text-muted">Active filters:</small>
                    @foreach(['search' => 'Search', 'status' => 'Status', 'blog_id' => 'Blog', 'date_from' => 'From', 'date_to' => 'To'] as $key => $label)
                        @if(request()->filled($key))
                            <span class="chip">
                                {{ $label }}:
                                <strong>
                                    @if($key === 'blog_id')
                                        {{ Str::limit(optional($blogs->firstWhere('id', request('blog_id')))->title ?? '#' . request('blog_id'), 25) }}
                                    @else
                                        {{ ucfirst(request($key)) }}
                                    @endif
                                </strong>
                                <a href="{{ request()->fullUrlWithQuery([$key => null, 'page' => null]) }}" title="Remove"><i class="fas fa-times"></i></a>
                            </span>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    {{-- Table --}}
    <div class="card filter-card">
        <div class="d-flex justify-content-between align-items-center px-3 pt-3">
            <small class="text-muted">
                Showing <strong>{{ $comments->firstItem() ?? 0 }}</strong> – <strong>{{ $comments->lastItem() ?? 0 }}</strong>
                of <strong>{{ $comments->total() }}</strong> comments
            </small>
        </div>

        <div class="table-responsive">
            <table class="table table-hover comment-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Blog</th>
                        <th>Name / Email</th>
                        <th>Comment</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($comments as $comment)
                        <tr>
                            <td>
                                @if($comment->blog)
                                    <a href="{{ route('blog.show', $comment->blog->slug) }}" target="_blank">
                                        {{ Str::limit($comment->blog->title, 30) }}
                                    </a>
                                @else
                                    <span class="text-muted">Deleted</span>
                                @endif
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $comment->name }}</div>
                                <small class="text-muted">{{ $comment->email }}</small>
                            </td>
                            <td title="{{ $comment->comment }}">{{ Str::limit($comment->comment, 80) }}</td>
                            <td>
                                <span class="badge {{ $comment->status === 'approved' ? 'bg-success' : ($comment->status === 'rejected' ? 'bg-danger' : 'bg-warning text-dark') }}">
                                    {{ ucfirst($comment->status) }}
                                </span>
                            </td>
                            <td class="text-nowrap">{{ $comment->created_at->format('d M Y') }}</td>
                            <td class="text-end text-nowrap">
                                @if($comment->status !== 'approved')
                                    <a href="{{ route('admin.blogs.comments.approve', $comment->id) }}" class="btn btn-sm btn-outline-success" title="Approve"><i class="fas fa-check"></i></a>
                                @endif
                                @if($comment->status !== 'rejected')
                                    <a href="{{ route('admin.blogs.comments.reject', $comment->id) }}" class="btn btn-sm btn-outline-warning" title="Reject"><i class="fas fa-ban"></i></a>
                                @endif
                                <form action="{{ route('admin.blogs.comments.destroy', $comment->id) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Delete this comment?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">
                                <i class="far fa-comment-dots fa-2x mb-2 d-block"></i>
                                Koi comment nahi mila.
                                @if($hasFilters)
                                    <div><a href="{{ route('admin.blogs.comments') }}" class="small">Filters reset karo</a></div>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $comments->links() }}</div>
</div>

<script>
    document.querySelectorAll('#filterForm .auto-submit').forEach(function (el) {
        el.addEventListener('change', function () {
            document.getElementById('filterForm').submit();
        });
    });
</script>

@endsection