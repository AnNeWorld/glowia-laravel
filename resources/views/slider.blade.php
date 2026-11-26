@extends('admin.app')
@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<div class="container-fluid py-3">

    <div class="text-center mb-4">
        <h3 class="fw-bold mb-0">Jewel Slider</h3>
        <div class="text-muted small text-uppercase" style="letter-spacing:.15em;">Dynamic Image Gallery</div>
    </div>

    {{-- FLASH MESSAGES --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" id="flashMsg">
            <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" id="flashMsg">
            <i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $err)
                <div><i class="bi bi-exclamation-triangle-fill"></i> {{ $err }}</div>
            @endforeach
        </div>
    @endif

    {{-- SLIDER (Bootstrap Carousel) --}}
    <div class="card mb-2">
        <div id="jewelCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">

            @if($slides->count())
                <div class="carousel-indicators">
                    @foreach($slides as $i => $slide)
                        <button type="button" data-bs-target="#jewelCarousel" data-bs-slide-to="{{ $i }}"
                                class="{{ $i === 0 ? 'active' : '' }}" aria-current="{{ $i === 0 ? 'true' : 'false' }}"></button>
                    @endforeach
                </div>
            @endif

            <div class="carousel-inner rounded" style="aspect-ratio:16/7;background:#111;">
                @forelse($slides as $i => $slide)
                    <div class="carousel-item {{ $i === 0 ? 'active' : '' }}" style="height:100%;">
                        @if($slide->image)
                            @if($slide->type === 'video')
                                <video src="{{ asset('uploads/slider/' . $slide->image) }}"
                                       class="d-block w-100 h-100" style="object-fit:cover;filter:brightness(.6);"
                                       autoplay muted loop playsinline></video>
                            @else
                                <img src="{{ asset('uploads/slider/' . $slide->image) }}"
                                     class="d-block w-100 h-100" style="object-fit:cover;filter:brightness(.6);"
                                     alt="{{ $slide->title }}">
                            @endif
                        @else
                            <div class="d-flex align-items-center justify-content-center h-100 text-secondary">
                                <i class="bi bi-gem fs-1"></i>
                            </div>
                        @endif

                        <span class="badge position-absolute top-0 end-0 m-2 {{ $slide->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                            {{ ucfirst($slide->status) }}
                        </span>

                        @if($slide->image)
                            <span class="badge position-absolute top-0 start-0 m-2 {{ $slide->type === 'video' ? 'bg-danger' : 'bg-info' }}">
                                <i class="bi {{ $slide->type === 'video' ? 'bi-camera-video-fill' : 'bi-image-fill' }}"></i>
                                {{ ucfirst($slide->type) }}
                            </span>
                        @endif

                        <div class="carousel-caption text-start" style="left:5%; bottom:12%;">
                            <h2 class="fw-normal">{{ $slide->title }}</h2>
                            @if($slide->description)
                                <p class="d-none d-md-block">{{ $slide->description }}</p>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="carousel-item active" style="height:100%;">
                        <div class="d-flex flex-column align-items-center justify-content-center h-100 text-secondary">
                            <i class="bi bi-gem fs-1 mb-2"></i>
                            <span>Koi slide nahi — neeche add karein</span>
                        </div>
                    </div>
                @endforelse
            </div>

            @if($slides->count() > 1)
                <button class="carousel-control-prev" type="button" data-bs-target="#jewelCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#jewelCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </button>
            @endif
        </div>
    </div>
    <div class="text-end text-muted small mb-4">
        {{ $slides->count() }} slide{{ $slides->count() !== 1 ? 's' : '' }}
        &middot; {{ $slides->where('status', 'active')->count() }} active
    </div>

    {{-- ADD SLIDE FORM --}}
    <div class="card mb-4">
        <div class="card-body">
            <h6 class="text-uppercase text-muted small fw-bold mb-3">Add New Slide</h6>
            <form action="{{ route('slider.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-2">
                    <div class="col-md-3">
                        <label class="form-label small">Status *</label>
                        <select name="status" class="form-select">
                            <option value="active" {{ old('status','active')=='active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status')=='inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                    <div class="col-md-9">
                        <label class="form-label small">Title *</label>
                        <input type="text" name="title" class="form-control" value="{{ old('title') }}"
                               placeholder="e.g. Heera Collection 2025" maxlength="255">
                    </div>
                    <div class="col-12">
                        <label class="form-label small">Description</label>
                        <textarea name="description" class="form-control" rows="2"
                                  placeholder="Write something about the slide...">{{ old('description') }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label small">Image / Video *</label>
                        <input type="file" name="image" id="image" class="form-control" accept="image/*,video/*">
                        <div class="form-text">Image: jpg, jpeg, png, webp &middot; Video: mp4, mov, avi, webm (max 20MB)</div>
                        <div class="mt-2 d-none" id="previewWrap"></div>
                    </div>
                </div>
                <div class="d-flex gap-2 mt-3">
                    <button type="submit" class="btn btn-dark"><i class="bi bi-plus-lg"></i> Add Slide</button>
                    <button type="reset" class="btn btn-outline-secondary" onclick="document.getElementById('previewWrap').classList.add('d-none'); document.getElementById('previewWrap').innerHTML='';">Clear</button>
                </div>
            </form>
        </div>
    </div>

    {{-- SLIDES TABLE --}}
    <div class="card mb-4">
        <div class="card-body">
            <h6 class="text-uppercase text-muted small fw-bold mb-3">Manage Slides</h6>
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Preview</th>
                            <th>Type</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th>Updated</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($slides as $index => $slide)
                        <tr>
                            <td class="text-muted">#{{ $slide->id }}</td>
                            <td>
                                @if($slide->image && $slide->type === 'video')
                                    <video src="{{ asset('uploads/slider/' . $slide->image) }}"
                                           class="rounded border" style="width:64px;height:40px;object-fit:cover;" muted></video>
                                @elseif($slide->image)
                                    <img src="{{ asset('uploads/slider/' . $slide->image) }}" alt="{{ $slide->title }}"
                                         class="rounded border" style="width:64px;height:40px;object-fit:cover;">
                                @else
                                    <div class="d-flex align-items-center justify-content-center bg-light rounded border text-secondary"
                                         style="width:64px;height:40px;"><i class="bi bi-gem"></i></div>
                                @endif
                            </td>
                            <td>
                                @if($slide->image)
                                    <span class="badge {{ $slide->type === 'video' ? 'bg-danger-subtle text-danger-emphasis' : 'bg-info-subtle text-info-emphasis' }}">
                                        <i class="bi {{ $slide->type === 'video' ? 'bi-camera-video-fill' : 'bi-image-fill' }}"></i>
                                        {{ ucfirst($slide->type) }}
                                    </span>
                                @else
                                    —
                                @endif
                            </td>
                            <td class="text-truncate" style="max-width:160px;" title="{{ $slide->title }}">{{ $slide->title }}</td>
                            <td class="text-truncate text-muted" style="max-width:200px;" title="{{ $slide->description }}">{{ $slide->description ?? '—' }}</td>
                            <td>
                                <span class="badge {{ $slide->status==='active' ? 'bg-success-subtle text-success-emphasis' : 'bg-secondary-subtle text-secondary-emphasis' }}">
                                    {{ $slide->status }}
                                </span>
                            </td>
                            <td class="text-muted" style="white-space:nowrap;">{{ $slide->created_at->format('Y-m-d H:i') }}</td>
                            <td class="text-muted" style="white-space:nowrap;">{{ $slide->updated_at->format('Y-m-d H:i') }}</td>
                            <td class="text-center" style="white-space:nowrap;">
                                <button type="button" class="btn btn-sm btn-outline-secondary" title="Preview"
                                        onclick="document.querySelector('[data-bs-slide-to=\'{{ $index }}\']')?.click(); document.getElementById('jewelCarousel').scrollIntoView({behavior:'smooth'});">
                                    <i class="bi bi-play-fill"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-warning" title="Edit"
                                        onclick="openEdit(
                                            {{ $slide->id }},
                                            '{{ addslashes($slide->title) }}',
                                            '{{ addslashes($slide->description ?? '') }}',
                                            '{{ $slide->status }}'
                                        )">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <form action="{{ route('slider.destroy', $slide->id) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Slide #{{ $slide->id }} delete karni hai?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">No slides found. Add one using the form above.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- SETTINGS --}}
    <div class="card mb-4">
        <div class="card-body">
            <h6 class="text-uppercase text-muted small fw-bold mb-3">Settings</h6>
            <div class="row g-4 align-items-center">
                <div class="col-md-4">
                    <label class="form-label small">Auto-play Speed: <span id="speedVal">5s</span></label>
                    <input type="range" class="form-range" id="speedRange" min="2" max="12" value="5" step="1" oninput="updateSpeed(this.value)">
                </div>
                <div class="col-md-4">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="autoplayToggle" checked onchange="toggleAutoplay()">
                        <label class="form-check-label small" for="autoplayToggle">Auto-play</label>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="loopToggle" checked onchange="toggleLoop()">
                        <label class="form-check-label small" for="loopToggle">Loop</label>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- EDIT MODAL (Bootstrap Modal) --}}
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title">Edit Slide</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            {{-- NOTE: route slider.update Route::post() se banaya gaya hai (PUT nahi),
                 isliye yahan @method('PUT') NAHI daalna — warna 405 Method Not Allowed aayega --}}
            <form id="editForm" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="row g-2">
                        <div class="col-md-4">
                            <label class="form-label small">ID</label>
                            <input type="text" id="eId" class="form-control" readonly>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label small">Status *</label>
                            <select id="eStatus" name="status" class="form-select">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small">Title *</label>
                            <input type="text" id="eTitle" name="title" class="form-control" maxlength="255">
                        </div>
                        <div class="col-12">
                            <label class="form-label small">Description</label>
                            <textarea id="eDescription" name="description" class="form-control" rows="2"></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label small">Image / Video Change (Optional)</label>
                            <input type="file" id="eImage" name="image" class="form-control" accept="image/*,video/*">
                            <div class="mt-2 d-none" id="editPreviewWrap"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-dark">Save Karein</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Route param ka naam route file mein {id} hai ({slider} nahi),
    // isliye 'id' key se hi URL generate karni hai warna Laravel
    // "Missing required parameter" exception dega.
    const SLIDER_UPDATE_URL_TEMPLATE = "{{ route('slider.update', ['id' => '__ID__']) }}";
</script>

<script>
(function () {
    // ── Flash auto-fade ──
    const flash = document.getElementById('flashMsg');
    if (flash) setTimeout(() => { flash.classList.remove('show'); }, 3000);

    // ── Helper: render preview (image or video) into a wrapper element ──
    function renderPreview(file, wrap) {
        if (!file) { wrap.classList.add('d-none'); wrap.innerHTML = ''; return; }

        const isVideo = file.type.startsWith('video');
        const r = new FileReader();
        r.onload = e => {
            wrap.innerHTML = isVideo
                ? `<video src="${e.target.result}" style="max-height:150px;" class="rounded border" muted autoplay loop playsinline></video>`
                : `<img src="${e.target.result}" alt="Preview" class="rounded border" style="max-height:150px;object-fit:cover;">`;
            wrap.classList.remove('d-none');
        };
        r.readAsDataURL(file);
    }

    // ── Image/Video preview (add form) ──
    const imageInput = document.getElementById('image');
    if (imageInput) {
        imageInput.addEventListener('change', function () {
            renderPreview(this.files[0], document.getElementById('previewWrap'));
        });
    }

    // ── Image/Video preview (edit form) ──
    const eImageInput = document.getElementById('eImage');
    if (eImageInput) {
        eImageInput.addEventListener('change', function () {
            renderPreview(this.files[0], document.getElementById('editPreviewWrap'));
        });
    }

    // ── Carousel autoplay / loop controls ──
    const carouselEl = document.getElementById('jewelCarousel');
    let carousel = bootstrap.Carousel.getOrCreateInstance(carouselEl, { interval: 5000, wrap: true });

    window.updateSpeed = function (v) {
        document.getElementById('speedVal').textContent = v + 's';
        carousel.dispose();
        carousel = new bootstrap.Carousel(carouselEl, {
            interval: document.getElementById('autoplayToggle').checked ? parseInt(v) * 1000 : false,
            wrap: document.getElementById('loopToggle').checked
        });
    };

    window.toggleAutoplay = function () {
        const on = document.getElementById('autoplayToggle').checked;
        carousel.dispose();
        carousel = new bootstrap.Carousel(carouselEl, {
            interval: on ? parseInt(document.getElementById('speedRange').value) * 1000 : false,
            wrap: document.getElementById('loopToggle').checked
        });
    };

    window.toggleLoop = function () {
        const loop = document.getElementById('loopToggle').checked;
        const on = document.getElementById('autoplayToggle').checked;
        carousel.dispose();
        carousel = new bootstrap.Carousel(carouselEl, {
            interval: on ? parseInt(document.getElementById('speedRange').value) * 1000 : false,
            wrap: loop
        });
    };

    // ── Edit modal ──
    const editModal = new bootstrap.Modal(document.getElementById('editModal'));
    window.openEdit = function (id, title, description, status) {
        document.getElementById('eId').value = id;
        document.getElementById('eTitle').value = title;
        document.getElementById('eDescription').value = description;
        document.getElementById('eStatus').value = status;
        document.getElementById('editForm').action = SLIDER_UPDATE_URL_TEMPLATE.replace('__ID__', id);
        document.getElementById('editPreviewWrap').classList.add('d-none');
        document.getElementById('editPreviewWrap').innerHTML = '';
        editModal.show();
    };
})();
</script>

@endsection