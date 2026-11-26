@extends('admin.app')
@section('content')

<style>
  @import url('https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700&display=swap');

  :root {
    --brand: #4CAF50;
    --brand-dark: #388E3C;
    --brand-bg: #e3f4e4;
    --brand-border: #b7dfba;
    --blue: #2563eb;
    --blue-dark: #1d4ed8;
    --red: #dc2626;
    --red-dark: #b91c1c;
    --page-bg: #eef3f1;
    --bg-primary: #ffffff;
    --bg-secondary: #f8fafc;
    --border-secondary: #e2e8f0;
    --text-primary: #1e293b;
    --text-secondary: #475569;
    --text-tertiary: #94a3b8;
    --radius: 10px;
  }

  * { box-sizing: border-box; margin: 0; padding: 0; }

  .admin-wrap {
    font-family: 'Sora', sans-serif;
    background: var(--page-bg);
    padding: 1.25rem 1rem;
    min-height: 100vh;
  }

  /* ── Stat boxes (also act as filters) ── */
  .stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1rem;
    margin-bottom: 1.25rem;
  }

  .stat {
    border: none;
    border-radius: var(--radius);
    padding: 1rem 1.2rem;
    color: #fff;
    cursor: pointer;
    text-align: left;
    font-family: 'Sora', sans-serif;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    outline: 3px solid transparent;
    outline-offset: 2px;
    transition: outline-color 0.15s, transform 0.15s;
  }

  .stat:hover { transform: translateY(-2px); }
  .stat:focus-visible { outline-color: var(--text-primary); }
  .stat.is-active { outline-color: var(--text-primary); }

  .stat-all      { background: var(--brand); }
  .stat-active   { background: var(--blue); }
  .stat-inactive { background: var(--red); }

  .stat-num   { font-size: 2rem; font-weight: 700; line-height: 1; }
  .stat-label { font-size: 0.8rem; font-weight: 500; margin-top: 0.3rem; opacity: 0.92; }
  .stat i     { font-size: 2.2rem; opacity: 0.35; }

  /* ── Layout ── */
  .row { display: block; }

  .card {
    background: var(--bg-primary);
    border-radius: var(--radius);
    border: 1px solid var(--border-secondary);
    overflow: hidden;
  }

  .card-header {
    padding: 0.75rem 1.2rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 0.5rem;
    color: #fff;
  }

  .card-header.form-head { background: var(--brand-dark); }
  .card-header.list-head { background: var(--text-primary); }

  .card-header h4 {
    font-size: 0.9rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 0.5rem;
  }

  .badge-count {
    background: rgba(255,255,255,0.18);
    color: #fff;
    font-size: 0.7rem;
    font-weight: 600;
    padding: 0.15rem 0.8rem;
    border-radius: 20px;
    white-space: nowrap;
  }

  .form-body { padding: 1rem 1.2rem; background: var(--brand-bg); }

  /* ── Form ── */
  .form-group { margin-bottom: 0.9rem; }

  .form-group label {
    display: block;
    font-size: 0.75rem;
    font-weight: 600;
    color: var(--text-secondary);
    margin-bottom: 0.25rem;
  }

  .form-group input,
  .form-group select,
  .form-group textarea {
    width: 100%;
    background: #fff;
    border: 1px solid var(--brand-border);
    border-radius: 8px;
    padding: 0.5rem 0.7rem;
    font-family: 'Sora', sans-serif;
    font-size: 0.8rem;
    color: var(--text-primary);
    outline: none;
    transition: border-color 0.15s, box-shadow 0.15s;
  }

  .form-group input:focus,
  .form-group select:focus,
  .form-group textarea:focus {
    border-color: var(--brand);
    box-shadow: 0 0 0 3px rgba(76, 175, 80, 0.2);
  }

  .form-group textarea { resize: vertical; min-height: 60px; }

  .file-input-wrap { display: flex; align-items: center; gap: 0.6rem; }

  .file-btn {
    background: #fff;
    border: 1px dashed var(--brand);
    border-radius: 8px;
    padding: 0.5rem 1rem;
    font-size: 0.75rem;
    font-weight: 600;
    color: var(--brand-dark);
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    flex: 1;
    justify-content: center;
  }

  .file-btn:hover { background: var(--brand-bg); }

  input[type="file"] { display: none; }

  .preview-thumb {
    width: 44px;
    height: 44px;
    border-radius: 8px;
    border: 2px solid var(--brand);
    object-fit: cover;
    flex-shrink: 0;
    display: none;
  }

  .btn-brand {
    width: 100%;
    background: var(--brand-dark);
    color: #fff;
    border: none;
    border-radius: 8px;
    padding: 0.65rem;
    font-family: 'Sora', sans-serif;
    font-size: 0.85rem;
    font-weight: 700;
    cursor: pointer;
    transition: background 0.15s;
  }

  .btn-brand:hover { background: #2e7d32; }

  .btn-reset {
    background: none;
    border: none;
    font-size: 0.75rem;
    color: var(--text-secondary);
    cursor: pointer;
    font-family: 'Sora', sans-serif;
    text-decoration: underline;
    margin-top: 0.5rem;
    display: none;
  }

  /* ── Filter bar ── */
  .filter-bar {
    display: flex;
    gap: 0.6rem;
    flex-wrap: wrap;
    padding: 0.75rem 1.2rem;
    background: #f1f5f9;
    border-bottom: 1px solid var(--border-secondary);
  }

  .filter-bar input,
  .filter-bar select {
    background: #fff;
    border: 1px solid var(--border-secondary);
    border-radius: 8px;
    padding: 0.45rem 0.7rem;
    font-family: 'Sora', sans-serif;
    font-size: 0.8rem;
    color: var(--text-primary);
    outline: none;
  }

  .filter-bar input { flex: 1; min-width: 160px; }
  .filter-bar input:focus,
  .filter-bar select:focus { border-color: var(--brand); }

  .btn-clear {
    background: #fff;
    border: 1px solid var(--border-secondary);
    border-radius: 8px;
    padding: 0.45rem 0.9rem;
    font-family: 'Sora', sans-serif;
    font-size: 0.8rem;
    font-weight: 600;
    color: var(--text-secondary);
    cursor: pointer;
  }

  .btn-clear:hover { border-color: var(--red); color: var(--red); }

  /* ── Table ── */
  .table-wrap { overflow-x: auto; }

  table { width: 100%; border-collapse: collapse; font-size: 0.8rem; }

  thead { background: var(--brand-bg); }

  th {
    padding: 0.6rem 0.7rem;
    text-align: left;
    font-size: 0.75rem;
    font-weight: 700;
    color: var(--brand-dark);
    border-bottom: 1px solid var(--brand-border);
    white-space: nowrap;
  }

  td {
    padding: 0.55rem 0.7rem;
    border-bottom: 1px solid var(--border-secondary);
    color: var(--text-primary);
    vertical-align: middle;
    white-space: nowrap;
  }

  tbody tr:nth-child(even) td { background: #fafcfb; }
  tbody tr:hover td { background: var(--brand-bg); }
  tbody tr:last-child td { border-bottom: none; }

  .cat-img {
    width: 38px;
    height: 38px;
    border-radius: 8px;
    border: 2px solid var(--brand);
    object-fit: cover;
    cursor: zoom-in;
    transition: transform 0.15s;
  }

  .cat-img:hover { transform: scale(1.08); }

  .cat-img-placeholder {
    width: 38px;
    height: 38px;
    border-radius: 8px;
    background: var(--brand-bg);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
  }

  .status-badge {
    display: inline-block;
    padding: 0.2rem 0.7rem;
    border-radius: 20px;
    font-size: 0.7rem;
    font-weight: 700;
  }

  .status-active   { background: #dbeafe; color: #1d4ed8; }
  .status-inactive { background: #fee2e2; color: #b91c1c; }

  .btn-action {
    border: none;
    border-radius: 6px;
    padding: 0.2rem 0.65rem;
    font-size: 0.72rem;
    font-weight: 600;
    cursor: pointer;
    font-family: 'Sora', sans-serif;
    text-decoration: none;
    display: inline-block;
  }

  .btn-edit { background: #fef3c7; color: #92400e; }
  .btn-edit:hover { background: var(--brand); color: #fff; }

  .btn-delete { background: #fee2e2; color: #b91c1c; margin-left: 0.3rem; }
  .btn-delete:hover { background: var(--red); color: #fff; }

  .name-cell { font-weight: 600; }
  .slug-cell { color: var(--text-secondary); }

  .desc-cell {
    max-width: 140px;
    overflow: hidden;
    text-overflow: ellipsis;
    color: var(--text-secondary);
  }

  .empty-state {
    text-align: center;
    padding: 2rem 0;
    color: var(--text-tertiary);
    font-size: 0.85rem;
  }

  .empty-state i { font-size: 2rem; display: block; margin-bottom: 0.3rem; }

  #noResults { display: none; }

  /* ── Modal ── */
  .btn-add {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    background: var(--brand);
    color: #fff;
    border: none;
    border-radius: 8px;
    padding: 0.4rem 0.9rem 0.4rem 0.6rem;
    font-family: 'Sora', sans-serif;
    font-size: 0.8rem;
    font-weight: 700;
    cursor: pointer;
  }
  .btn-add i { font-size: 1.1rem; }
  .btn-add:hover { background: var(--brand-dark); }
  .head-actions { display: flex; align-items: center; gap: 0.6rem; }

  .modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(15, 23, 42, 0.55);
    display: none;
    align-items: center;
    justify-content: center;
    padding: 1rem;
    z-index: 2000;
  }
  .modal-overlay.open { display: flex; }

  .modal-box {
    width: 100%;
    max-width: 480px;
    max-height: 92vh;
    overflow-y: auto;
    border-radius: var(--radius);
    background: var(--brand-bg);
    font-family: 'Sora', sans-serif;
  }

  .modal-close {
    background: rgba(255,255,255,0.18);
    border: none;
    color: #fff;
    width: 28px;
    height: 28px;
    border-radius: 50%;
    font-size: 1.1rem;
    cursor: pointer;
    line-height: 1;
  }
  .modal-close:hover { background: rgba(255,255,255,0.35); }

  /* ── Image lightbox ── */
  .img-lightbox {
    position: fixed;
    inset: 0;
    background: rgba(15, 23, 42, 0.8);
    display: none;
    align-items: center;
    justify-content: center;
    padding: 1rem;
    z-index: 3000;
  }
  .img-lightbox.open { display: flex; }

  .img-lightbox-inner {
    position: relative;
    max-width: 90vw;
    max-height: 90vh;
    text-align: center;
  }

  .img-lightbox img {
    max-width: 100%;
    max-height: 80vh;
    border-radius: var(--radius);
    border: 3px solid #fff;
    background: #fff;
    object-fit: contain;
  }

  .img-lightbox-caption {
    color: #fff;
    font-family: 'Sora', sans-serif;
    font-size: 0.85rem;
    font-weight: 600;
    margin-top: 0.6rem;
  }

  .img-lightbox-close {
    position: absolute;
    top: -14px;
    right: -14px;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    border: none;
    background: var(--red);
    color: #fff;
    font-size: 1.2rem;
    line-height: 1;
    cursor: pointer;
  }
  .img-lightbox-close:hover { background: var(--red-dark); }

  /* ── Responsive ── */
  @media (max-width: 992px) {
    .row { grid-template-columns: 1fr; }
  }

  @media (max-width: 576px) {
    .stats { grid-template-columns: 1fr; gap: 0.6rem; }
    .stat-num { font-size: 1.6rem; }
    .admin-wrap { padding: 0.75rem 0.5rem; }
  }

  .sr-only {
    position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px;
    overflow: hidden; clip: rect(0,0,0,0); border: 0;
  }
</style>

<h2 class="sr-only">Category admin panel</h2>

<div class="admin-wrap">

  {{-- ─── STAT BOXES (click to filter) ─── --}}
  <div class="stats">
    <button type="button" class="stat stat-all is-active" data-filter="all">
      <div>
        <div class="stat-num">{{ $categories->count() }}</div>
        <div class="stat-label">All categories</div>
      </div>
      <i class="ti ti-category" aria-hidden="true"></i>
    </button>

    <button type="button" class="stat stat-active" data-filter="1">
      <div>
        <div class="stat-num">{{ $categories->where('status', 1)->count() }}</div>
        <div class="stat-label">Active</div>
      </div>
      <i class="ti ti-circle-check" aria-hidden="true"></i>
    </button>

    <button type="button" class="stat stat-inactive" data-filter="0">
      <div>
        <div class="stat-num">{{ $categories->where('status', 0)->count() }}</div>
        <div class="stat-label">Inactive</div>
      </div>
      <i class="ti ti-circle-x" aria-hidden="true"></i>
    </button>
  </div>

  <div class="row">

    {{-- ─── LIST ─── --}}
    <div class="card">
      <div class="card-header list-head">
        <h4><i class="ti ti-list"></i> Category list</h4>
        <div class="head-actions">
          <span class="badge-count" id="shownCount">Showing {{ $categories->count() }} of {{ $categories->count() }}</span>
          <button type="button" class="btn-add" id="openModal"><i class="ti ti-plus" aria-hidden="true"></i> Add category</button>
        </div>
      </div>

      <div class="filter-bar">
        <input type="search" id="searchInput" placeholder="Search by name, slug or description…" aria-label="Search categories">
        <select id="statusFilter" aria-label="Filter by status">
          <option value="all">All status</option>
          <option value="1">Active</option>
          <option value="0">Inactive</option>
        </select>
        <button type="button" class="btn-clear" id="clearFilters">Clear</button>
      </div>

      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>#</th>
              <th>Image</th>
              <th>Name</th>
              <th>Slug</th>
              <th>Description</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody id="catBody">
            @forelse($categories as $item)
            <tr class="cat-row"
                data-status="{{ $item->status }}"
                data-search="{{ strtolower($item->name.' '.$item->slug.' '.($item->description ?? '')) }}">
              <td class="row-num">{{ $loop->iteration }}</td>
              <td>
                @if($item->image)
                  <img src="{{ asset(''.$item->image) }}"
                       class="cat-img js-zoom"
                       data-full="{{ asset(''.$item->image) }}"
                       data-title="{{ $item->name }}"
                       alt="{{ $item->name }}">
                @else
                  <div class="cat-img-placeholder">📦</div>
                @endif
              </td>
              <td class="name-cell">{{ $item->name }}</td>
              <td class="slug-cell">{{ $item->slug }}</td>
              <td class="desc-cell" title="{{ $item->description ?? '' }}">{{ $item->description ?? '—' }}</td>
              <td>
                <span class="status-badge {{ $item->status == 1 ? 'status-active' : 'status-inactive' }}">
                  {{ $item->status == 1 ? 'Active' : 'Inactive' }}
                </span>
              </td>
              <td>
                <a href="{{ route('category.edit', $item->id) }}" class="btn-action btn-edit">
                  <i class="ti ti-edit" aria-hidden="true"></i> Edit
                </a>
                <a href="{{ route('category.delete', $item->id) }}" class="btn-action btn-delete"
                   onclick="return confirm('Delete this category?')" aria-label="Delete {{ $item->name }}">
                  <i class="ti ti-trash" aria-hidden="true"></i>
                </a>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="7">
                <div class="empty-state">
                  <i class="ti ti-folder-off" aria-hidden="true"></i>
                  No categories yet. Add your first one.
                </div>
              </td>
            </tr>
            @endforelse

            <tr id="noResults">
              <td colspan="7">
                <div class="empty-state">
                  <i class="ti ti-search-off" aria-hidden="true"></i>
                  No categories match your filters.
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

  </div>
</div>

{{-- ─── IMAGE LIGHTBOX ─── --}}
<div class="img-lightbox" id="imgLightbox" role="dialog" aria-modal="true" aria-label="Image preview">
  <div class="img-lightbox-inner">
    <button type="button" class="img-lightbox-close" id="closeLightbox" aria-label="Close">&times;</button>
    <img id="lightboxImg" src="" alt="">
    <div class="img-lightbox-caption" id="lightboxCaption"></div>
  </div>
</div>

{{-- ─── MODAL FORM ─── --}}
<div class="modal-overlay" id="catModal" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
  <div class="modal-box">
    <div class="card-header form-head">
      <h4><i class="ti ti-category"></i> <span id="modalTitle">{{ isset($category) ? 'Edit category' : 'New category' }}</span></h4>
      <button type="button" class="modal-close" id="closeModal" aria-label="Close">&times;</button>
    </div>
    <div class="form-body">
      <form action="{{ isset($category) ? route('category.update', $category->id) : route('category.store') }}"
            method="POST" enctype="multipart/form-data">
        @csrf
        @if(isset($category)) @method('PUT') @endif

        <div class="form-group">
          <label for="name">Category name</label>
          <input type="text" id="name" name="name"
                 value="{{ isset($category) ? $category->name : old('name') }}"
                 placeholder="e.g. Electronics" required>
        </div>

        <div class="form-group">
          <label for="slug">Slug</label>
          <input type="text" id="slug" name="slug"
                 value="{{ isset($category) ? $category->slug : old('slug') }}"
                 placeholder="auto-generated or custom">
        </div>

        <div class="form-group">
          <label>Image</label>
          <div class="file-input-wrap">
            <label class="file-btn" for="imageFile">
              <i class="ti ti-upload" aria-hidden="true"></i> Choose image
            </label>
            <input type="file" name="image" id="imageFile" accept="image/*">
            <img class="preview-thumb" id="previewImg"
                 src="{{ isset($category) && $category->image ? asset(''.$category->image) : '' }}"
                 alt="preview" style="{{ isset($category) && $category->image ? 'display:block;' : '' }}">
          </div>
        </div>

        <div class="form-group">
          <label for="status">Status</label>
          <select name="status" id="status">
            <option value="1" {{ (!isset($category) || $category->status == 1) ? 'selected' : '' }}>Active</option>
            <option value="0" {{ (isset($category) && $category->status == 0) ? 'selected' : '' }}>Inactive</option>
          </select>
        </div>

        <div class="form-group">
          <label for="description">Description</label>
          <textarea id="description" name="description" rows="3"
                    placeholder="Short description…">{{ isset($category) ? $category->description : old('description') }}</textarea>
        </div>

        <button type="submit" class="btn-brand">
          <i class="ti ti-device-floppy" aria-hidden="true"></i>
          {{ isset($category) ? 'Update category' : 'Save category' }}
        </button>
      </form>
    </div>
  </div>
</div>

<script>
  // Auto-slug from name (only when creating)
  const nameInput = document.getElementById('name');
  const slugInput = document.getElementById('slug');
  const editMode  = {{ isset($category) ? 'true' : 'false' }};

  nameInput.addEventListener('input', function () {
    if (!editMode) {
      slugInput.value = this.value.toLowerCase().trim()
        .replace(/\s+/g, '-').replace(/[^a-z0-9-]/g, '');
    }
  });

  // Image preview (form)
  document.getElementById('imageFile').addEventListener('change', function (e) {
    const file = e.target.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = function (ev) {
      const img = document.getElementById('previewImg');
      img.src = ev.target.result;
      img.style.display = 'block';
    };
    reader.readAsDataURL(file);
  });

  // ── Modal ──
  const modal = document.getElementById('catModal');

  function openModal()  { modal.classList.add('open'); nameInput.focus(); }
  function closeModal() {
    if (editMode) { window.location.href = "{{ route('category.index') }}"; return; }
    modal.classList.remove('open');
  }

  document.getElementById('openModal').addEventListener('click', openModal);
  document.getElementById('closeModal').addEventListener('click', closeModal);
  modal.addEventListener('click', function (e) { if (e.target === modal) closeModal(); });

  // Edit button opens the modal automatically; also reopen if validation failed
  if (editMode {{ $errors->any() ? '|| true' : '' }}) openModal();

  // ── Image lightbox ──
  const lightbox        = document.getElementById('imgLightbox');
  const lightboxImg     = document.getElementById('lightboxImg');
  const lightboxCaption = document.getElementById('lightboxCaption');

  function openLightbox(src, title) {
    lightboxImg.src = src;
    lightboxImg.alt = title || '';
    lightboxCaption.textContent = title || '';
    lightbox.classList.add('open');
  }

  function closeLightbox() {
    lightbox.classList.remove('open');
    lightboxImg.src = '';
  }

  document.getElementById('catBody').addEventListener('click', function (e) {
    const img = e.target.closest('.js-zoom');
    if (img) openLightbox(img.dataset.full, img.dataset.title);
  });

  document.getElementById('closeLightbox').addEventListener('click', closeLightbox);
  lightbox.addEventListener('click', function (e) {
    if (e.target === lightbox) closeLightbox();
  });

  // Esc key: pehle lightbox band ho, phir modal
  document.addEventListener('keydown', function (e) {
    if (e.key !== 'Escape') return;
    if (lightbox.classList.contains('open')) { closeLightbox(); return; }
    if (modal.classList.contains('open')) closeModal();
  });

  // ── Filters ──
  const rows         = document.querySelectorAll('.cat-row');
  const searchInput  = document.getElementById('searchInput');
  const statusFilter = document.getElementById('statusFilter');
  const statBoxes    = document.querySelectorAll('.stat');
  const shownCount   = document.getElementById('shownCount');
  const noResults    = document.getElementById('noResults');

  function applyFilters() {
    const q  = searchInput.value.toLowerCase().trim();
    const st = statusFilter.value;
    let shown = 0;

    rows.forEach(function (row) {
      const okStatus = st === 'all' || row.dataset.status === st;
      const okSearch = !q || row.dataset.search.includes(q);
      const visible  = okStatus && okSearch;
      row.style.display = visible ? '' : 'none';
      if (visible) {
        shown++;
        row.querySelector('.row-num').textContent = shown;
      }
    });

    shownCount.textContent = 'Showing ' + shown + ' of ' + rows.length;
    noResults.style.display = (rows.length > 0 && shown === 0) ? 'table-row' : 'none';

    statBoxes.forEach(function (b) {
      b.classList.toggle('is-active', b.dataset.filter === st);
    });
  }

  searchInput.addEventListener('input', applyFilters);
  statusFilter.addEventListener('change', applyFilters);

  statBoxes.forEach(function (box) {
    box.addEventListener('click', function () {
      statusFilter.value = box.dataset.filter;
      applyFilters();
    });
  });

  document.getElementById('clearFilters').addEventListener('click', function () {
    searchInput.value = '';
    statusFilter.value = 'all';
    applyFilters();
  });
</script>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@2.30.0/tabler-icons.min.css">

@endsection