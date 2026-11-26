@extends('admin.app')
@section('content')
<div class="container-fluid py-3">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Collections</h4>
        <a href="{{ route('admin.collections.create') }}" class="btn btn-secondary">
            <i class="bx bx-plus"></i> Add New
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success py-2">{{ session('success') }}</div>
    @endif

    {{-- ============ STATS ============ --}}
    <div class="row g-3 mb-3">
        <div class="col-6 col-md-4">
            <div class="card border-0 shadow-sm"><div class="card-body py-2">
                <small class="text-muted">Total Collections</small>
                <h5 class="mb-0">{{ $stats['total'] }}</h5>
            </div></div>
        </div>
        <div class="col-6 col-md-4">
            <div class="card border-0 shadow-sm"><div class="card-body py-2">
                <small class="text-muted">With Icon</small>
                <h5 class="mb-0">{{ $stats['with_icon'] }}</h5>
            </div></div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm"><div class="card-body py-2">
                <small class="text-muted">Filtered Result</small>
                <h5 class="mb-0">{{ $stats['filtered'] }}</h5>
            </div></div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">

            {{-- ============ FILTER FORM ============ --}}
            <form method="GET" action="{{ route('admin.collections.index') }}" class="row g-2 mb-3">
                <div class="col-md-4">
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                           placeholder="Search title, description, icon...">
                </div>
                <div class="col-md-2">
                    <select name="icon" class="form-select">
                        <option value="">Icon: All</option>
                        <option value="has"  @selected(request('icon') == 'has')>Has Icon</option>
                        <option value="none" @selected(request('icon') == 'none')>No Icon</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="description" class="form-select">
                        <option value="">Description: All</option>
                        <option value="has"  @selected(request('description') == 'has')>Has Description</option>
                        <option value="none" @selected(request('description') == 'none')>No Description</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="date" name="from_date" value="{{ request('from_date') }}" class="form-control" title="From date">
                </div>
                <div class="col-md-2">
                    <input type="date" name="to_date" value="{{ request('to_date') }}" class="form-control" title="To date">
                </div>
                <div class="col-md-2">
                    <select name="sort" class="form-select">
                        <option value="">Newest First</option>
                        <option value="oldest"     @selected(request('sort') == 'oldest')>Oldest First</option>
                        <option value="title_asc"  @selected(request('sort') == 'title_asc')>Title A → Z</option>
                        <option value="title_desc" @selected(request('sort') == 'title_desc')>Title Z → A</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="per_page" class="form-select">
                        @foreach([10, 25, 50, 100] as $n)
                            <option value="{{ $n }}" @selected(request('per_page', 10) == $n)>{{ $n }} / page</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-secondary"><i class="bx bx-filter-alt"></i> Apply</button>
                    <a href="{{ route('admin.collections.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Icon</th>
                            <th>Created</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($collections as $collection)
                        <tr>
                            <td>{{ ($collections->currentPage() - 1) * $collections->perPage() + $loop->iteration }}</td>
                            <td><img src="{{ asset('storage/'.$collection->image) }}" width="60" class="rounded"></td>
                            <td class="fw-bold">{{ $collection->title }}</td>
                            <td style="max-width:300px;">
                                <span class="d-inline-block text-truncate" style="max-width:280px;" title="{{ $collection->description }}">
                                    {{ $collection->description ?: '—' }}
                                </span>
                            </td>
                            <td>
                                @if($collection->icon)
                                    <i class="{{ $collection->icon }}"></i>
                                    <small class="text-muted">{{ $collection->icon }}</small>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td><small>{{ $collection->created_at?->format('d M Y, h:i A') ?? 'N/A' }}</small></td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('admin.collections.edit', $collection) }}" class="btn btn-sm btn-outline-secondary">
                                        <i class="bx bx-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.collections.destroy', $collection) }}" method="POST" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Sure?')">
                                            <i class="bx bx-trash"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">No collections found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-3">
                <small class="text-muted">
                    Showing {{ $collections->firstItem() ?? 0 }}–{{ $collections->lastItem() ?? 0 }} of {{ $collections->total() }}
                </small>
                {{ $collections->links() }}
            </div>
        </div>
    </div>
</div>
@endsection