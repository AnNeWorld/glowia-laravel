@extends('admin.app')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Quick Edit Product</h4>
        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm">Back to Products</a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.quickUpdate', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PATCH')

        <div class="card mb-3">
            <div class="card-header">Basic Info</div>
            <div class="card-body row g-3">

                <div class="col-md-6">
                    <label class="form-label">Product Name *</label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}"
                           class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Category</label>
                    <select name="category_id" class="form-select">
                        <option value="">-- Select Category --</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}"
                                @selected(old('category_id', $product->category_id) == $cat->id)>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Selling Price</label>
                    <input type="number" step="0.01" min="0" name="selling_price"
                           value="{{ old('selling_price', $product->selling_price) }}" class="form-control">
                </div>

                <div class="col-md-4">
                    <label class="form-label">SKU</label>
                    <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" class="form-control"
                           placeholder="Khali chhodo to auto-generate ho jayega">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Barcode</label>
                    <input type="text" name="barcode" value="{{ old('barcode', $product->barcode) }}" class="form-control">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Purity / Type</label>
                    <select name="purity" class="form-select">
                        <option value="">-- Select --</option>
                        @foreach ($purityOptions as $option)
                            <option value="{{ $option }}"
                                @selected(old('purity', $product->purity) == $option)>
                                {{ $option }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-8">
                    <label class="form-label">Images (multiple allowed)</label>
                    <input type="file" name="images[]" id="imagesInput" class="form-control" multiple accept="image/*">
                    <div class="form-text">
                        Naya upload karoge to woh purani/kept images ke <strong>baad add</strong> ho jayenge. Naye
                        uploads me se jo image sabse pehle dikhni chahiye uske neeche
                        <strong>"Set as Featured"</strong> button dabao.
                    </div>

                    {{-- Which uploaded image index should be moved to the front (0 = first uploaded by default) --}}
                    <input type="hidden" name="featured_index" id="featuredIndexInput" value="0">

                    <div class="d-flex flex-wrap gap-3 mt-3" id="imagePreviewWrap"></div>

                    @if (!empty($product->images))
                        <div class="mt-3">
                            <div class="form-text mb-2">
                                <strong>Current Images</strong> — jo image sabse pehle (position 1) hogi wahi product ki
                                <strong>main/cover image</strong> banegi. Har image ke <strong>"No."</strong> box me
                                number likho (jaise 3) aur bahar click karo / Tab dabao, image wahi position par chali
                                jayegi. Chaho to <strong>← →</strong> buttons ya drag bhi kar sakte ho.
                                Hatane ke liye <strong>×</strong> dabao.
                            </div>
                            <div class="d-flex flex-wrap gap-3" id="existingImagesWrap">
                                @foreach ($product->images as $img)
                                    <div class="existing-img-card border rounded-3 p-2 text-center"
                                         draggable="true"
                                         data-path="{{ $img }}"
                                         style="width:120px; cursor:grab; position:relative; background:#fff;">
                                        <button type="button" class="existing-img-remove"
                                                aria-label="Remove image"
                                                style="position:absolute; top:2px; right:2px; width:22px; height:22px;
                                                       border-radius:50%; background:rgba(220,53,69,0.9); color:#fff;
                                                       border:none; font-size:13px; line-height:1; cursor:pointer; z-index:2;">
                                            &times;
                                        </button>
                                        <span class="existing-img-badge"
                                              style="position:absolute; top:2px; left:2px; background:rgba(0,0,0,0.65);
                                                     color:#fff; font-size:10px; font-weight:600; padding:2px 7px;
                                                     border-radius:20px; z-index:2;">#{{ $loop->iteration }}</span>
                                        <img src="{{ asset('storage/' . $img) }}"
                                             class="w-100 rounded-2 mb-2" style="height:80px;object-fit:cover;">

                                        {{-- Direct position number --}}
                                        <div class="input-group input-group-sm mb-1">
                                            <span class="input-group-text px-1">No.</span>
                                            <input type="number" min="1" class="form-control px-1 text-center existing-img-pos"
                                                   value="{{ $loop->iteration }}">
                                        </div>

                                        <div class="d-flex gap-1">
                                            <button type="button" class="btn btn-sm btn-outline-secondary flex-fill existing-img-move-left" title="Move left">&larr;</button>
                                            <button type="button" class="btn btn-sm btn-outline-secondary flex-fill existing-img-move-right" title="Move right">&rarr;</button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            {{-- JS isi field ko update karta rehta hai jab bhi drag/move/remove/number change ho --}}
                            <input type="hidden" name="existing_images_order" id="existingImagesOrderInput"
                                   value='{{ json_encode($product->images) }}'>
                        </div>
                    @endif
                </div>

                <div class="col-md-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" id="descriptionEditor" rows="6" class="form-control">{{ old('description', $product->description) }}</textarea>
                </div>

            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header">SEO</div>
            <div class="card-body row g-3">

                <div class="col-md-12">
                    <label class="form-label">Meta Title</label>
                    <input type="text" name="meta_title" value="{{ old('meta_title', $product->meta_title) }}" class="form-control">
                </div>

                <div class="col-md-12">
                    <label class="form-label">Meta Keywords</label>
                    <input type="text" name="meta_keywords" value="{{ old('meta_keywords', $product->meta_keywords) }}" class="form-control">
                </div>

                <div class="col-md-12">
                    <label class="form-label">Meta Description</label>
                    <textarea name="meta_description" rows="3" class="form-control">{{ old('meta_description', $product->meta_description) }}</textarea>
                </div>

            </div>
        </div>

        <button type="submit" class="btn btn-primary">Update Product</button>
        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-link">Need full form instead?</a>
    </form>
</div>

{{-- Summernote WYSIWYG for Description: jo type karo wahi live formatted dikhta hai --}}
<script>
(function () {
    function loadCss(href) {
        if (document.querySelector('link[href="' + href + '"]')) return;
        var l = document.createElement('link');
        l.rel = 'stylesheet';
        l.href = href;
        document.head.appendChild(l);
    }
    function loadScript(src) {
        return new Promise(function (resolve, reject) {
            var existing = document.querySelector('script[src="' + src + '"]');
            if (existing) { resolve(); return; }
            var s = document.createElement('script');
            s.src = src;
            s.onload = resolve;
            s.onerror = function () { reject(new Error('Failed to load: ' + src)); };
            document.head.appendChild(s);
        });
    }

    function initSummernote() {
        if (typeof window.jQuery === 'undefined') {
            console.error('[Description Editor] jQuery load nahi hui.');
            return;
        }
        var $ = window.jQuery;
        if (typeof $.fn.summernote === 'undefined') {
            console.error('[Description Editor] Summernote load nahi hui (CDN blocked ho sakta hai).');
            return;
        }
        $('#descriptionEditor').summernote({
            height: 220,
            placeholder: 'Product description likho...',
            toolbar: [
                ['style', ['bold', 'italic', 'underline', 'clear']],
                ['font', ['strikethrough', 'superscript', 'subscript']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['insert', ['link']],
                ['view', ['fullscreen', 'codeview']],
            ]
        });
    }

    loadCss('https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-lite.min.css');

    var jqReady = (typeof window.jQuery === 'undefined')
        ? loadScript('https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js')
        : Promise.resolve();

    jqReady
        .then(function () {
            return loadScript('https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-lite.min.js');
        })
        .then(initSummernote)
        .catch(function (err) {
            console.error('[Description Editor] Load failed:', err);
        });
})();
</script>

<script>
const imagesInput        = document.getElementById('imagesInput');
const previewWrap        = document.getElementById('imagePreviewWrap');
const featuredIndexInput = document.getElementById('featuredIndexInput');

imagesInput.addEventListener('change', function () {
    previewWrap.innerHTML = '';
    featuredIndexInput.value = 0;

    const files = Array.from(this.files);
    if (files.length === 0) return;

    files.forEach((file, idx) => {
        const url = URL.createObjectURL(file);

        const card = document.createElement('div');
        card.className = 'border rounded-3 p-2 text-center';
        card.style.width = '110px';

        card.innerHTML = `
            <img src="${url}" class="w-100 rounded-2 mb-2" style="height:90px;object-fit:cover;">
            <button type="button"
                    class="btn btn-sm w-100 featured-btn ${idx === 0 ? 'btn-success' : 'btn-outline-secondary'}"
                    data-index="${idx}">
                ${idx === 0 ? '★ Featured' : 'Set as Featured'}
            </button>
        `;

        card.querySelector('.featured-btn').addEventListener('click', function () {
            featuredIndexInput.value = this.dataset.index;

            document.querySelectorAll('.featured-btn').forEach(btn => {
                btn.classList.remove('btn-success');
                btn.classList.add('btn-outline-secondary');
                btn.textContent = 'Set as Featured';
            });

            this.classList.remove('btn-outline-secondary');
            this.classList.add('btn-success');
            this.textContent = '★ Featured';
        });

        previewWrap.appendChild(card);
    });
});

/* ── EXISTING IMAGES: number box / drag / arrows to reorder + × to remove ── */
const existingWrap        = document.getElementById('existingImagesWrap');
const existingOrderInput  = document.getElementById('existingImagesOrderInput');

function renumberExistingCards() {
    if (!existingWrap) return;
    const cards = existingWrap.querySelectorAll('.existing-img-card');
    cards.forEach((card, i) => {
        const badge = card.querySelector('.existing-img-badge');
        if (badge) badge.textContent = '#' + (i + 1);
        const pos = card.querySelector('.existing-img-pos');
        if (pos) { pos.value = i + 1; pos.max = cards.length; }
    });
}

function syncExistingOrder() {
    if (!existingWrap || !existingOrderInput) return;
    const paths = Array.from(existingWrap.querySelectorAll('.existing-img-card'))
        .map(card => card.dataset.path);
    existingOrderInput.value = JSON.stringify(paths);
    renumberExistingCards();
}

function bindExistingCard(card) {
    // Drag & drop (desktop)
    card.addEventListener('dragstart', function () {
        dragEl = this;
        this.style.opacity = '0.4';
    });
    card.addEventListener('dragend', function () {
        this.style.opacity = '1';
        dragEl = null;
        syncExistingOrder();
    });
    card.addEventListener('dragover', function (e) {
        e.preventDefault();
        if (!dragEl || dragEl === this) return;
        const rect = this.getBoundingClientRect();
        const putAfter = (e.clientX - rect.left) / rect.width > 0.5;
        this.parentNode.insertBefore(dragEl, putAfter ? this.nextSibling : this);
    });

    // Direct position number set karo
    const posInput = card.querySelector('.existing-img-pos');
    if (posInput) {
        posInput.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') { e.preventDefault(); this.blur(); } // form submit na ho
        });
        posInput.addEventListener('change', function () {
            const cards = Array.from(existingWrap.querySelectorAll('.existing-img-card'));
            let pos = parseInt(this.value, 10) || 1;
            pos = Math.max(1, Math.min(pos, cards.length));

            cards.splice(cards.indexOf(card), 1);   // card nikaalo
            cards.splice(pos - 1, 0, card);         // nayi jagah daalo
            cards.forEach(c => existingWrap.appendChild(c));

            syncExistingOrder();
        });
    }

    // Remove (×)
    card.querySelector('.existing-img-remove')?.addEventListener('click', function () {
        card.remove();
        syncExistingOrder();
    });

    // Move left / right arrows (works on mobile too)
    card.querySelector('.existing-img-move-left')?.addEventListener('click', function () {
        const prev = card.previousElementSibling;
        if (prev) {
            existingWrap.insertBefore(card, prev);
            syncExistingOrder();
        }
    });
    card.querySelector('.existing-img-move-right')?.addEventListener('click', function () {
        const next = card.nextElementSibling;
        if (next) {
            existingWrap.insertBefore(next, card);
            syncExistingOrder();
        }
    });
}

let dragEl = null;
if (existingWrap) {
    existingWrap.querySelectorAll('.existing-img-card').forEach(bindExistingCard);
    renumberExistingCards();
}
</script>
@endsection