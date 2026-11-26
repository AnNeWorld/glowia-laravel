@extends('layout.app')

@section('content')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css">

<style>
/* Page heading */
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

/* flash when a field gets auto-filled from the map */
.addr-form-control.just-filled{
    border-color: #c9a84c;
    background: #fffaf0;
    box-shadow: 0 0 0 3px rgba(201,168,76,0.16);
}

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

/* =============================================
   MAP PICKER
============================================= */
.addr-map-box{
    border: 1px solid #eadfc4;
    background: #fffdf8;
    border-radius: 1.1rem;
    padding: 1rem;
    margin-bottom: 1.4rem;
    isolation: isolate; /* keeps Leaflet's z-index layers below the sticky header */
}
.addr-map-head{
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 0.8rem;
}
.addr-map-head .ico{
    width: 36px; height: 36px; border-radius: 11px;
    background: #f7f0dd; color: #a0782e;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}
.addr-map-head strong{ display: block; font-size: 0.9rem; color: #1e293b; }
.addr-map-head span{ font-size: 0.74rem; color: #5b6e8c; }

.addr-map-tools{
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    margin-bottom: 0.8rem;
}
.addr-geo-btn{
    border: none;
    border-radius: 0.8rem;
    height: 42px;
    padding: 0 1.1rem;
    background: #1a1a1a;
    color: #fff;
    font-size: 0.78rem;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    transition: 0.2s;
    flex-shrink: 0;
}
.addr-geo-btn i{ color: #e8c97a; }
.addr-geo-btn:hover{ background: #a0782e; }
.addr-geo-btn:disabled{ opacity: .7; cursor: progress; }

.addr-map-search{
    display: flex;
    flex: 1;
    min-width: 200px;
}
.addr-map-search input{
    flex: 1;
    min-width: 0;
    height: 42px;
    border: 1px solid #dfe4ea;
    border-right: none;
    border-radius: 0.8rem 0 0 0.8rem;
    padding: 0 0.9rem;
    font-size: 0.84rem;
    background: #fff;
    outline: none;
}
.addr-map-search input:focus{ border-color: #c9a84c; }
.addr-map-search button{
    width: 46px;
    height: 42px;
    border: 1px solid #dfe4ea;
    border-radius: 0 0.8rem 0.8rem 0;
    background: #faf8f5;
    color: #a0782e;
    cursor: pointer;
}
.addr-map-search button:hover{ background: #f3ead2; }

#addrMap{
    height: 300px;
    border-radius: 0.9rem;
    border: 1px solid #eadfc4;
    background: #eef1ec;
    z-index: 0;
}
.addr-map-status{
    font-size: 0.78rem;
    color: #5b6e8c;
    margin-top: 0.7rem;
    display: flex;
    align-items: center;
    gap: 7px;
    min-height: 18px;
}
.addr-map-status.loading{ color: #a0782e; }
.addr-map-status.success{ color: #065f46; }
.addr-map-status.error{ color: #b91c1c; }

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
    #addrMap{ height: 260px; }
    .addr-geo-btn{ width: 100%; justify-content: center; }
}
</style>

<div class="account-layout">

    {{-- Sidebar (shared across all account pages) --}}
    @include('partials.account-sidebar')

    <div class="account-main">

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

            <!-- MAP PICKER: fills the address fields below automatically -->
            <div class="addr-map-box">
                <div class="addr-map-head">
                    <div class="ico"><i class="fas fa-map-location-dot"></i></div>
                    <div>
                        <strong>Pick your location on the map</strong>
                        <span>Use your current location, search a place, or drag the pin. The address fills in automatically.</span>
                    </div>
                </div>

                <div class="addr-map-tools">
                    <button type="button" class="addr-geo-btn" id="useMyLocation">
                        <i class="fas fa-location-crosshairs"></i> Use my current location
                    </button>
                    <div class="addr-map-search">
                        <input type="text" id="mapSearchInput" placeholder="Search area, landmark or pincode" autocomplete="off">
                        <button type="button" id="mapSearchBtn" aria-label="Search"><i class="fas fa-magnifying-glass"></i></button>
                    </div>
                </div>

                <div id="addrMap"></div>

                <div class="addr-map-status" id="addrMapStatus" role="status"></div>
            </div>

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
                        <textarea name="address" id="addAddress" class="addr-form-control" required>{{ old('address') }}</textarea>
                        @error('address') <div class="addr-field-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="addr-form-label">City</label>
                        <input type="text" name="city" id="addCity" class="addr-form-control" value="{{ old('city') }}" required>
                        @error('city') <div class="addr-field-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="addr-form-label">State</label>
                        <input type="text" name="state" id="addState" class="addr-form-control" value="{{ old('state') }}" required>
                        @error('state') <div class="addr-field-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="addr-form-label">Pincode</label>
                        <input type="text" name="pincode" id="addPincode" class="addr-form-control" value="{{ old('pincode') }}" required>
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

<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>

<script>
    (function(){
        var addForm   = document.getElementById('addAddressForm');
        var toggleBtn = document.getElementById('toggleAddForm');
        var cancelBtn = document.getElementById('cancelAddForm');

        var fields = {
            address: document.getElementById('addAddress'),
            city:    document.getElementById('addCity'),
            state:   document.getElementById('addState'),
            pincode: document.getElementById('addPincode')
        };

        var statusEl    = document.getElementById('addrMapStatus');
        var geoBtn      = document.getElementById('useMyLocation');
        var searchInput = document.getElementById('mapSearchInput');
        var searchBtn   = document.getElementById('mapSearchBtn');

        var map = null, marker = null, mapReady = false;
        var NOMINATIM = 'https://nominatim.openstreetmap.org';

        /* ---------- helpers ---------- */
        function setStatus(text, type){
            statusEl.className = 'addr-map-status' + (type ? ' ' + type : '');
            var icon = type === 'loading' ? 'fa-circle-notch fa-spin'
                     : type === 'success' ? 'fa-circle-check'
                     : type === 'error'   ? 'fa-triangle-exclamation' : '';
            statusEl.innerHTML = (icon ? '<i class="fas ' + icon + '"></i> ' : '') + '';
            statusEl.appendChild(document.createTextNode(text || ''));
        }

        function setField(el, value){
            if(!el) return;
            el.value = value || '';
            el.classList.add('just-filled');
            setTimeout(function(){ el.classList.remove('just-filled'); }, 1800);
        }

        function unique(list){
            var out = [];
            list.forEach(function(v){ if(v && out.indexOf(v) === -1) out.push(v); });
            return out;
        }

        /* ---------- reverse geocoding (lat/lng -> address) ---------- */
        function fillFromResult(d){
            var a = d.address || {};

            var line = unique([
                a.house_number,
                a.road || a.pedestrian || a.footway || a.path,
                a.neighbourhood || a.residential || a.quarter,
                a.suburb || a.city_district || a.hamlet
            ]).join(', ');

            if(!line && d.display_name){
                line = d.display_name.split(',').slice(0, 3).join(',').trim();
            }

            var city = a.city || a.town || a.village || a.municipality || a.county || a.state_district || '';
            var state = a.state || '';
            var pin = (a.postcode || '').replace(/\s/g, '');

            setField(fields.address, line);
            setField(fields.city, city);
            setField(fields.state, state);
            setField(fields.pincode, pin);

            if(!pin){
                setStatus('Address filled, but no pincode was found for this spot. Please enter it manually.', 'error');
            } else {
                setStatus('Address filled from the map. You can still edit the details below.', 'success');
            }
        }

        function reverseGeocode(lat, lng){
            setStatus('Fetching the address for this spot...', 'loading');
            fetch(NOMINATIM + '/reverse?format=jsonv2&addressdetails=1&zoom=18&accept-language=en&lat=' + lat + '&lon=' + lng)
                .then(function(r){ return r.json(); })
                .then(function(d){
                    if(!d || !d.address){
                        setStatus('No address found at this spot. Move the pin and try again.', 'error');
                        return;
                    }
                    fillFromResult(d);
                })
                .catch(function(){
                    setStatus('Could not fetch the address. Check your internet connection or fill it in manually.', 'error');
                });
        }

        /* ---------- map ---------- */
        function placeMarker(lat, lng, fill){
            if(!map.hasLayer(marker)) marker.addTo(map);
            marker.setLatLng([lat, lng]);
            if(fill) reverseGeocode(lat, lng);
        }

        function initMap(){
            if(mapReady){
                setTimeout(function(){ map.invalidateSize(); }, 60);
                return;
            }
            if(typeof L === 'undefined'){
                setStatus('The map could not load. Please fill in the address manually.', 'error');
                return;
            }

            map = L.map('addrMap').setView([22.5937, 78.9629], 5); // India
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            marker = L.marker([22.5937, 78.9629], { draggable: true });

            map.on('click', function(e){ placeMarker(e.latlng.lat, e.latlng.lng, true); });
            marker.on('dragend', function(){
                var p = marker.getLatLng();
                reverseGeocode(p.lat, p.lng);
            });

            mapReady = true;
            setTimeout(function(){ map.invalidateSize(); }, 100);

            setStatus('Tap "Use my current location" or click on the map to place the pin.');

            // If the user has already allowed location access, detect it right away
            if(navigator.permissions && navigator.permissions.query && !fields.address.value){
                navigator.permissions.query({ name: 'geolocation' }).then(function(p){
                    if(p.state === 'granted') useMyLocation();
                }).catch(function(){});
            }
        }

        /* ---------- current location ---------- */
        function useMyLocation(){
            if(!mapReady) initMap();
            if(!navigator.geolocation){
                setStatus('Your browser does not support location access. Drop the pin on the map instead.', 'error');
                return;
            }
            if(window.isSecureContext === false){
                setStatus('Location only works on a secure (https) page. Drop the pin on the map instead.', 'error');
                return;
            }

            geoBtn.disabled = true;
            setStatus('Detecting your location...', 'loading');

            navigator.geolocation.getCurrentPosition(function(pos){
                geoBtn.disabled = false;
                var lat = pos.coords.latitude, lng = pos.coords.longitude;
                map.setView([lat, lng], 17);
                placeMarker(lat, lng, true);
            }, function(err){
                geoBtn.disabled = false;
                var msg = 'Could not detect your location. Drop the pin on the map instead.';
                if(err.code === 1) msg = 'Location permission was denied. Allow location access in your browser, or drop the pin on the map.';
                if(err.code === 2) msg = 'Your location is unavailable right now. Drop the pin on the map instead.';
                if(err.code === 3) msg = 'Detecting your location took too long. Try again or drop the pin on the map.';
                setStatus(msg, 'error');
            }, { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 });
        }

        /* ---------- place search ---------- */
        function searchPlace(){
            var q = searchInput.value.trim();
            if(!q) return;
            if(!mapReady) initMap();

            setStatus('Searching...', 'loading');
            fetch(NOMINATIM + '/search?format=jsonv2&limit=1&countrycodes=in&accept-language=en&q=' + encodeURIComponent(q))
                .then(function(r){ return r.json(); })
                .then(function(list){
                    if(!list || !list.length){
                        setStatus('No place found for "' + q + '". Try a different name or pincode.', 'error');
                        return;
                    }
                    var lat = parseFloat(list[0].lat), lng = parseFloat(list[0].lon);
                    map.setView([lat, lng], 17);
                    placeMarker(lat, lng, true);
                })
                .catch(function(){
                    setStatus('Search failed. Check your internet connection and try again.', 'error');
                });
        }

        /* ---------- events ---------- */
        geoBtn.addEventListener('click', useMyLocation);
        searchBtn.addEventListener('click', searchPlace);
        searchInput.addEventListener('keydown', function(e){
            if(e.key === 'Enter'){ e.preventDefault(); searchPlace(); }
        });

        toggleBtn.addEventListener('click', function(){
            addForm.classList.toggle('is-open');
            if(addForm.classList.contains('is-open')) initMap();
        });

        cancelBtn.addEventListener('click', function(){
            addForm.classList.remove('is-open');
        });

        // Form already open (e.g. after a validation error)
        if(addForm.classList.contains('is-open')) initMap();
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