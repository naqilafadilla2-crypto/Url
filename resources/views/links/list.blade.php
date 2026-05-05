@extends('layouts.app')

@section('title', 'Semua Shortlink')

@section('content')
<div class="page-header-card">
    <h2 class="mb-1">Semua Shortlink</h2>
    <p class="mb-0" style="opacity:.92">Lihat dan kelola semua shortlink dalam sistem. Klik pada setiap link untuk melihat detail dan statistik.</p>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<!-- Debug Info -->
<p style="opacity:.7; font-size:.85rem; margin-bottom:1rem">Role: {{ auth()->user()->role }} | Total Links: {{ $links->count() }}</p>

@if($links->count() === 0)
    <div class="card text-center py-5">
        <p class="text-muted mb-0">Belum ada shortlink. <a href="/app">Buat yang pertama →</a></p>
    </div>
@else
<div class="row g-4">
    @foreach($links as $link)
    @php
        // Use the current request host untuk short URL agar accessible dari browser client
        $shortUrl = rtrim(request()->getSchemeAndHttpHost(), '/') . '/' . $link->short_code;
    @endphp
    <div class="col-md-6 col-lg-4">
        <div id="link-{{ $link->id }}" class="card" style="height:100%; display:flex; flex-direction:column; border:1px solid #e0e0e0; border-radius:8px; overflow:hidden">
            <div class="card-body" style="flex:1">
                <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:12px">
                    <h5 class="card-title mb-0" style="flex:1">{{ $link->title }}</h5>
                    <div style="display:flex; gap:8px; align-items:center">
                        <span class="badge bg-info">{{ $link->user->name ?? 'Unknown' }}</span>
                        <span class="badge" style="background:#0a978e">{{ $link->total_clicks ?? 0 }}</span>
                    </div>
                </div>
                <small class="text-muted d-block mb-2" style="white-space:nowrap; overflow:hidden; text-overflow:ellipsis; max-width:100%">{{ $link->long_url }}</small>
                <small style="word-break:break-all; color:#666">
                    <strong>
                        <span id="short-{{ $link->id }}">{{ $shortUrl }}</span>
                    </strong>
                </small>
            </div>
            <div class="card-footer" style="background:#f8f9fa; border-top:1px solid #e0e0e0; padding:12px; display:flex; gap:8px; flex-wrap:wrap">
                <button class="btn btn-sm btn-outline-dark flex-fill" onclick="navigator.clipboard.writeText(document.getElementById('short-{{ $link->id }}').innerText); this.textContent='Tersalin'; setTimeout(()=>this.textContent='Salin',2000)">Salin</button>
                <a href="{{ $shortUrl }}" class="btn btn-sm btn-outline-dark flex-fill" target="_blank">Buka</a>
                @if(auth()->user()->role === 'admin' || auth()->id() === $link->user_id)
                    <a href="/links/{{ $link->id }}/edit" class="btn btn-sm btn-outline-secondary flex-fill">Edit</a>
                @endif
                <button class="btn btn-sm btn-outline-info flex-fill" data-bs-toggle="modal" data-bs-target="#qrModal" onclick="showQrCode('{{ $shortUrl }}', '{{ $link->title ?? 'Tanpa Judul' }}')">QR</button>
                @if(auth()->user()->role === 'admin')
                    <form method="POST" action="/links/{{ $link->id }}" style="flex:1">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger w-100" onclick="return confirm('Yakin hapus?')">Hapus</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
    @endforeach
</div>
@endif

<!-- QR Code Modal -->
<div class="modal fade" id="qrModal" tabindex="-1" aria-labelledby="qrModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="qrModalLabel">QR Code</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <p id="qrModalShortUrl" style="word-break: break-all; margin-bottom: 1rem; color: #666;"></p>
                <div id="qrModalContent" style="display: inline-block;"></div>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
window.showQrCode = function(shortUrl, title) {
    console.log('QR URL:', shortUrl);  // Debug: check URL in console
    document.getElementById('qrModalLabel').textContent = 'QR Code - ' + title;
    document.getElementById('qrModalShortUrl').textContent = shortUrl;
    const container = document.getElementById('qrModalContent');
    container.innerHTML = '';
    new QRCode(container, { text: shortUrl, width: 250, height: 250 });
}
</script>
@endsection

@endsection
