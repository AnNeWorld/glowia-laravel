@extends('admin.app')
@section('content')

<style>
    .image-validation-error {
        color: #c0392b; font-size: 12px; font-weight: 500; margin-top: 5px;
        padding: 5px 10px; background: #fdf0ef; border-radius: 6px;
        border-left: 3px solid #c0392b; display: none;
    }
    .image-validation-error.show { display: block; }

    .image-validation-success {
        color: #1a7a4a; font-size: 12px; font-weight: 500; margin-top: 5px;
        padding: 5px 10px; background: #eafaf1; border-radius: 6px;
        border-left: 3px solid #1a7a4a; display: none;
    }
    .image-validation-success.show { display: block; }

    .upload-drop {
        border: 2px dashed #d5c9b5; transition: all 0.3s ease; min-height: 100px;
        display: flex; flex-direction: column; align-items: center;
        justify-content: center; background: #fafafa;
    }
    .upload-drop.border-success { border-color: #28a745; background: #f0fdf4; }
    .upload-drop.border-danger  { border-color: #dc3545; background: #fdf0ef; }

    .product-block { transition: all 0.3s ease; }
    .product-block:hover { box-shadow: 0 4px 20px rgba(0,0,0,0.06); }

    .field-error { color: #dc3545; font-size: 12px; margin-top: 4px; display: none; font-weight: 500; }
    .field-error.show { display: block; }

    .is-invalid { border-color: #dc3545 !important; background: #fff8f8 !important; }
    .is-valid   { border-color: #28a745 !important; background: #f8fff8 !important; }

    .required-star { color: #dc3545; font-weight: bold; }
    .form-label { font-weight: 600; font-size: 13px; }

    /* ---------- Image sorter (per product) ---------- */
    .sort-tip { font-size: 11px; color: #6c757d; margin-top: 6px; }
    .sort-item {
        position: relative; width: 96px; border-radius: 10px;
        border: 2px solid #dee2e6; background: #fff; cursor: grab; overflow: hidden;
        transition: transform .15s, border-color .15s;
    }
    .sort-item.is-main { border-color: #198754; box-shadow: 0 0 0 2px rgba(25,135,84,.25); }
    .sort-item.dragging { opacity: .4; }
    .sort-item.over { border-color: #0d6efd; transform: scale(1.06); }

    .sort-thumb { position: relative; width: 100%; height: 92px; }
    .sort-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; pointer-events: none; }

    .sort-badge {
        position: absolute; top: 3px; left: 3px; padding: 1px 6px; border-radius: 10px;
        background: #198754; color: #fff; font-size: 10px; font-weight: 700;
    }
    .sort-del {
        position: absolute; top: 3px; right: 3px; width: 20px; height: 20px; border: 0;
        border-radius: 50%; background: rgba(220,53,69,.9); color: #fff;
        font-size: 14px; line-height: 1; cursor: pointer; padding: 0;
    }

    .sort-controls {
        display: flex; align-items: center; border-top: 1px solid #dee2e6; background: #f8f9fa;
    }
    .sort-controls button {
        flex: 0 0 24px; border: 0; background: transparent; padding: 2px 0;
        font-size: 16px; line-height: 1.2; cursor: pointer;
    }
    .sort-controls button:hover { background: #e9f7ef; }
    .sort-controls button:disabled { opacity: .25; cursor: default; }
    .sort-pos {
        flex: 1; min-width: 0; width: 100%; border: 0; border-left: 1px solid #dee2e6;
        border-right: 1px solid #dee2e6; text-align: center; font-size: 13px; font-weight: 700;
        background: #fff; padding: 2px 0; -moz-appearance: textfield;
    }
    .sort-pos::-webkit-outer-spin-button,
    .sort-pos::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
    .sort-pos:focus { outline: 2px solid #0d6efd; outline-offset: -2px; }
</style>

<div class="container-fluid py-3">

    @if ($errors->any())
        <div class="alert alert-danger">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.storeBulk') }}" method="POST" enctype="multipart/form-data" id="bulkProductForm">
        @csrf

        <div id="productsContainer"></div>

        <div class="d-flex justify-content-center my-3">
            <button type="button" id="addProductBtn" class="btn btn-outline-success">
                <i class="bi bi-plus-circle"></i> Add Another Product
            </button>
        </div>

        <div class="card">
            <div class="card-body d-flex flex-wrap gap-2 align-items-center bg-light">
                <button type="submit" class="btn btn-success" id="submitBtn">
                    <i class="bi bi-check-circle"></i> Save All Products (<span id="productCount">1</span>)
                </button>
                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Back to Products
                </a>
            </div>
        </div>
    </form>
</div>

<script>
(function () {
    const categories = @json($categories->map(fn($c) => ['id' => $c->id, 'name' => $c->name]));

    const MAX_SIZE = 299 * 1024;
    const ALLOWED  = ['image/jpeg', 'image/png', 'image/webp'];

    let uid = 0;

    const STAR = '<span class="required-star">*</span>';

    function errDiv(idx, f, msg) {
        return `<div class="field-error" id="${f}Error_${idx}"><i class="bi bi-exclamation-circle"></i> ${msg}</div>`;
    }

    function inputField(idx, col, f, label, type, opts = {}) {
        const req  = opts.req !== false;
        const step = opts.step ? ` step="${opts.step}"` : '';
        return `
        <div class="${col}">
            <label class="form-label small mb-1">${label} ${req ? STAR : ''}</label>
            <input type="${type}"${step} class="form-control form-control-sm ${req ? 'required-field' : ''}"
                   name="products[${idx}][${f}]" placeholder="${opts.ph || ''}" data-index="${idx}" data-field="${f}">
            ${req ? errDiv(idx, f, opts.msg || (label + ' is required')) : ''}
        </div>`;
    }

    function selectField(idx, col, f, label, optionsHtml, opts = {}) {
        const req = opts.req !== false;
        return `
        <div class="${col}">
            <label class="form-label small mb-1">${label} ${req ? STAR : ''}</label>
            <select class="form-select form-select-sm ${req ? 'required-field' : ''} ${opts.cls || ''}"
                    name="products[${idx}][${f}]" data-index="${idx}" data-field="${f}">
                ${optionsHtml}
            </select>
            ${req ? errDiv(idx, f, opts.msg || (label + ' is required')) : ''}
        </div>`;
    }

    function opts(list, first = '-- Select --') {
        return `<option value="">${first}</option>` + list.map(([v, t]) => `<option value="${v}">${t}</option>`).join('');
    }

    function productBlockHTML(idx) {
        const catOptions = categories.map(c => `<option value="${c.id}">${c.name}</option>`).join('');

        return `
        <div class="card mb-3 product-block" data-uid="${idx}">
            <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                <strong><i class="bi bi-box-seam"></i> Product #<span class="block-number">${idx + 1}</span></strong>
                <button type="button" class="btn btn-sm btn-outline-light remove-product-btn" style="display:none;">
                    <i class="bi bi-trash"></i> Remove
                </button>
            </div>

            <div class="card-body">

                <h6 class="text-success text-uppercase small fw-bold mb-3"><i class="bi bi-info-circle"></i> Basic Info</h6>
                <div class="row g-3 mb-3">
                    ${inputField(idx, 'col-md-3', 'name', 'Product Name', 'text', {ph: 'e.g. 22K Gold Necklace Set', msg: 'Product name is required'})}
                    ${selectField(idx, 'col-md-3', 'category_id', 'Category', `<option value="">-- Select --</option>${catOptions}`, {msg: 'Category is required'})}
                    ${inputField(idx, 'col-md-3', 'sku', 'SKU', 'text', {ph: 'SKU-2024-001'})}
                    ${inputField(idx, 'col-md-3', 'barcode', 'Barcode', 'text', {ph: '8901234567890'})}
                    ${inputField(idx, 'col-md-3', 'brand', 'Brand', 'text', {ph: 'e.g. Tanishq'})}
                    ${inputField(idx, 'col-md-3', 'hsn_code', 'HSN Code', 'text', {ph: 'e.g. 7113'})}
                    ${inputField(idx, 'col-md-3', 'video_url', 'Video URL', 'text', {req: false, ph: 'https://youtube.com/...'})}
                    ${inputField(idx, 'col-md-3', 'short_description', 'Short Description', 'text', {ph: 'Brief summary...'})}
                    <div class="col-md-6">
                        <label class="form-label small mb-1">Description ${STAR}</label>
                        <textarea class="form-control form-control-sm required-field" rows="2" name="products[${idx}][description]"
                                  placeholder="Full product description" data-index="${idx}" data-field="description"></textarea>
                        ${errDiv(idx, 'description', 'Description is required')}
                    </div>
                </div>

                <h6 class="text-success text-uppercase small fw-bold mb-3"><i class="bi bi-currency-rupee"></i> Pricing &amp; Stock</h6>
                <div class="row g-3 mb-3">
                    ${inputField(idx, 'col-md-3', 'selling_price', 'Selling Price', 'number', {step: '0.01', ph: '0.00'})}
                    ${inputField(idx, 'col-md-3', 'discount_price', 'Discount Price', 'number', {req: false, step: '0.01', ph: '0.00'})}
                    ${inputField(idx, 'col-md-3', 'cost_price', 'Cost Price', 'number', {step: '0.01', ph: '0.00'})}
                    ${inputField(idx, 'col-md-3', 'making_charge', 'Making Charge', 'number', {step: '0.01', ph: '0.00'})}
                    ${selectField(idx, 'col-md-3', 'making_charge_type', 'Charge Type',
                        opts([['fixed', 'Fixed'], ['percent', 'Percentage'], ['per_gram', 'Per Gram']], '-- Type --'))}
                    ${inputField(idx, 'col-md-3', 'gst_percent', 'GST %', 'number', {step: '0.01', ph: 'e.g. 3'})}
                    ${inputField(idx, 'col-md-3', 'stock_qty', 'Stock Qty', 'number', {ph: '0'})}
                    ${inputField(idx, 'col-md-3', 'min_stock', 'Min Stock', 'number', {ph: '0'})}
                </div>

                <h6 class="text-success text-uppercase small fw-bold mb-3"><i class="bi bi-gem"></i> Weight, Gold &amp; Diamond</h6>
                <div class="row g-3 mb-3">
                    ${inputField(idx, 'col-md-3', 'weight', 'Weight (g)', 'number', {step: '0.01', ph: '0.00'})}
                    ${inputField(idx, 'col-md-3', 'gross_weight', 'Gross Wt (g)', 'number', {step: '0.01', ph: '0.00'})}
                    ${inputField(idx, 'col-md-3', 'net_weight', 'Net Wt (g)', 'number', {step: '0.01', ph: '0.00'})}
                    ${inputField(idx, 'col-md-3', 'gold_weight', 'Gold Wt (g)', 'number', {step: '0.01', ph: '0.00'})}
                    ${inputField(idx, 'col-md-3', 'diamond_weight', 'Diamond Wt (ct)', 'number', {step: '0.01', ph: '0.00'})}
                    ${inputField(idx, 'col-md-3', 'stone_weight', 'Stone Wt (g)', 'number', {step: '0.01', ph: '0.00'})}
                    ${inputField(idx, 'col-md-3', 'gold_rate', 'Gold Rate (₹/g)', 'number', {step: '0.01', ph: '0.00'})}
                    ${selectField(idx, 'col-md-3', 'purity', 'Purity',
                        opts([['24K', '24K (99.9%)'], ['22K', '22K (91.6%)'], ['18K', '18K (75%)'], ['14K', '14K (58.3%)']]))}
                    ${inputField(idx, 'col-md-3', 'hallmark', 'Hallmark', 'text', {ph: 'BIS Hallmark No.'})}
                    ${selectField(idx, 'col-md-3', 'diamond_clarity', 'Diamond Clarity',
                        opts(['IF', 'VVS1', 'VVS2', 'VS1', 'VS2', 'SI1', 'SI2'].map(v => [v, v])))}
                    ${selectField(idx, 'col-md-3', 'diamond_color', 'Diamond Color',
                        opts(['D', 'E', 'F', 'G', 'H', 'I', 'J'].map(v => [v, v])))}
                </div>

                <h6 class="text-success text-uppercase small fw-bold mb-3"><i class="bi bi-search"></i> SEO / Meta</h6>
                <div class="row g-3 mb-3">
                    ${inputField(idx, 'col-md-4', 'meta_title', 'Meta Title', 'text', {ph: 'SEO-friendly title...'})}
                    ${inputField(idx, 'col-md-4', 'meta_keywords', 'Meta Keywords', 'text', {ph: 'gold necklace, 22k jewellery, ...'})}
                    ${inputField(idx, 'col-md-4', 'meta_description', 'Meta Description', 'text', {ph: 'Brief description...'})}
                </div>

                <h6 class="text-success text-uppercase small fw-bold mb-3"><i class="bi bi-images"></i> Media &amp; Status</h6>
                <div class="row g-3 mb-2">
                    <div class="col-md-6">
                        <label class="form-label small mb-1">Product Images ${STAR}</label>
                        <div class="border border-2 border-dashed rounded p-2 text-center position-relative upload-drop" id="dropArea_${idx}" data-index="${idx}">
                            <input type="file" name="products[${idx}][images][]" class="images-input position-absolute top-0 start-0 w-100 h-100 opacity-0"
                                   style="cursor:pointer;" accept="image/jpeg,image/png,image/webp" multiple data-index="${idx}">
                            <i class="bi bi-cloud-arrow-up text-success fs-4"></i>
                            <div class="small fw-semibold">Click or drag images here</div>
                            <div class="text-muted small">Max 299KB each. ${STAR}</div>
                        </div>
                        <div class="field-error" id="imagesError_${idx}">
                            <i class="bi bi-exclamation-circle"></i> At least one image is required (max 299KB each)
                        </div>
                        <div class="image-validation-error" id="imageValidation_${idx}">
                            <i class="bi bi-exclamation-circle"></i>
                            <span class="imageErrorText">Image size exceeds 299KB limit</span>
                        </div>
                        <div class="image-validation-success" id="imageSuccess_${idx}">
                            <i class="bi bi-check-circle"></i> All images are valid (under 299KB)
                        </div>
                        <div class="sort-tip">
                            <i class="bi bi-arrows-move"></i>
                            Order set karo: <b>number likho</b> (1, 2, 3...), ya <b>drag</b> karo, ya <b>&lsaquo; &rsaquo;</b> dabao.
                            <b>1 = Main image</b>.
                        </div>
                        <div class="d-flex flex-wrap gap-2 mt-2 preview-grid" id="previewGrid_${idx}"></div>
                    </div>
                    ${selectField(idx, 'col-md-3', 'status', 'Status', opts([['1', 'Active'], ['0', 'Inactive']]), {cls: 'status-select'})}
                    ${selectField(idx, 'col-md-3', 'payment_mode', 'Payment Mode',
                        opts([['online', 'Online Only'], ['cod_online', 'COD + Online']]), {cls: 'payment-mode-select'})}
                </div>

                <div class="row g-3 mb-2">
                    <div class="col-md-3">
                        <div class="form-check form-switch border rounded p-2 ps-4">
                            <input class="form-check-input" type="checkbox" role="switch" name="products[${idx}][is_featured]" value="1" id="isFeatured_${idx}">
                            <label class="form-check-label small" for="isFeatured_${idx}">
                                <span class="fw-semibold d-block">Featured Product</span>
                                <span class="text-muted">Show on homepage</span>
                            </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-check form-switch border rounded p-2 ps-4">
                            <input class="form-check-input" type="checkbox" role="switch" name="products[${idx}][is_trending]" value="1" id="isTrending_${idx}">
                            <label class="form-check-label small" for="isTrending_${idx}">
                                <span class="fw-semibold d-block">Trending Product</span>
                                <span class="text-muted">Show in best sellers</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="row g-3 cod-box d-none">
                    <div class="col-12">
                        <span class="badge bg-success-subtle text-success-emphasis"><i class="bi bi-cash-coin"></i> COD Settings</span>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small mb-1">Max COD Amount (₹)</label>
                        <input type="number" class="form-control form-control-sm" name="products[${idx}][cod_max_amount]" placeholder="blank = no limit">
                        <div class="text-muted small">Is price se zyada order pe COD nahi milega.</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small mb-1">COD Note</label>
                        <input type="text" class="form-control form-control-sm" name="products[${idx}][cod_note]" placeholder="e.g. COD only in select cities">
                        <div class="text-muted small">Customer ko checkout pe dikhega.</div>
                    </div>
                </div>

            </div>
        </div>`;
    }

    const container = document.getElementById('productsContainer');
    const productCountEl = document.getElementById('productCount');

    function updateNumbersAndVisibility() {
        const blocks = container.querySelectorAll('.product-block');
        blocks.forEach((block, i) => {
            block.querySelector('.block-number').textContent = i + 1;
            block.querySelector('.remove-product-btn').style.display = blocks.length > 1 ? 'inline-flex' : 'none';
        });
        productCountEl.textContent = blocks.length;
    }

    function validateEl(el, idx) {
        const error = document.getElementById(el.dataset.field + 'Error_' + idx);
        const ok = el.value.trim() !== '';
        el.classList.toggle('is-invalid', !ok);
        el.classList.toggle('is-valid', ok);
        if (error) error.classList.toggle('show', !ok);
        return ok;
    }

    function initBlock(block) {
        const idx = block.dataset.uid;

        const paymentSelect = block.querySelector('.payment-mode-select');
        const codBox = block.querySelector('.cod-box');
        function toggleCod() { codBox.classList.toggle('d-none', paymentSelect.value !== 'cod_online'); }
        paymentSelect.addEventListener('change', toggleCod);
        toggleCod();

        block.querySelectorAll('input.required-field, textarea.required-field').forEach(el => {
            el.addEventListener('blur',  () => validateEl(el, idx));
            el.addEventListener('input', () => { if (el.value.trim() !== '') validateEl(el, idx); });
        });
        block.querySelectorAll('select.required-field').forEach(el => {
            el.addEventListener('change', () => validateEl(el, idx));
        });

        /* ============================================================
         |  IMAGES: upload + validation + ORDER (number / drag / arrows)
         |  fileList ka order hi server ko jata hai -> index 0 = Main
         ============================================================ */
        const dropArea    = block.querySelector('.upload-drop');
        const fileInput   = block.querySelector('.images-input');
        const previewGrid = document.getElementById('previewGrid_' + idx);
        const errorMsg    = document.getElementById('imageValidation_' + idx);
        const successMsg  = document.getElementById('imageSuccess_' + idx);
        const errorText   = errorMsg.querySelector('.imageErrorText');
        const imagesError = document.getElementById('imagesError_' + idx);

        let fileList = [];
        let dragFrom = null;
        const urlCache = new WeakMap();   // har file ka preview URL ek hi baar banega

        function urlFor(file) {
            if (!urlCache.has(file)) urlCache.set(file, URL.createObjectURL(file));
            return urlCache.get(file);
        }

        function validateImageCount() {
            const ok = fileList.length > 0;
            dropArea.classList.toggle('is-invalid', !ok);
            imagesError.classList.toggle('show', !ok);
            return ok;
        }

        // input.files ko fileList ke order me rakho
        function syncInputFiles() {
            const dt = new DataTransfer();
            fileList.forEach(f => dt.items.add(f));
            fileInput.files = dt.files;
            validateImageCount();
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
            if (fileList.length === 0) {
                successMsg.classList.remove('show');
                dropArea.classList.remove('border-danger');
            }
        }

        function renderPreview() {
            previewGrid.innerHTML = '';
            const total = fileList.length;

            fileList.forEach((file, i) => {
                const item = document.createElement('div');
                item.className = 'sort-item' + (i === 0 ? ' is-main' : '');
                item.draggable = true;
                item.innerHTML = `
                    <div class="sort-thumb">
                        <img src="${urlFor(file)}" alt="preview ${i + 1}">
                        ${i === 0 ? '<span class="sort-badge">MAIN</span>' : ''}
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

                // ---- Number input: type karke position set karo ----
                pos.addEventListener('focus', () => { item.draggable = false; pos.select(); });
                pos.addEventListener('blur',  () => { item.draggable = true; });
                pos.addEventListener('keydown', e => { if (e.key === 'Enter') { e.preventDefault(); pos.blur(); } });
                pos.addEventListener('change', () => {
                    let n = parseInt(pos.value, 10);
                    if (isNaN(n)) { renderPreview(); return; }
                    n = Math.max(1, Math.min(total, n));
                    move(i, n - 1);
                });

                // ---- Drag & drop ----
                item.addEventListener('dragstart', e => {
                    dragFrom = i;
                    item.classList.add('dragging');
                    e.dataTransfer.effectAllowed = 'move';
                    e.dataTransfer.setData('text/plain', String(i));
                });
                item.addEventListener('dragend', () => {
                    dragFrom = null;
                    item.classList.remove('dragging');
                    previewGrid.querySelectorAll('.over').forEach(x => x.classList.remove('over'));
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

                previewGrid.appendChild(item);
            });
        }

        function validateAndAddFiles(newFiles) {
            const validFiles = [];
            const errors = [];

            errorMsg.classList.remove('show');
            successMsg.classList.remove('show');
            dropArea.classList.remove('border-danger');

            for (const file of Array.from(newFiles)) {
                if (!ALLOWED.includes(file.type)) {
                    errors.push(`"${file.name}" - Only JPG, PNG, WEBP images are allowed`);
                    continue;
                }
                if (file.size > MAX_SIZE) {
                    errors.push(`Image "${file.name}" exceeds 299KB limit (${(file.size / 1024).toFixed(2)}KB)`);
                    continue;
                }
                validFiles.push(file);
            }

            if (errors.length) {
                errorText.innerHTML = errors.join('<br>');
                errorMsg.classList.add('show');
                dropArea.classList.add('border-danger');
            } else if (validFiles.length) {
                successMsg.classList.add('show');
            }

            if (validFiles.length) {
                fileList = [...fileList, ...validFiles];
                renderPreview();
            }
            syncInputFiles();
        }

        fileInput.addEventListener('change', e => validateAndAddFiles(e.target.files));

        ['dragenter', 'dragover'].forEach(evt => {
            dropArea.addEventListener(evt, e => { e.preventDefault(); e.stopPropagation(); dropArea.classList.add('border-success'); });
        });
        ['dragleave', 'drop'].forEach(evt => {
            dropArea.addEventListener(evt, e => { e.preventDefault(); e.stopPropagation(); dropArea.classList.remove('border-success'); });
        });
        dropArea.addEventListener('drop', e => {
            const dt = e.dataTransfer;
            if (dt && dt.files && dt.files.length) validateAndAddFiles(dt.files);
        });

        block.querySelector('.remove-product-btn').addEventListener('click', () => {
            block.remove();
            updateNumbersAndVisibility();
        });
    }

    function addProduct() {
        const wrapper = document.createElement('div');
        wrapper.innerHTML = productBlockHTML(uid);
        const block = wrapper.firstElementChild;
        container.appendChild(block);
        initBlock(block);
        uid++;
        updateNumbersAndVisibility();
        return block;
    }

    document.getElementById('bulkProductForm').addEventListener('submit', function (e) {
        let isValid = true;

        container.querySelectorAll('.product-block').forEach(block => {
            const idx = block.dataset.uid;

            block.querySelectorAll('input.required-field, textarea.required-field, select.required-field').forEach(el => {
                if (!validateEl(el, idx)) isValid = false;
            });

            const fileInput   = block.querySelector('.images-input');
            const imagesError = document.getElementById('imagesError_' + idx);
            const dropArea    = block.querySelector('.upload-drop');
            const ok = fileInput.files.length > 0;
            dropArea.classList.toggle('is-invalid', !ok);
            if (imagesError) imagesError.classList.toggle('show', !ok);
            if (!ok) isValid = false;
        });

        if (!isValid) {
            e.preventDefault();
            alert('⚠️ Please fill in all required fields (marked with *) for all products.');
        }
    });

    document.getElementById('addProductBtn').addEventListener('click', addProduct);

    addProduct();

})();
</script>

@endsection