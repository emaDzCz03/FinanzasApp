@php
    $status = session('status');
    $tecnicos = ['profile-updated', 'password-updated', 'verification-link-sent'];
@endphp

@if ($status && ! in_array($status, $tecnicos))
    <div class="mb-5 rounded-xl border border-brand/20 bg-brand-soft px-4 py-3 text-sm text-brand-dark">{{ $status }}</div>
@endif

@if (session('alerta'))
    <div class="mb-5 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">⚠ {{ session('alerta') }}</div>
@endif
