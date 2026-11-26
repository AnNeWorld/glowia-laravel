@extends('admin.app')

@section('content')

<style>
    .stat-card {
        border: 0;
        border-radius: 16px;
        color: #fff;
        position: relative;
        overflow: hidden;
        transition: transform .25s ease, box-shadow .25s ease;
    }
    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px rgba(0,0,0,.18) !important;
    }
    .stat-card::after {
        content: '';
        position: absolute;
        right: -30px;
        top: -30px;
        width: 110px;
        height: 110px;
        background: rgba(255,255,255,.15);
        border-radius: 50%;
    }
    .stat-card .stat-label { color: rgba(255,255,255,.85); }
    .stat-card .stat-icon {
        position: absolute;
        right: 16px;
        bottom: 10px;
        font-size: 2rem;
        opacity: .3;
        z-index: 1;
    }
    .grad-total   { background: linear-gradient(135deg, #dc3545, #8e0e1c); }
    .grad-gold    { background: linear-gradient(135deg, #f7b733, #fc4a1a); }
    .grad-diamond { background: linear-gradient(135deg, #36d1dc, #5b86e5); }
    .grad-bridal  { background: linear-gradient(135deg, #ff6a95, #c2185b); }

    .table-card {
        border: 0;
        border-radius: 16px;
        overflow: hidden;
        border-top: 5px solid transparent;
        border-image: linear-gradient(90deg, #dc3545, #ff6a95, #f7b733) 1;
    }
    .table-card thead {
        background: linear-gradient(90deg, #fff1f2, #ffe4e8) !important;
    }
    .table-card thead th { background: transparent !important; }
</style>

<div class="container-fluid py-4">

    {{-- Header --}}
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
        <div class="d-flex align-items-center gap-2">
            <div class="bg-danger bg-opacity-25 rounded-3 d-flex align-items-center justify-content-center" style="width:42px;height:42px;">
                <i class="fa-solid fa-gem text-danger"></i>
            </div>
            <div>
                <h4 class="mb-0 fw-bold">Jewellery Enquiries</h4>
                <small class="text-muted">Admin Panel</small>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <select class="form-select form-select-sm" id="typeFilter" style="width:160px;" onchange="filterTable()">
                <option value="">All Types</option>
                <option value="Gold">Gold</option>
                <option value="Diamond">Diamond</option>
                <option value="Silver">Silver</option>
                <option value="Bridal">Bridal</option>
            </select>
            <div class="input-group" style="width:220px;">
                <span class="input-group-text bg-white"><i class="fa-solid fa-magnifying-glass"></i></span>
                <input type="text" class="form-control" id="searchInput" placeholder="Search enquiries..." oninput="filterTable()">
            </div>
            <span class="badge bg-danger" id="countBadge">{{ $contacts->count() }} Records</span>
        </div>
    </div>

    {{-- Stats --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card stat-card grad-total shadow-sm h-100">
                <div class="card-body">
                    <div class="stat-label text-uppercase small mb-1">Total Enquiries</div>
                    <div class="fs-3 fw-bold">{{ $contacts->count() }}</div>
                    <i class="fa-solid fa-envelope-open-text stat-icon"></i>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card grad-gold shadow-sm h-100">
                <div class="card-body">
                    <div class="stat-label text-uppercase small mb-1">Gold</div>
                    <div class="fs-3 fw-bold">{{ $contacts->where('jewellery_type','Gold Jewellery')->count() }}</div>
                    <i class="fa-solid fa-coins stat-icon"></i>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card grad-diamond shadow-sm h-100">
                <div class="card-body">
                    <div class="stat-label text-uppercase small mb-1">Diamond</div>
                    <div class="fs-3 fw-bold">{{ $contacts->where('jewellery_type','Diamond Jewellery')->count() }}</div>
                    <i class="fa-solid fa-gem stat-icon"></i>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card grad-bridal shadow-sm h-100">
                <div class="card-body">
                    <div class="stat-label text-uppercase small mb-1">Bridal</div>
                    <div class="fs-3 fw-bold">{{ $contacts->where('jewellery_type','Bridal Jewellery')->count() }}</div>
                    <i class="fa-solid fa-ring stat-icon"></i>
                </div>
            </div>
        </div>
    </div>

    <hr>

    {{-- Table --}}
    <div class="card table-card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>City</th>
                        <th>Jewellery</th>
                        <th>Budget</th>
                        <th>Message</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    @forelse($contacts as $contact)
                    @php
                        $typeWord = explode(' ', $contact->jewellery_type)[0];
                    @endphp
                    <tr data-type="{{ $typeWord }}">
                        <td><span class="badge bg-light text-dark border row-num">00</span></td>
                        <td class="fw-medium">{{ $contact->name }}</td>
                        <td>{{ $contact->phone }}</td>
                        <td class="text-danger">{{ $contact->email }}</td>
                        <td>{{ $contact->city }}</td>
                        <td><span class="badge bg-danger">{{ $typeWord }}</span></td>
                        <td><span class="badge bg-light text-dark border">{{ $contact->budget }}</span></td>
                        <td class="text-truncate" style="max-width:180px;">{{ Str::limit($contact->message, 60) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-5">
                            No enquiries found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- JS Pagination --}}
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mt-3">
        <small class="text-muted" id="pageInfo"></small>
        <nav>
            <ul class="pagination pagination-sm mb-0" id="paginationControls"></ul>
        </nav>
    </div>

</div>

<script>
const rowsPerPage = 10;
let currentPage = 1;

function getVisibleRows() {
    const q = document.getElementById('searchInput').value.toLowerCase();
    const type = document.getElementById('typeFilter').value;
    return Array.from(document.querySelectorAll('#tableBody tr[data-type]')).filter(row => {
        const matchesText = row.textContent.toLowerCase().includes(q);
        const matchesType = !type || row.dataset.type === type;
        return matchesText && matchesType;
    });
}

function filterTable() {
    currentPage = 1;
    renderTable();
}

function renderTable() {
    const allRows = Array.from(document.querySelectorAll('#tableBody tr[data-type]'));
    const filtered = getVisibleRows();
    const totalPages = Math.max(1, Math.ceil(filtered.length / rowsPerPage));
    if (currentPage > totalPages) currentPage = totalPages;

    const start = (currentPage - 1) * rowsPerPage;
    const end = start + rowsPerPage;

    allRows.forEach(row => row.style.display = 'none');
    filtered.forEach((row, i) => {
        if (i >= start && i < end) {
            row.style.display = '';
            row.querySelector('.row-num').textContent = String(i + 1).padStart(2, '0');
        }
    });

    document.getElementById('countBadge').textContent = filtered.length + ' Record' + (filtered.length !== 1 ? 's' : '');
    document.getElementById('pageInfo').textContent = filtered.length
        ? `Showing ${start + 1}-${Math.min(end, filtered.length)} of ${filtered.length}`
        : 'No records';

    renderPagination(totalPages);
}

function renderPagination(totalPages) {
    const ul = document.getElementById('paginationControls');
    ul.innerHTML = '';

    const makeItem = (label, page, disabled = false, active = false) => {
        const li = document.createElement('li');
        li.className = `page-item ${disabled ? 'disabled' : ''} ${active ? 'active' : ''}`;
        const a = document.createElement('a');
        a.className = `page-link ${active ? 'bg-danger border-danger text-white' : 'text-danger'}`;
        a.href = 'javascript:void(0);';
        a.textContent = label;
        a.onclick = () => { if (!disabled) { currentPage = page; renderTable(); } };
        li.appendChild(a);
        return li;
    };

    ul.appendChild(makeItem('«', currentPage - 1, currentPage === 1));
    for (let p = 1; p <= totalPages; p++) {
        ul.appendChild(makeItem(p, p, false, p === currentPage));
    }
    ul.appendChild(makeItem('»', currentPage + 1, currentPage === totalPages));
}

document.addEventListener('DOMContentLoaded', renderTable);
</script>

@endsection