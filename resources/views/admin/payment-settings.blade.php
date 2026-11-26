@extends('admin.app')

@section('content')
<div class="container-fluid py-4">
  <h4 class="mb-3">Payment Gateway Settings</h4>

  @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
  @if($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif

  <div class="row g-4">
  @foreach($fields as $gateway => $gFields)
    @php $s = $settings[$gateway]; $c = $s->credentials ?? []; @endphp
    <div class="col-lg-6">
      <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
          <strong>{{ $gateway === 'razorpay' ? 'Razorpay' : 'HDFC SmartGateway' }}</strong>
          <span class="badge {{ $s->mode === 'live' ? 'bg-danger' : 'bg-secondary' }}">{{ strtoupper($s->mode) }}</span>
        </div>
        <form method="POST" action="{{ route('admin.payment.settings.update', $gateway) }}" class="card-body">
          @csrf

          <div class="mb-3 d-flex gap-4">
            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" name="is_enabled" value="1" id="en-{{ $gateway }}" {{ $s->is_enabled ? 'checked' : '' }}>
              <label class="form-check-label" for="en-{{ $gateway }}">Gateway Enabled</label>
            </div>
            <div>
              <label class="me-2"><input type="radio" name="mode" value="test" {{ $s->mode === 'test' ? 'checked' : '' }}> Test</label>
              <label><input type="radio" name="mode" value="live" {{ $s->mode === 'live' ? 'checked' : '' }}> Live</label>
            </div>
          </div>

          <ul class="nav nav-tabs mb-3">
            <li class="nav-item"><button type="button" class="nav-link active" data-bs-toggle="tab" data-bs-target="#{{ $gateway }}-test">Test Keys</button></li>
            <li class="nav-item"><button type="button" class="nav-link" data-bs-toggle="tab" data-bs-target="#{{ $gateway }}-live">Live Keys</button></li>
          </ul>

          <div class="tab-content">
          @foreach(['test','live'] as $env)
            <div class="tab-pane fade {{ $env === 'test' ? 'show active' : '' }}" id="{{ $gateway }}-{{ $env }}">
              @foreach($gFields as $name => $meta)
                @php $val = $c[$env][$name] ?? ''; @endphp
                <div class="mb-3">
                  <label class="form-label">{{ $meta['label'] }}</label>
                  @if($meta['secret'])
                    <input type="password" name="{{ $env }}[{{ $name }}]" class="form-control" autocomplete="new-password"
                           placeholder="{{ $val ? '•••••••• (saved, change karne ke liye type karo)' : 'Enter value' }}">
                  @else
                    <input type="text" name="{{ $env }}[{{ $name }}]" class="form-control" value="{{ $val }}">
                  @endif
                </div>
              @endforeach
            </div>
          @endforeach
          </div>

          <button class="btn btn-dark">Save {{ ucfirst($gateway) }}</button>
        </form>
      </div>
    </div>
  @endforeach
  </div>
</div>
@endsection