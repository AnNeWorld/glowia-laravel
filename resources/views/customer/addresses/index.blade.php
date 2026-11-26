@extends('layout.app')

@section('content')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
/* =============================================
   USER DASHBOARD SHELL (same as my-orders / profile)
============================================= */
.dashboard-wrap{
    display: flex;
    align-items: flex-start;
    gap: 1.8rem;
    padding-top: 1.5rem;
}
.dashboard-sidebar{
    flex: 0 0 250px;
    background: #fff;
    border-radius: 1.25rem;
    border: 1px solid #eef2f6;
    overflow: hidden;
    position: sticky;
    top: 90px;
}
.sidebar-user{
    padding: 1.6rem 1.2rem;
    text-align: center;
    border-bottom: 1px solid #eef2f6;
    background: linear-gradient(160deg, #faf8f5, #fff);
}
.sidebar-avatar{
    width: 62px; height: 62px; border-radius: 50%;
    background: #c9a84c; color: #fff;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.5rem; font-weight: 700;
    margin: 0 auto 10px;
}
.sidebar-name{ font-weight: 700; font-size: 0.95rem; color: #1e293b; }
.sidebar-email{ font-size: 0.72rem; color: #5b6e8c; margin-top: 2px; word-break: break-all; }

.dashboard-nav{ list-style: none; margin: 0; padding: 0.6rem 0; }
.dashboard-nav a{
    display: flex; align-items: center; gap: 10px;
    padding: 0.75rem 1.2rem;
    color: #475569; text-decoration: none;
    font-size: 0.85rem; font-weight: 500;
    border-left: 3px solid transparent;
    transition: 0.2s;
}
.dashboard-nav a i{ width: 18px; text-align: center; color: #94a3b8; }
.dashboard-nav a:hover{ background: #faf8f5; color: #a0782e; }
.dashboard-nav a.active{
    background: #faf8f5; color: #a0782e; font-weight: 700;
    border-left-color: #c9a84c;
}
.dashboard-nav a.active i{ color: #c9a84c; }
.dashboard-nav a.logout-link{ color: #b91c1c; border-top: 1px solid #eef2f6; margin-top: 6px; }
.dashboard-nav a.logout-link i{ color: #e24b4a; }

.dashboard-main{ flex: 1; min-width: 0; }
.dashboard-page-title{
    font-size: 1.35rem;
    font-weight: 800;
    color: #0f172a;
    margin-bottom: 0.2rem;
}
.dashboard-page-sub{
    font-size: 0.8rem;
    color: #5b6e8c;
    margin-bottom: 0.4rem;
}

@media (max-width: 860px){
    .dashboard-wrap{ flex-direction: column; gap: 1rem; padding-top: 0.8rem; }
    .dashboard-sidebar{ position: static; width: 100%; flex: none; }
    .sidebar-user{ padding: 1.1rem 1rem; }
    .dashboard-nav{ display: flex; overflow-x: auto; padding: 0.5rem 0.4rem; gap: 4px; }
    .dashboard-nav a{
        flex: 0 0 auto; white-space: nowrap;
        border-left: none; border-bottom: 3px solid transparent;
        padding: 0.6rem 1rem;
    }
    .dashboard-nav a.active{ border-left: none; border-bottom-color: #c9a84c; }
    .dashboard-nav a.logout-link{ border-top: none; margin-top: 0; }
}

/* =============================================
   ADDRESSES PAGE
============================================= */
.addr-alert{
    border-radius: 1rem;
    padding: 0.9rem 1.2rem;
    font-size: 0.82rem;
    font-weight: 500;
    margin-bottom: 1.2rem;
}
.addr-alert.success{ background: #d1fae5; color: #065f46; }
.addr-alert.error{ background: #fee2e2; color: #b91c1c; }

.addr-top-row{
    display: flex;
    justify-content: flex-end;
    margin: 1.4rem 0 1rem;
}

.addr-add-btn{
    border: none;
    border-radius: 2rem;
    padding: 0.65rem 1.4rem;
    background: linear-gradient(120deg, #a0782e, #c9a84c 50%, #e0c179);
    color: #221a0c;
    font-weight: 700;
    font-size: 0.8rem;
    letter-spacing: 0.02em;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: 0.2s;
}
.addr-add-btn:hover{ transform: translateY(-1px); box-shadow: 0 10px 22px -10px rgba(160,120,46,0.5); }

.addr-form-card{
    background: #fff;
    border-radius: 1.5rem;
    border: 1px solid #eef2f6;
    padding: 1.8rem;
    margin-bottom: 1.5rem;
    display: none;
}
.addr-form-card.is-open{ display: block; }

.addr-form-title{
    font-size: 1rem;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 1.2rem;
}

.addr-form-label{
    font-size: 0.72rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: #5b6e8c;
    margin-bottom: 0.4rem;
    display: block;
}

.addr-form-control{
    width: 100%;
    height: 46px;
    border-radius: 0.9rem;
    border: 1px solid #dfe4ea;
    background: #fff;
    padding: 0 1rem;
    font-size: 0.86rem;
    color: #1e293b;
    transition: 0.2s;
}
.addr-form-control:focus{
    outline: none;
    border-color: #c9a84c;
    box-shadow: 0 0 0 3px rgba(201,168,76,0.16);
}
textarea.addr-form-control{ height: 80px; padding: 0.6rem 1rem; resize: vertical; }

.addr-field-error{ color: #b91c1c; font-size: 0.72rem; margin-top: 4px; }

.addr-checkbox-row{
    display: flex;
    align-items: center;
    gap: 8px;
    margin-top: 0.4rem;
    font-size: 0.82rem;
    color: #475569;
}

.addr-form-actions{
    display: flex;
    gap: 10px;
    margin-top: 1.4rem;
}

.addr-save-btn{
    border: none;
    border-radius: 2rem;
    padding: 0.7rem 1.6rem;
    background: linear-gradient(120deg, #a0782e, #c9a84c 50%, #e0c179);
    color: #221a0c;
    font-weight: 700;
    font-size: 0.8rem;
    cursor: pointer;
}
.addr-cancel-btn{
    border: 1px solid #dfe4ea;
    border-radius: 2rem;
    padding: 0.7rem 1.6rem;
    background: #fff;
    color: #475569;
    font-weight: 600;
    font-size: 0.8rem;
    cursor: pointer;
}

.addr-grid{
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 1.2rem;
}

.addr-card{
    background: #fff;
    border-radius: 1.25rem;
    border: 1px solid #eef2f6;
    padding: 1.4rem;
    position: relative;
    transition: 0.2s;
}
.addr-card.is-default{ border-color: #c9a84c; box-shadow: 0 4px 16px -8px rgba(201,168,76,0.35); }

.addr-card-top{
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 0.6rem;
}

.addr-label-tag{
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: #a0782e;
    background: #faf8f5;
    padding: 0.25rem 0.7rem;
    border-radius: 2rem;
}

.addr-default-badge{
    font-size: 0.65rem;
    font-weight: 700;
    text-transform: uppercase;
    color: #065f46;
    background: #d1fae5;
    padding: 0.2rem 0.6rem;
    border-radius: 2rem;
}

.addr-card-name{ font-weight: 700; font-size: 0.95rem; color: #1e293b; margin-bottom: 2px; }
.addr-card-phone{ font-size: 0.78rem; color: #5b6e8c; margin-bottom: 8px; }
.addr-card-text{ font-size: 0.82rem; color: #475569; line-height: 1.5; margin-bottom: 1rem; }

.addr-card-actions{
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    border-top: 1px solid #f0f2f5;
    padding-top: 0.9rem;
}

.addr-mini-btn{
    border: 1px solid #dfe4ea;
    border-radius: 2rem;
    padding: 0.35rem 0.9rem;
    background: #fff;
    color: #1e293b;
    font-size: 0.72rem;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    cursor: pointer;
    transition: 0.2s;
}
.addr-mini-btn:hover{ border-color: #c9a84c; color: #a0782e; }
.addr-mini-btn.danger{ color: #b91c1c; border-color: #fee2e2; }
.addr-mini-btn.danger:hover{ background: #fef2f2; }

.addr-empty-state{
    background: #fff;
    border-radius: 1.5rem;
    text-align: center;
    padding: 3rem 2rem;
    border: 1px solid #eef2f6;
}

@media (max-width: 640px){
    .addr-form-card{ padding: 1.2rem; }
}
</style>

@php
    $addrCustomer = null;
    if (session('customer_id') && class_exists(\App\Models\CustomerAccount::class)) {
        $addrCustomer = \App\Models\CustomerAccount::find(session('customer_id'));
    }
    $addrInitial = $addrCustomer && $addrCustomer->name ? strtoupper(substr($addrCustomer->name, 0, 1)) : 'U';
@endphp

<div class="dashboard-wrap">

    <aside class="dashboard-sidebar">
        <div class="sidebar-user">
            <div class="sidebar-avatar">{{ $addrInitial }}</div>
            <div class="sidebar-name">{{ $addrCustomer->name ?? 'My Account' }}</div>
            @if($addrCustomer && $addrCustomer->email)
                <div class="sidebar-email">{{ $addrCustomer->email }}</div>
            @endif
        </div>

        <ul class="dashboard-nav">
            <li>
                <a href="{{ route('home') }}">
                    <i class="fas fa-house"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="{{ route('my.orders') }}">
                    <i class="fas fa-box"></i> My Orders
                </a>
            </li>
            <li>
                <a href="{{ route('wishlist.index') }}">
                    <i class="fas fa-heart"></i> Wishlist
                </a>
            </li>
            <li>
                <a href="{{ route('customer.addresses') }}" class="active">
                    <i class="fas fa-location-dot"></i> Addresses
                </a>
            </li>
            <li>
                <a href="{{ Route::has('customer.profile') ? route('customer.profile') : '#' }}">
                    <i class="fas fa-user"></i> Profile Settings
                </a>
            </li>
            <li>
                <a href="{{ Route::has('logout') ? route('logout') : '#' }}" class="logout-link"
                   @if(Route::has('logout')) onclick="event.preventDefault(); document.getElementById('dashLogoutForm').submit();" @endif>
                    <i class="fas fa-right-from-bracket"></i> Logout
                </a>
            </li>
        </ul>
    </aside>

    @if(Route::has('logout'))
    <form id="dashLogoutForm" action="{{ route('logout') }}" method="POST" style="display:none;">
        @csrf
    </form>
    @endif

    <div class="dashboard-main">

        <div class="dashboard-page-title">My Addresses</div>
        <div class="dashboard-page-sub">Save as many addresses as you like and pick one at checkout.</div>

        @if(session('success'))
            <div class="addr-alert success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="addr-alert error"><i class="fas fa-triangle-exclamation"></i> {{ session('error') }}</div>
        @endif

        <div class="addr-top-row">
            <button type="button" class="addr-add-btn" id="toggleAddForm">
                <i class="fas fa-plus"></i> Add New Address
            </button>
        </div>

        <!-- ADD ADDRESS FORM -->
        <div class="addr-form-card {{ $errors->any() && !old('_editing') ? 'is-open' : '' }}" id="addAddressForm">
            <div class="addr-form-title">Add New Address</div>

            <form action="{{ route('customer.addresses.store') }}" method="POST">
                @csrf

                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="addr-form-label">Label</label>
                        <input type="text" name="label" class="addr-form-control" placeholder="Home / Work / Other" value="{{ old('label') }}">
                    </div>

                    <div class="col-md-4">
                        <label class="addr-form-label">Full Name</label>
                        <input type="text" name="full_name" class="addr-form-control" value="{{ old('full_name') }}" required>
                        @error('full_name') <div class="addr-field-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="addr-form-label">Mobile Number</label>
                        <input type="text" name="phone" class="addr-form-control" value="{{ old('phone') }}" required>
                        @error('phone') <div class="addr-field-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <label class="addr-form-label">Full Address</label>
                        <textarea name="address" class="addr-form-control" required>{{ old('address') }}</textarea>
                        @error('address') <div class="addr-field-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="addr-form-label">City</label>
                        <input type="text" name="city" class="addr-form-control" value="{{ old('city') }}" required>
                        @error('city') <div class="addr-field-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="addr-form-label">State</label>
                        <input type="text" name="state" class="addr-form-control" value="{{ old('state') }}" required>
                        @error('state') <div class="addr-field-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="addr-form-label">Pincode</label>
                        <input type="text" name="pincode" class="addr-form-control" value="{{ old('pincode') }}" required>
                        @error('pincode') <div class="addr-field-error">{{ $message }}</div> @enderror
                    </div>

                </div>

                <label class="addr-checkbox-row">
                    <input type="checkbox" name="make_default" value="1">
                    Set as default address
                </label>

                <div class="addr-form-actions">
                    <button type="submit" class="addr-save-btn"><i class="fas fa-floppy-disk"></i> Save Address</button>
                    <button type="button" class="addr-cancel-btn" id="cancelAddForm">Cancel</button>
                </div>

            </form>
        </div>

        <!-- EDIT FORMS (one per address, hidden until "Edit" clicked) -->
        @foreach($addresses as $addr)
        <div class="addr-form-card" id="editForm{{ $addr->id }}">
            <div class="addr-form-title">Edit Address</div>

            <form action="{{ route('customer.addresses.update', $addr->id) }}" method="POST">
                @csrf

                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="addr-form-label">Label</label>
                        <input type="text" name="label" class="addr-form-control" value="{{ $addr->label }}">
                    </div>

                    <div class="col-md-4">
                        <label class="addr-form-label">Full Name</label>
                        <input type="text" name="full_name" class="addr-form-control" value="{{ $addr->full_name }}" required>
                    </div>

                    <div class="col-md-4">
                        <label class="addr-form-label">Mobile Number</label>
                        <input type="text" name="phone" class="addr-form-control" value="{{ $addr->phone }}" required>
                    </div>

                    <div class="col-12">
                        <label class="addr-form-label">Full Address</label>
                        <textarea name="address" class="addr-form-control" required>{{ $addr->address }}</textarea>
                    </div>

                    <div class="col-md-4">
                        <label class="addr-form-label">City</label>
                        <input type="text" name="city" class="addr-form-control" value="{{ $addr->city }}" required>
                    </div>

                    <div class="col-md-4">
                        <label class="addr-form-label">State</label>
                        <input type="text" name="state" class="addr-form-control" value="{{ $addr->state }}" required>
                    </div>

                    <div class="col-md-4">
                        <label class="addr-form-label">Pincode</label>
                        <input type="text" name="pincode" class="addr-form-control" value="{{ $addr->pincode }}" required>
                    </div>

                </div>

                <label class="addr-checkbox-row">
                    <input type="checkbox" name="make_default" value="1" {{ $addr->is_default ? 'checked' : '' }}>
                    Set as default address
                </label>

                <div class="addr-form-actions">
                    <button type="submit" class="addr-save-btn"><i class="fas fa-floppy-disk"></i> Update Address</button>
                    <button type="button" class="addr-cancel-btn" onclick="toggleEdit({{ $addr->id }})">Cancel</button>
                </div>

            </form>
        </div>
        @endforeach

        <!-- ADDRESS LIST -->
        @if($addresses->count())

            <div class="addr-grid">
                @foreach($addresses as $addr)
                <div class="addr-card {{ $addr->is_default ? 'is-default' : '' }}">
                    <div class="addr-card-top">
                        <span class="addr-label-tag"><i class="fas fa-tag"></i> {{ $addr->label }}</span>
                        @if($addr->is_default)
                            <span class="addr-default-badge">Default</span>
                        @endif
                    </div>

                    <div class="addr-card-name">{{ $addr->full_name }}</div>
                    <div class="addr-card-phone"><i class="fas fa-phone"></i> {{ $addr->phone }}</div>
                    <div class="addr-card-text">
                        {{ $addr->address }}<br>
                        {{ $addr->city }}, {{ $addr->state }} - {{ $addr->pincode }}
                    </div>

                    <div class="addr-card-actions">
                        @if(!$addr->is_default)
                        <a href="{{ route('customer.addresses.default', $addr->id) }}" class="addr-mini-btn">
                            <i class="fas fa-star"></i> Set Default
                        </a>
                        @endif

                        <button type="button" class="addr-mini-btn" onclick="toggleEdit({{ $addr->id }})">
                            <i class="fas fa-pen"></i> Edit
                        </button>

                        <a href="{{ route('customer.addresses.delete', $addr->id) }}"
                           class="addr-mini-btn danger"
                           onclick="return confirm('Delete this address?')">
                            <i class="fas fa-trash-alt"></i> Delete
                        </a>
                    </div>
                </div>
                @endforeach
            </div>

        @else

            <div class="addr-empty-state">
                <i class="fas fa-location-dot" style="font-size: 2.5rem; color: #cbd5e1;"></i>
                <h3 style="margin: 1rem 0 0.5rem; font-size: 1.3rem;">No saved addresses yet</h3>
                <p style="color: #5b6e8c;">Add your first delivery address to speed up checkout.</p>
            </div>

        @endif

    </div>
</div>

<script>
    (function(){
        var addForm = document.getElementById('addAddressForm');
        var toggleBtn = document.getElementById('toggleAddForm');
        var cancelBtn = document.getElementById('cancelAddForm');

        toggleBtn.addEventListener('click', function(){
            addForm.classList.toggle('is-open');
        });

        cancelBtn.addEventListener('click', function(){
            addForm.classList.remove('is-open');
        });
    })();

    function toggleEdit(id){
        var el = document.getElementById('editForm' + id);
        if(!el) return;
        el.classList.toggle('is-open');
        if(el.classList.contains('is-open')){
            el.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    }
</script>

@endsection