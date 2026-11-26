{{--
    Reusable Image Sorter
    ---------------------
    Usage:
      @include('product._image_sorter', [
          'existing' => $product->images ?? [],                     // optional (edit pages)
          'imgBase'  => asset('storage') . '/',           // optional (public URL prefix)
      ])

    Form me ye fields submit hongi:
      images[]              -> new files (already sorted)
      image_order[]         -> "old:<path>" ya "new:<n>" final order me
      image_order_present   -> flag (controller ko batata hai ki order use karna hai)
--}}
@php
    $sorterExisting = array_values(array_filter((array) ($existing ?? [])));
    $sorterBase     = $imgBase ?? (asset('storage') . '/');
@endphp

<style>
    .img-sorter-drop {
        position: relative; border: 2px dashed #d5c9b5; border-radius: 12px;
        background: #fafafa; text-align: center; padding: 16px 10px;
        transition: all .2s;
    }
    .img-sorter-drop.drag-over { border-color: #28a745; background: #f0fdf4; }
    .img-sorter-drop input[type=file] {
        position: absolute; inset: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer;
    }
    .img-sorter-drop i { font-size: 26px; color: #b8860b; }
    .img-sorter-drop .t { font-size: 13px; font-weight: 600; }
    .img-sorter-drop .s { font-size: 11px; color: #8a7a60; }

    .img-sorter-msg {
        display: none; font-size: 12px; font-weight: 500; margin-top: 6px;
        padding: 5px 10px; border-radius: 6px; color: #c0392b;
        background: #fdf0ef; border-left: 3px solid #c0392b;
    }
    .img-sorter-msg.show { display: block; }

    .img-sorter-tip { font-size: 11px; color: #8a7a60; margin-top: 8px; }

    .img-sorter-grid { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 10px; }

    .sorter-item {
        position: relative; width: 110px; height: 110px; border-radius: 12px;
        border: 2px solid #e8dcc8; background: #fff; cursor: grab;
        overflow: hidden; transition: transform .15s, box-shadow .15s, border-color .15s;
    }
    .sorter-item.is-main { border-color: #b8860b; box-shadow: 0 0 0 2px rgba(184,134,11,.25); }
    .sorter-item.dragging { opacity: .4; }
    .sorter-item.over { border-color: #28a745; transform: scale(1.05); }
    .sorter-item img { width: 100%; height: 100%; object-fit: cover; display: block; pointer-events: none; }

    .sorter-num {
        position: absolute; top: 5px; left: 5px; min-width: 22px; height: 22px;
        padding: 0 6px; border-radius: 11px; background: rgba(44,36,22,.85);
        color: #fff; font-size: 11px; font-weight: 700;
        display: flex; align-items: center; justify-content: center;
    }
    .sorter-item.is-main .sorter-num { background: #b8860b; }

    .sorter-tag {
        position: absolute; bottom: 30px; left: 0; right: 0; text-align: center;
        font-size: 9px; font-weight: 700; color: #fff; padding: 2px 0;
        background: rgba(0,0,0,.45); letter-spacing: .3px;
    }

    .sorter-actions {
        position: absolute; bottom: 0; left: 0; right: 0; display: flex;
        background: rgba(255,255,255,.95); border-top: 1px solid #e8dcc8;
    }
    .sorter-actions button {
        flex: 1; border: 0; background: transparent; padding: 3px 0;
        font-size: 14px; line-height: 1; cursor: pointer; color: #2c2416;
    }
    .sorter-actions button:hover { background: #fdf3dc; }
    .sorter-actions button[data-a="del"] { color: #c0392b; }
    .sorter-actions button:disabled { opacity: .25; cursor: default; }
</style>

<div class="img-sorter" id="imgSorter">
    <div class="img-sorter-drop" id="imgSorterDrop">
        <input type="file" id="imgSorterInput" name="images[]" multiple
               accept="image/jpeg,image/png,image/webp">
        <i class="bi bi-cloud-arrow-up"></i>
        <div class="t">Click ya drag karke images daalo</div>
        <div class="s">JPG, PNG, WebP &middot; max 299KB each</div>
    </div>

    <div class="img-sorter-msg" id="imgSorterErr"></div>

    <div class="img-sorter-tip">
        <i class="bi bi-arrows-move"></i>
        Images ko drag karke ya &lsaquo; &rsaquo; buttons se order badlo. <b>#1 = Main image</b>, #2 = doosri, aur aage aise hi.
    </div>

    <div class="img-sorter-grid" id="imgSorterGrid"></div>

    <input type="hidden" name="image_order_present" value="1">
    <div id="imgSorterHidden"></div>
</div>

<script>
(function () {
    const existing = @json($sorterExisting);
    const base     = @json($sorterBase);
    const MAX      = 299 * 1024;
    const ALLOWED  = ['image/jpeg', 'image/png', 'image/webp'];

    const input  = document.getElementById('imgSorterInput');
    const drop   = document.getElementById('imgSorterDrop');
    const grid   = document.getElementById('imgSorterGrid');
    const hidden = document.getElementById('imgSorterHidden');
    const errBox = document.getElementById('imgSorterErr');
    const form   = input.closest('form');

    const initial = existing.map(p => ({ type: 'old', path: p, url: base + p }));
    let items = initial.slice();
    let dragFrom = null;

    function showError(msgs) {
        if (!msgs.length) { errBox.classList.remove('show'); return; }
        errBox.innerHTML = msgs.map(m => '<div>' + m + '</div>').join('');
        errBox.classList.add('show');
    }

    function addFiles(fileListLike) {
        const errors = [];
        Array.from(fileListLike).forEach(file => {
            if (!ALLOWED.includes(file.type)) {
                errors.push('"' + file.name + '" - sirf JPG, PNG, WEBP allowed hai');
                return;
            }
            if (file.size > MAX) {
                errors.push('"' + file.name + '" 299KB se bada hai (' + (file.size / 1024).toFixed(2) + 'KB)');
                return;
            }
            items.push({ type: 'new', file: file, url: URL.createObjectURL(file) });
        });
        showError(errors);
        render();
    }

    function move(from, to) {
        if (from === to || to < 0 || to >= items.length) return;
        const [it] = items.splice(from, 1);
        items.splice(to, 0, it);
        render();
    }

    function remove(i) {
        items.splice(i, 1);
        showError([]);
        render();
    }

    // Input.files + hidden order fields ko items ke saath sync rakho
    function sync() {
        const dt = new DataTransfer();
        let n = 0;
        hidden.innerHTML = '';
        items.forEach(it => {
            const h = document.createElement('input');
            h.type = 'hidden';
            h.name = 'image_order[]';
            if (it.type === 'old') {
                h.value = 'old:' + it.path;
            } else {
                h.value = 'new:' + n++;
                dt.items.add(it.file);
            }
            hidden.appendChild(h);
        });
        input.files = dt.files;
    }

    function render() {
        grid.innerHTML = '';
        items.forEach((it, i) => {
            const el = document.createElement('div');
            el.className = 'sorter-item' + (i === 0 ? ' is-main' : '');
            el.draggable = true;
            el.innerHTML =
                '<img src="' + it.url + '" alt="image ' + (i + 1) + '">' +
                '<span class="sorter-num">' + (i + 1) + '</span>' +
                '<div class="sorter-tag">' + (it.type === 'old' ? (i === 0 ? 'MAIN' : 'CURRENT') : (i === 0 ? 'MAIN · NEW' : 'NEW')) + '</div>' +
                '<div class="sorter-actions">' +
                    '<button type="button" data-a="left" title="Peeche">&lsaquo;</button>' +
                    '<button type="button" data-a="right" title="Aage">&rsaquo;</button>' +
                    '<button type="button" data-a="del" title="Hatao">&times;</button>' +
                '</div>';

            el.querySelector('[data-a="left"]').disabled  = (i === 0);
            el.querySelector('[data-a="right"]').disabled = (i === items.length - 1);
            el.querySelector('[data-a="left"]').onclick   = () => move(i, i - 1);
            el.querySelector('[data-a="right"]').onclick  = () => move(i, i + 1);
            el.querySelector('[data-a="del"]').onclick    = () => remove(i);

            el.addEventListener('dragstart', e => {
                dragFrom = i;
                el.classList.add('dragging');
                e.dataTransfer.effectAllowed = 'move';
                e.dataTransfer.setData('text/plain', String(i));
            });
            el.addEventListener('dragend', () => {
                dragFrom = null;
                el.classList.remove('dragging');
                grid.querySelectorAll('.over').forEach(x => x.classList.remove('over'));
            });
            el.addEventListener('dragover', e => {
                if (dragFrom === null) return;
                e.preventDefault();
                el.classList.add('over');
            });
            el.addEventListener('dragleave', () => el.classList.remove('over'));
            el.addEventListener('drop', e => {
                e.preventDefault();
                el.classList.remove('over');
                if (dragFrom !== null) move(dragFrom, i);
            });

            grid.appendChild(el);
        });
        sync();
    }

    // File choose (click)
    input.addEventListener('change', () => addFiles(input.files));

    // File drag-drop on the upload box
    ['dragenter', 'dragover'].forEach(evt => drop.addEventListener(evt, e => {
        e.preventDefault(); drop.classList.add('drag-over');
    }));
    ['dragleave', 'drop'].forEach(evt => drop.addEventListener(evt, e => {
        e.preventDefault(); drop.classList.remove('drag-over');
    }));
    drop.addEventListener('drop', e => {
        if (e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files.length) {
            addFiles(e.dataTransfer.files);
        }
    });

    // Form Reset support
    if (form) {
        form.addEventListener('reset', () => {
            setTimeout(() => { items = initial.slice(); showError([]); render(); }, 0);
        });
    }

    render();
})();
</script>
