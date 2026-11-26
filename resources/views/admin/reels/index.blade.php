@extends('admin.app')
@section('content')


<div class="container-fluid py-3">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h4 class="fw-bold mb-0">Manage Reels / Videos</h4>
        <span class="badge bg-warning-subtle text-dark-emphasis rounded-pill px-3 py-2">
            {{ $reels->total() }} video{{ $reels->total() !== 1 ? 's' : '' }}
        </span>
    </div>

    @if(session('success'))
        <div class="alert alert-success d-flex align-items-center gap-2 py-2 small">
            <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
        </div>
    @endif

    {{-- UPLOAD CARD --}}
    <div class="card mb-4">
        <div class="card-body">
            <h6 class="text-uppercase text-muted small fw-bold mb-3">Upload New Reel</h6>
            <form action="{{ route('reels.store') }}" method="POST" enctype="multipart/form-data" id="reelUploadForm">
                @csrf
                <label class="d-block border border-2 border-dashed rounded p-4 text-center position-relative dropzone" id="dropzone" style="cursor:pointer;">
                    <input type="file" name="video" id="videoInput" accept="video/*" required
                           class="position-absolute top-0 start-0 w-100 h-100 opacity-0" style="cursor:pointer;">
                    <i class="bi bi-file-earmark-play fs-2 text-warning d-block mb-2"></i>
                    <div class="fw-semibold small">Click to browse or drag a video here</div>
                    <div class="text-muted small">MP4, MOV, WEBM — up to 50MB</div>
                    <div class="text-success small fw-semibold mt-2 d-none" id="dropzoneFilename"></div>
                </label>

                <div class="row g-2 mt-1">
                    <div class="col-md-6">
                        <input type="text" name="title" placeholder="Title (optional)" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <select name="product_id" class="form-select">
                            <option value="">Link Product (optional)</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}">{{ $product->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <button type="submit" class="btn btn-dark w-100 mt-3 d-flex align-items-center justify-content-center gap-2" id="uploadSubmitBtn">
                    <i class="bi bi-upload"></i> Upload Video
                </button>
            </form>
        </div>
    </div>

    {{-- VIDEO GRID --}}
    @if($reels->count())
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-3">
            @foreach($reels as $reel)
            <div class="col">
                <div class="card h-100">
                    <div class="position-relative bg-dark" style="aspect-ratio:9/13;">
                        <a href="{{ route('reels.toggle', $reel->id) }}"
                           class="badge position-absolute top-0 start-0 m-2 {{ $reel->status ? 'bg-success' : 'bg-secondary' }}"
                           style="z-index:2;">
                            {{ $reel->status ? 'Active' : 'Inactive' }}
                        </a>
                        <video src="{{ asset('storage/'.$reel->video) }}" muted loop playsinline
                               class="w-100 h-100" style="object-fit:cover;"
                               onmouseover="this.play()" onmouseout="this.pause(); this.currentTime=0;"></video>
                    </div>
                    <div class="card-body p-2">
                        <div class="fw-semibold small text-truncate">{{ $reel->title ?? 'Untitled Reel' }}</div>
                        <div class="text-muted text-uppercase text-truncate mb-2" style="font-size:0.7rem;">
                            {{ optional($reel->product)->name ?? 'No product linked' }}
                        </div>
                        <form action="{{ route('reels.destroy', $reel->id) }}" method="POST" onsubmit="return confirm('Delete this video?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                                <i class="bi bi-trash"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <div class="text-center text-muted py-5 border border-dashed rounded">
            <i class="bi bi-camera-reels fs-1 d-block mb-2 opacity-50"></i>
            <div>Koi video upload nahi hui hai abhi tak.</div>
        </div>
    @endif

    <div class="mt-4">
        {{ $reels->links() }}
    </div>
</div>

<script>
(function(){
    const input = document.getElementById('videoInput');
    const filenameEl = document.getElementById('dropzoneFilename');
    const dropzone = document.getElementById('dropzone');
    const form = document.getElementById('reelUploadForm');
    const btn = document.getElementById('uploadSubmitBtn');

    input.addEventListener('change', function(){
        if (input.files && input.files[0]){
            filenameEl.textContent = '📎 ' + input.files[0].name;
            filenameEl.classList.remove('d-none');
        }
    });

    ['dragenter','dragover'].forEach(evt => {
        dropzone.addEventListener(evt, function(e){
            e.preventDefault();
            dropzone.classList.add('border-warning');
        });
    });
    ['dragleave','drop'].forEach(evt => {
        dropzone.addEventListener(evt, function(e){
            e.preventDefault();
            dropzone.classList.remove('border-warning');
        });
    });
    dropzone.addEventListener('drop', function(e){
        if (e.dataTransfer.files && e.dataTransfer.files[0]){
            input.files = e.dataTransfer.files;
            filenameEl.textContent = '📎 ' + e.dataTransfer.files[0].name;
            filenameEl.classList.remove('d-none');
        }
    });

    form.addEventListener('submit', function(){
        btn.disabled = true;
        btn.innerHTML = 'Uploading...';
    });
})();
</script>

@endsection