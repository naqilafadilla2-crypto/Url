<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>QR Code Test</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-body text-center p-5">
                        <h2 class="mb-3">QR Code Test</h2>
                        
                        <div class="alert alert-info">
                            <strong>URL untuk QR:</strong><br>
                            <code style="font-size: 1.2rem; color: #d9534f;">{{ $url }}</code>
                        </div>
                        
                        <p class="text-muted mb-4">Short code: <code>{{ $code }}</code></p>
                        
                        <div style="background: white; padding: 2rem; border-radius: 8px; display: inline-block; margin: 2rem 0;">
                            <div id="qrcode" style="display: inline-block;"></div>
                        </div>
                        
                        <div class="alert alert-warning mt-4">
                            <strong>Debug Info:</strong><br>
                            APP_URL: <code>{{ $appUrl }}</code><br>
                            Full URL: <code>{{ $url }}</code>
                        </div>
                        
                        <div class="alert alert-secondary">
                            <strong>Coba:</strong>
                            <ol class="text-start">
                                <li>Dari device lain di jaringan yang sama, coba buka di browser: <code>{{ $appUrl }}</code></li>
                                <li>Jika bisa diakses, coba scan QR code ini dengan smartphone</li>
                                <li>Jika QR tidak bisa di-scan, gunakan online QR decoder untuk debug URL</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script>
        new QRCode(document.getElementById('qrcode'), {
            text: '{{ $url }}',
            width: 300,
            height: 300
        });
    </script>
</body>
</html>
