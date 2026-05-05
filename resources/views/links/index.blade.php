@extends('layouts.app')

@section('title','Daftar Shortlink')

@section('content')
<div class="page-header-card">
    <h2 class="mb-1">Daftar Link Saya</h2>
    <p class="mb-0" style="opacity:.92">Kelola dan lihat statistik singkat untuk setiap short URL Anda.</p>
</div>

<div class="card">
    <div class="card-body">
        <h5 class="card-title">Buat Short URL</h5>

        @if(session('short_url_display'))
            <div class="alert alert-success">
                <strong>Short URL:</strong>
                <a href="{{ '/' . explode('://', session('short_url_display'))[1] }}" target="_blank">
                    {{ session('short_url_display') }}
                </a>
                @if(session('short_url'))
                    <div class="text-center mt-3">
                        <strong>QR Code:</strong>
                        <div id="qr-generated" style="display:inline-block; padding:5px; background:#fff;"></div>
                        <input type="hidden" id="qr-generated-value" value="{{ session('short_url') }}">
                    </div>
                @endif
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="/links">
            @csrf
            <div class="mb-3">
                <label for="long_url" class="form-label">Long URL</label>
                <input type="url" class="form-control" id="long_url" name="long_url" placeholder="https://example.com" required>
            </div>
            <div class="mb-3">
                <label for="short_code" class="form-label">Short Code</label>
                <div class="input-group">
                    <span class="input-group-text">https://</span>
                    <input type="text" class="form-control" id="short_code" name="short_code" placeholder="travel" required>
                </div>
                <small class="form-text text-muted">Hanya huruf, angka, dan garis bawah (3-20 karakter)</small>
                <div id="availability" class="mt-2"></div>
            </div>
            <div class="mb-3">
                <label for="title" class="form-label">Judul</label>
                <input type="text" class="form-control" id="title" name="title" placeholder="Judul link" required>
            </div>
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-primary">Buat Short URL</button>
                <div id="qr-preview-btn" style="width:80px; height:80px; border:1px solid #ddd; padding:6px; background:#fff"></div>
            </div>
        </form>
    </div>
</div>

<div class="row g-4 mt-4">
    @foreach($links as $link)
        @php
            // Use the current request host untuk short URL agar accessible dari browser client
            $shortUrl = rtrim(request()->getSchemeAndHttpHost(), '/') . '/' . $link->short_code;
        @endphp
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm border-0" id="link-{{ $link->id }}">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h6 class="fw-bold mb-0 text-truncate">{{ $link->title ?? 'Tanpa Judul' }}</h6>
                        <span class="badge bg-light text-dark">{{ $link->total_clicks }} clicks</span>
                    </div>
                    <p class="text-muted small text-truncate mb-3">{{ $link->long_url }}</p>
                    <div class="mb-3">
                        <a href="/{{ $link->short_code }}" target="_blank" class="badge bg-primary text-decoration-none px-3 py-2">{{ $shortUrl }}</a>
                        <button class="btn btn-sm btn-outline-secondary ms-2" onclick="navigator.clipboard.writeText('{{ $shortUrl }}')">Copy</button>
                    </div>
                    <div class="mt-auto d-flex gap-2">
                        <a href="/{{ $link->short_code }}" target="_blank" class="btn btn-sm btn-outline-primary flex-grow-1">Open</a>
                        <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#qrModal" onclick="showQrCode('{{ $shortUrl }}', '{{ $link->title ?? 'Tanpa Judul' }}')">Lihat QR</button>
                        <form method="POST" action="/links/{{ $link->id }}" class="flex-grow-1" onsubmit="return confirm('Hapus link ini?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger w-100">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection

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
    document.getElementById('qrModalLabel').textContent = 'QR Code - ' + title;
    document.getElementById('qrModalShortUrl').textContent = shortUrl;
    const container = document.getElementById('qrModalContent');
    container.innerHTML = '';
    new QRCode(container, { text: shortUrl, width: 250, height: 250 });
}

document.addEventListener('DOMContentLoaded', function () {
    // QR code for created link
    const val = document.getElementById('qr-generated-value');
    if(val) new QRCode(document.getElementById('qr-generated'), { text: val.value, width:200, height:200 });

    // QR preview for input short code
    window.generateQrPreview = function(code){
        const container = document.getElementById('qr-preview-btn');
        if(!container) return;
        container.innerHTML='';
        if(!code) return;
        const url = (window.APP_URL || window.location.origin)+'/'+code;
        new QRCode(container, { text: url, width:80, height:80 });
    }

    document.getElementById('short_code').addEventListener('keyup', function(){
        const code = this.value.trim();
        const availDiv = document.getElementById('availability');
        if(!code){ availDiv.innerHTML=''; return; }
        if(!/^[a-zA-Z0-9_]{3,20}$/.test(code)){ availDiv.innerHTML='<small class="text-danger">Format tidak valid</small>'; return; }
        fetch('/check-short-code', {
            method:'POST',
            headers:{ 'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}' },
            body: JSON.stringify({ short_code: code })
        }).then(res=>res.json()).then(data=>{
            availDiv.innerHTML = data.available ? '<small class="text-success">✓ Tersedia</small>' : '<small class="text-danger">✗ Sudah digunakan</small>';
            if(window.generateQrPreview) window.generateQrPreview(code);
        });
    });
});
</script>
@endsection