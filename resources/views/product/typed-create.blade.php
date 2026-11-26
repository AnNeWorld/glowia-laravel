@extends('admin.app')

@section('content')

<style>
    .qa-wrap .form-label { font-size: 12px; font-weight: 600; margin-bottom: 2px; }
    .qa-wrap .card-header { padding: 6px 12px; font-size: 13px; font-weight: 600; }
    .qa-wrap .card-body { padding: 10px 12px; }

    /* ---- Tabs (Description / SEO) ---- */
    .qa-tabs { display: flex; gap: 4px; border-bottom: 1px solid #dee2e6; padding: 6px 12px 0; background: #f8f9fa; }
    .qa-tab {
        border: 0; background: transparent; padding: 6px 14px; font-size: 13px; font-weight: 600;
        color: #6c757d; border-bottom: 2px solid transparent; cursor: pointer;
    }
    .qa-tab.active { color: #198754; border-bottom-color: #198754; }
    .qa-pane { display: none; }
    .qa-pane.active { display: block; }
    .qa-wrap .note-editor.note-frame { margin-bottom: 0; }

    /* ---- Images ---- */
    .img-scroll { max-height: 290px; overflow-y: auto; padding: 4px 2px; }
    .sort-tip { font-size: 11px; color: #6c757d; margin-top: 4px; }

    .sort-item {
        position: relative; width: 84px; border-radius: 8px;
        border: 2px solid #dee2e6; background: #fff; cursor: grab; overflow: hidden;
        transition: transform .15s, border-color .15s;
    }
    .sort-item.is-main { border-color: #198754; box-shadow: 0 0 0 2px rgba(25,135,84,.25); }
    .sort-item.dragging { opacity: .4; }
    .sort-item.over { border-color: #0d6efd; transform: scale(1.06); }

    .sort-thumb { position: relative; width: 100%; height: 76px; }
    .sort-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; pointer-events: none; }
    .sort-badge {
        position: absolute; top: 2px; left: 2px; padding: 0 5px; border-radius: 8px;
        background: #198754; color: #fff; font-size: 9px; font-weight: 700;
    }
    .sort-del {
        position: absolute; top: 2px; right: 2px; width: 18px; height: 18px; border: 0;
        border-radius: 50%; background: rgba(220,53,69,.9); color: #fff;
        font-size: 13px; line-height: 1; cursor: pointer; padding: 0;
    }
    .sort-controls { display: flex; align-items: center; border-top: 1px solid #dee2e6; background: #f8f9fa; }
    .sort-controls button {
        flex: 0 0 22px; border: 0; background: transparent; padding: 1px 0;
        font-size: 15px; line-height: 1.2; cursor: pointer;
    }
    .sort-controls button:hover { background: #e9f7ef; }
    .sort-controls button:disabled { opacity: .25; cursor: default; }
    .sort-pos {
        flex: 1; min-width: 0; width: 100%; border: 0; border-left: 1px solid #dee2e6;
        border-right: 1px solid #dee2e6; text-align: center; font-size: 12px; font-weight: 700;
        background: #fff; padding: 1px 0; -moz-appearance: textfield;
    }
    .sort-pos::-webkit-outer-spin-button,
    .sort-pos::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
    .sort-pos:focus { outline: 2px solid #0d6efd; outline-offset: -2px; }

    /* ---- Fixed save bar ---- */
    .qa-actions {
        position: sticky; bottom: 0; z-index: 10; background: #fff;
        border-top: 1px solid #dee2e6; padding: 8px 12px; margin-top: 10px;
        display: flex; gap: 8px; align-items: center;
        box-shadow: 0 -2px 8px rgba(0,0,0,.05);
    }
    .type-extra-box { border-top: 1px dashed #dee2e6; margin-top: 6px; padding-top: 6px; }
</style>

<div class="container-fluid py-2 qa-wrap">

    <div class="d-flex justify-content-between align-items-center mb-2">
        <h5 class="mb-0">
            <i class="bi {{ $typeInfo['icon'] }}" style="color: {{ $typeInfo['color'] }}"></i>
            Add {{ $typeInfo['label'] }} Product
        </h5>
        <div class="d-flex gap-2">
            <a href="{{ route('products.chooseType') }}" class="btn btn-outline-primary btn-sm">Change Type</a>
            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm">Back to Products</a>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger py-2 mb-2 small">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.typedStore', $type) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row g-2">

            {{-- ================= LEFT: details + tabs ================= --}}
            <div class="col-lg-7">
                <div class="card mb-2">
                    <div class="card-header">Basic Info ({{ $typeInfo['label'] }})</div>
                    <div class="card-body">
                        <div class="row g-2">

                            <div class="col-md-8">
                                <label class="form-label">Product Name *</label>
                                <input type="text" name="name" value="{{ old('name') }}"
                                       class="form-control form-control-sm" required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Category</label>
                                <select name="category_id" class="form-select form-select-sm">
                                    <option value="">-- Select --</option>
                                    @foreach ($categories as $cat)
                                        <option value="{{ $cat->id }}" @selected(old('category_id') == $cat->id)>
                                            {{ $cat->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label">Selling Price</label>
                                <input type="number" step="0.01" min="0" name="selling_price"
                                       value="{{ old('selling_price') }}" class="form-control form-control-sm">
                            </div>

                            <div class="col-md-3">
                                <label class="form-label">Purity / Type</label>
                                <select name="purity" class="form-select form-select-sm">
                                    <option value="">-- Select --</option>
                                    @foreach ($purityOptions as $option)
                                        <option value="{{ $option }}" @selected(old('purity') == $option)>
                                            {{ $option }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label">SKU</label>
                                <input type="text" name="sku" value="{{ old('sku') }}"
                                       class="form-control form-control-sm" placeholder="Auto if blank">
                            </div>

                            <div class="col-md-3">
                                <label class="form-label">Barcode</label>
                                <input type="text" name="barcode" value="{{ old('barcode') }}"
                                       class="form-control form-control-sm">
                            </div>

                            <div class="col-md-3">
                                <label class="form-label">Stock Qty</label>
                                <input type="number" min="0" name="stock_qty" value="{{ old('stock_qty', 0) }}"
                                       class="form-control form-control-sm">
                            </div>

                            {{-- Type-specific fields --}}
                            @foreach ($extraFields as $name => $f)
                                <div class="col-md-3">
                                    <label class="form-label">{{ $f[0] }}</label>
                                    @if ($f[1] === 'select')
                                        <select name="{{ $name }}" class="form-select form-select-sm">
                                            <option value="">-- Select --</option>
                                            @foreach ($f[2] as $opt)
                                                <option value="{{ $opt }}" @selected(old($name) == $opt)>{{ $opt }}</option>
                                            @endforeach
                                        </select>
                                    @else
                                        <input type="text" name="{{ $name }}" value="{{ old($name) }}"
                                               class="form-control form-control-sm">
                                    @endif
                                </div>
                            @endforeach

                        </div>
                    </div>
                </div>

                {{-- Tabs: Description | SEO --}}
                <div class="card">
                    <div class="qa-tabs">
                        <button type="button" class="qa-tab active" data-tab="desc">Description</button>
                        <button type="button" class="qa-tab" data-tab="seo">SEO</button>
                    </div>

                    <div class="card-body">
                        <div class="qa-pane active" id="pane-desc">
                            <textarea name="description" id="descriptionEditor" rows="5"
                                      class="form-control">{{ old('description') }}</textarea>
                        </div>

                        <div class="qa-pane" id="pane-seo">
                            <div class="row g-2">
                                <div class="col-12">
                                    <label class="form-label">Meta Title</label>
                                    <input type="text" name="meta_title" value="{{ old('meta_title') }}"
                                           class="form-control form-control-sm">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Meta Keywords</label>
                                    <input type="text" name="meta_keywords" value="{{ old('meta_keywords') }}"
                                           class="form-control form-control-sm">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Meta Description</label>
                                    <textarea name="meta_description" rows="4"
                                              class="form-control form-control-sm">{{ old('meta_description') }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ================= RIGHT: images ================= --}}
            <div class="col-lg-5">
                <div class="card h-100">
                    <div class="card-header">Images</div>
                    <div class="card-body">
                        <input type="file" name="images[]" id="imagesInput" class="form-control form-control-sm" multiple
                               accept="image/jpeg,image/png,image/webp">
                        <div class="sort-tip">
                            <i class="bi bi-arrows-move"></i>
                            Number likho (1, 2, 3...), ya drag karo, ya <b>&lsaquo; &rsaquo;</b> dabao.
                            <b>1 = Main image.</b>
                        </div>

                        <div class="img-scroll mt-2">
                            <div class="d-flex flex-wrap gap-2" id="imagePreviewWrap"></div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- Fixed save bar --}}
        <div class="qa-actions">
            <button type="submit" class="btn btn-primary btn-sm px-4">Save {{ $typeInfo['label'] }} Product</button>
            <a href="{{ route('products.create') }}" class="btn btn-link btn-sm">Need full form instead?</a>
        </div>
    </form>
</div>

{{-- Tabs switcher (no Bootstrap JS needed) --}}
<script>
document.querySelectorAll('.qa-tab').forEach(function (btn) {
    btn.addEventListener('click', function () {
        document.querySelectorAll('.qa-tab').forEach(function (b) { b.classList.remove('active'); });
        document.querySelectorAll('.qa-pane').forEach(function (p) { p.classList.remove('active'); });
        btn.classList.add('active');
        document.getElementById('pane-' + btn.dataset.tab).classList.add('active');
    });
});
</script>

{{-- Summernote WYSIWYG for Description --}}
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
            height: 130,
            placeholder: 'Product description likho...',
            toolbar: [
                ['style', ['bold', 'italic', 'underline', 'clear']],
                ['para', ['ul', 'ol']],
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

{{-- Image ordering: number / drag & drop / arrows. Index 0 = Main --}}
<script>
(function () {
    const imagesInput = document.getElementById('imagesInput');
    const previewWrap = document.getElementById('imagePreviewWrap');

    const ALLOWED = ['image/jpeg', 'image/png', 'image/webp'];

    let fileList = [];
    let dragFrom = null;
    const urlCache = new WeakMap();

    function urlFor(file) {
        if (!urlCache.has(file)) urlCache.set(file, URL.createObjectURL(file));
        return urlCache.get(file);
    }

    function syncInputFiles() {
        const dt = new DataTransfer();
        fileList.forEach(f => dt.items.add(f));
        imagesInput.files = dt.files;
    }

    function move(from, to) {
        if (from === to || to < 0 || to >= fileList.length) { renderPreview(); return; }
        const [f] = fileList.splice(from, 1);
        fileList.splice(to, 0, f);
        renderPreview();
        syncInputFiles();
    }

    function removeFile(i) {
        const [f] = fileList.splice(i, 1);
        if (f && urlCache.has(f)) { URL.revokeObjectURL(urlCache.get(f)); urlCache.delete(f); }
        renderPreview();
        syncInputFiles();
    }

    function renderPreview() {
        previewWrap.innerHTML = '';
        const total = fileList.length;

        fileList.forEach((file, i) => {
            const item = document.createElement('div');
            item.className = 'sort-item' + (i === 0 ? ' is-main' : '');
            item.draggable = true;
            item.innerHTML = `
                <div class="sort-thumb">
                    <img src="${urlFor(file)}" alt="preview ${i + 1}">
                    ${i === 0 ? '<span class="sort-badge">★ MAIN</span>' : ''}
                    <button type="button" class="sort-del" title="Hatao">&times;</button>
                </div>
                <div class="sort-controls">
                    <button type="button" data-a="left" title="Peeche">&lsaquo;</button>
                    <input type="number" class="sort-pos" min="1" max="${total}" value="${i + 1}" title="Position number likho">
                    <button type="button" data-a="right" title="Aage">&rsaquo;</button>
                </div>`;

            const left  = item.querySelector('[data-a="left"]');
            const right = item.querySelector('[data-a="right"]');
            const pos   = item.querySelector('.sort-pos');

            left.disabled  = (i === 0);
            right.disabled = (i === total - 1);
            left.onclick   = () => move(i, i - 1);
            right.onclick  = () => move(i, i + 1);
            item.querySelector('.sort-del').onclick = () => removeFile(i);

            pos.addEventListener('focus', () => { item.draggable = false; pos.select(); });
            pos.addEventListener('blur',  () => { item.draggable = true; });
            pos.addEventListener('keydown', e => { if (e.key === 'Enter') { e.preventDefault(); pos.blur(); } });
            pos.addEventListener('change', () => {
                let n = parseInt(pos.value, 10);
                if (isNaN(n)) { renderPreview(); return; }
                n = Math.max(1, Math.min(total, n));
                move(i, n - 1);
            });

            item.addEventListener('dragstart', e => {
                dragFrom = i;
                item.classList.add('dragging');
                e.dataTransfer.effectAllowed = 'move';
                e.dataTransfer.setData('text/plain', String(i));
            });
            item.addEventListener('dragend', () => {
                dragFrom = null;
                item.classList.remove('dragging');
                previewWrap.querySelectorAll('.over').forEach(x => x.classList.remove('over'));
            });
            item.addEventListener('dragover', e => {
                if (dragFrom === null) return;
                e.preventDefault();
                item.classList.add('over');
            });
            item.addEventListener('dragleave', () => item.classList.remove('over'));
            item.addEventListener('drop', e => {
                e.preventDefault();
                item.classList.remove('over');
                if (dragFrom !== null) move(dragFrom, i);
            });

            previewWrap.appendChild(item);
        });
    }

    imagesInput.addEventListener('change', function () {
        const picked = Array.from(this.files).filter(f => ALLOWED.includes(f.type));

        if (picked.length !== this.files.length) {
            alert('Sirf JPG, PNG, WEBP images allowed hain.');
        }

        fileList = [...fileList, ...picked];
        renderPreview();
        syncInputFiles();
    });
})();
</script>
@endsection
