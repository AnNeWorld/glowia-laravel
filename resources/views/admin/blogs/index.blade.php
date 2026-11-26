@extends('admin.app')
@section('content')

    @php
        $hasFilters = request()->hasAny(['search', 'category', 'status', 'date_from', 'date_to'])
                      && collect(request()->only(['search', 'category', 'status', 'date_from', 'date_to']))->filter()->isNotEmpty();
    @endphp

    <style>
        .stat-card { border: 0; border-radius: 12px; box-shadow: 0 1px 4px rgba(0,0,0,.08); }
        .stat-icon { width: 44px; height: 44px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 18px; }
        .filter-card { border: 0; border-radius: 12px; box-shadow: 0 1px 4px rgba(0,0,0,.08); }
        .filter-card label { font-size: 12px; font-weight: 600; color: #6c757d; margin-bottom: 4px; }
        .blog-table th { font-size: 12px; text-transform: uppercase; letter-spacing: .4px; color: #6c757d; white-space: nowrap; }
        .blog-table td { vertical-align: middle; }
        .chip { display: inline-flex; align-items: center; gap: 6px; background: #f1f3f5; border-radius: 20px; padding: 3px 10px; font-size: 12px; }
        .chip a { color: #868e96; text-decoration: none; }
        .chip a:hover { color: #dc3545; }
    </style>

    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h3 class="mb-0">Blogs</h3>
            <small class="text-muted">Saare blogs manage karo</small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.blogs.comments') }}" class="btn btn-outline-secondary btn-sm">
                <i class="far fa-comments"></i> Manage Comments
            </a>
            <a href="{{ route('admin.blogs.create') }}" class="btn btn-dark btn-sm">
                <i class="fas fa-plus"></i> Add New Blog
            </a>
        </div>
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
            <a href="{{ route('admin.blogs.index') }}" class="text-decoration-none">
                <div class="card stat-card"><div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary"><i class="fas fa-newspaper"></i></div>
                    <div><div class="text-muted small">Total Blogs</div><div class="h5 mb-0 text-dark">{{ number_format($stats['total']) }}</div></div>
                </div></div>
            </a>
        </div>
        <div class="col-6 col-lg-3">
            <a href="{{ route('admin.blogs.index', ['status' => 'published']) }}" class="text-decoration-none">
                <div class="card stat-card"><div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-success bg-opacity-10 text-success"><i class="fas fa-check-circle"></i></div>
                    <div><div class="text-muted small">Published</div><div class="h5 mb-0 text-dark">{{ number_format($stats['published']) }}</div></div>
                </div></div>
            </a>
        </div>
        <div class="col-6 col-lg-3">
            <a href="{{ route('admin.blogs.index', ['status' => 'draft']) }}" class="text-decoration-none">
                <div class="card stat-card"><div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-secondary bg-opacity-10 text-secondary"><i class="fas fa-pencil-alt"></i></div>
                    <div><div class="text-muted small">Drafts</div><div class="h5 mb-0 text-dark">{{ number_format($stats['draft']) }}</div></div>
                </div></div>
            </a>
        </div>
        <div class="col-6 col-lg-3">
            <a href="{{ route('admin.blogs.index', ['sort' => 'views_desc']) }}" class="text-decoration-none">
                <div class="card stat-card"><div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-warning bg-opacity-10 text-warning"><i class="fas fa-eye"></i></div>
                    <div><div class="text-muted small">Total Views</div><div class="h5 mb-0 text-dark">{{ number_format($stats['views']) }}</div></div>
                </div></div>
            </a>
        </div>
    </div>

    {{-- Filters --}}
    <div class="card filter-card mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.blogs.index') }}" id="filterForm">
                <div class="row g-3 align-items-end">

                    <div class="col-12 col-md-6 col-lg-4">
                        <label>Search</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                            <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                                   placeholder="Title, excerpt ya category...">
                        </div>
                    </div>

                    <div class="col-6 col-md-3 col-lg-2">
                        <label>Category</label>
                        <select name="category" class="form-select auto-submit">
                            <option value="">All</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat }}" @selected(request('category') === $cat)>{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-6 col-md-3 col-lg-2">
                        <label>Status</label>
                        <select name="status" class="form-select auto-submit">
                            <option value="">All</option>
                            <option value="published" @selected(request('status') === 'published')>Published</option>
                            <option value="draft" @selected(request('status') === 'draft')>Draft</option>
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

                    <div class="col-6 col-md-3 col-lg-3">
                        <label>Sort By</label>
                        <select name="sort" class="form-select auto-submit">
                            <option value="">Newest First</option>
                            <option value="oldest" @selected(request('sort') === 'oldest')>Oldest First</option>
                            <option value="views_desc" @selected(request('sort') === 'views_desc')>Most Viewed</option>
                            <option value="views_asc" @selected(request('sort') === 'views_asc')>Least Viewed</option>
                            <option value="title_asc" @selected(request('sort') === 'title_asc')>Title A → Z</option>
                            <option value="title_desc" @selected(request('sort') === 'title_desc')>Title Z → A</option>
                        </select>
                    </div>

                    <div class="col-6 col-md-3 col-lg-2">
                        <label>Per Page</label>
                        <select name="per_page" class="form-select auto-submit">
                            @foreach([10, 25, 50, 100] as $n)
                                <option value="{{ $n }}" @selected((int) request('per_page', 10) === $n)>{{ $n }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-md-6 col-lg-7 d-flex gap-2 justify-content-lg-end">
                        <button type="submit" class="btn btn-dark"><i class="fas fa-filter"></i> Apply</button>
                        <a href="{{ route('admin.blogs.index') }}" class="btn btn-outline-secondary"><i class="fas fa-undo"></i> Reset</a>
                    </div>
                </div>
            </form>

            {{-- Active filter chips --}}
            @if($hasFilters)
                <div class="d-flex flex-wrap align-items-center gap-2 mt-3 pt-3 border-top">
                    <small class="text-muted">Active filters:</small>
                    @foreach(['search' => 'Search', 'category' => 'Category', 'status' => 'Status', 'date_from' => 'From', 'date_to' => 'To'] as $key => $label)
                        @if(request()->filled($key))
                            <span class="chip">
                                {{ $label }}: <strong>{{ ucfirst(request($key)) }}</strong>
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
                Showing <strong>{{ $blogs->firstItem() ?? 0 }}</strong> – <strong>{{ $blogs->lastItem() ?? 0 }}</strong>
                of <strong>{{ $blogs->total() }}</strong> blogs
            </small>
        </div>

        <div class="table-responsive">
            <table class="table table-hover blog-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Views</th>
                        <th>Created</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($blogs as $blog)
                        <tr>
                            <td>
                                <img src="{{ $blog->image ? asset('storage/' . $blog->image) : asset('images/blog-placeholder.jpg') }}"
                                     width="60" height="45" style="object-fit:cover;border-radius:6px;">
                            </td>
                            <td>
                                <div class="fw-semibold">{{ Str::limit($blog->title, 40) }}</div>
                                @if($blog->read_time)
                                    <small class="text-muted"><i class="far fa-clock"></i> {{ $blog->read_time }} min read</small>
                                @endif
                            </td>
                            <td><span class="badge bg-light text-dark border">{{ $blog->category }}</span></td>
                            <td>
                                <a href="{{ route('admin.blogs.toggle', $blog->id) }}"
                                   title="Click to toggle"
                                   class="badge {{ $blog->status === 'published' ? 'bg-success' : 'bg-secondary' }} text-decoration-none">
                                    {{ ucfirst($blog->status) }}
                                </a>
                            </td>
                            <td><i class="far fa-eye text-muted"></i> {{ number_format($blog->views) }}</td>
                            <td>{{ $blog->created_at->format('d M Y') }}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('blog.show', $blog->slug) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="View"><i class="fas fa-eye"></i></a>
                                <a href="{{ route('admin.blogs.edit', $blog->id) }}" class="btn btn-sm btn-outline-primary" title="Edit"><i class="fas fa-edit"></i></a>
                                <form action="{{ route('admin.blogs.destroy', $blog->id) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Delete this blog? Iske saare comments bhi delete ho jayenge.');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                <i class="far fa-folder-open fa-2x mb-2 d-block"></i>
                                Koi blog nahi mila.
                                @if($hasFilters)
                                    <div><a href="{{ route('admin.blogs.index') }}" class="small">Filters reset karo</a></div>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $blogs->links() }}</div>

    <script>
        // Dropdown / date change par auto-submit
        document.querySelectorAll('#filterForm .auto-submit').forEach(function (el) {
            el.addEventListener('change', function () {
                document.getElementById('filterForm').submit();
            });
        });
    </script>

@endsection