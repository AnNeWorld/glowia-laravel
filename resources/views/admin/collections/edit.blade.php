@extends('admin.app')
@section('content')

<style>
    .form-card { border: 0; border-radius: 12px; box-shadow: 0 4px 14px rgba(0,0,0,.08); }
    .form-card .card-header { background: linear-gradient(135deg, #1cc88a, #0f8f63); color: #fff; border-radius: 12px 12px 0 0; }
    .img-preview { width: 100%; max-width: 220px; aspect-ratio: 1/1; object-fit: cover; border-radius: 10px; border: 2px dashed #ced4da; padding: 3px; background: #f8f9fa; }
    .upload-box { border: 2px dashed #ced4da; border-radius: 10px; padding: 18px; text-align: center; cursor: pointer; transition: .15s; background: #fafafa; }
    .upload-box:hover { border-color: #1cc88a; background: #f1fbf7; }
    .icon-preview { width: 46px; height: 46px; display: inline-flex; align-items: center; justify-content: center; border-radius: 10px; background: #e9f9f2; color: #0f8f63; font-size: 22px; }
    .badge-new { position: absolute; top: 8px; left: 8px; }
</style>

<div class="container-fluid py-3">

    {{-- breadcrumb --}}
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Collections</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.collections.index') }}"><i class="bx bx-home-alt"></i></a></li>
                    <li class="breadcrumb-item active" aria-current="page">Edit Collection</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="card form-card">
        <div class="card-header d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0"><i class="bx bx-edit"></i> Edit Collection</h5>
            <span class="badge bg-light text-dark">ID #{{ $collection->id }}</span>
        </div>

        <div class="card-body p-4">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Please fix the following:</strong>
                    <ul class="mb-0 mt-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.collections.update', $collection) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-4">

                    {{-- ========== LEFT: text fields ========== --}}
                    <div class="col-lg-7">

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" maxlength="255"
                                   class="form-control @error('title') is-invalid @enderror"
                                   value="{{ old('title', $collection->title) }}" required>
                            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Description</label>
                            <textarea name="description" rows="5" id="descInput"
                                      class="form-control @error('description') is-invalid @enderror"
                                      placeholder="Short description of this collection...">{{ old('description', $collection->description) }}</textarea>
                            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <div class="form-text text-end"><span id="descCount">0</span> characters</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Icon <span class="text-muted small">(Font Awesome class)</span></label>
                            <div class="d-flex align-items-center gap-3">
                                <span class="icon-preview"><i id="iconPreview" class="{{ old('icon', $collection->icon) }}"></i></span>
                                <div class="flex-grow-1">
                                    <input type="text" name="icon" id="iconInput"
                                           class="form-control @error('icon') is-invalid @enderror"
                                           placeholder="fa-solid fa-gem"
                                           value="{{ old('icon', $collection->icon) }}">
                                    @error('icon') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                            <div class="form-text">Example: <code>fa-solid fa-gem</code>, <code>fa-solid fa-ring</code></div>
                        </div>
                    </div>

                    {{-- ========== RIGHT: image ========== --}}
                    <div class="col-lg-5">

                        <label class="form-label fw-semibold d-block">Current Image</label>
                        <div class="position-relative d-inline-block mb-3">
                            @if($collection->image)
                                <img id="imgPreview" src="{{ asset('storage/'.$collection->image) }}"
                                     class="img-preview" alt="{{ $collection->title }}">
                            @else
                                <img id="imgPreview" src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw=="
                                     class="img-preview" alt="No image">
                            @endif
                            <span id="newBadge" class="badge bg-success badge-new d-none">New</span>
                        </div>

                        <label class="form-label fw-semibold d-block">Change Image <span class="text-muted small">(optional)</span></label>
                        <label for="imageInput" class="upload-box w-100 mb-1">
                            <i class="bx bx-cloud-upload fs-2 text-success"></i>
                            <div class="small" id="fileName">Click to choose a new image</div>
                            <div class="text-muted small">JPG, PNG, WEBP · Max 2 MB</div>
                        </label>
                        <input type="file" name="image" id="imageInput" class="d-none @error('image') is-invalid @enderror" accept="image/*">
                        @error('image') <div class="text-danger small">{{ $message }}</div> @enderror
                        <div class="form-text">Chhod do agar image change nahi karni.</div>
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.collections.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
                    <button type="submit" class="btn btn-success px-4">
                        <i class="bx bx-save"></i> Update Collection
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Live image preview
    const imageInput = document.getElementById('imageInput');
    const imgPreview = document.getElementById('imgPreview');
    imageInput.addEventListener('change', function () {
        const file = this.files[0];
        if (!file) return;
        document.getElementById('fileName').textContent = file.name;
        document.getElementById('newBadge').classList.remove('d-none');
        const reader = new FileReader();
        reader.onload = e => imgPreview.src = e.target.result;
        reader.readAsDataURL(file);
    });

    // Live icon preview
    const iconInput = document.getElementById('iconInput');
    const iconPreview = document.getElementById('iconPreview');
    iconInput.addEventListener('input', () => iconPreview.className = iconInput.value.trim());

    // Description counter
    const descInput = document.getElementById('descInput');
    const descCount = document.getElementById('descCount');
    const updateCount = () => descCount.textContent = descInput.value.length;
    descInput.addEventListener('input', updateCount);
    updateCount();
</script>

@endsection