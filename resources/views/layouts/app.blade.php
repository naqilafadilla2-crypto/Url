<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>@yield('title', 'URL Shortener')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />

  <style>
    html, body { height: 100%; }
    body { display: flex; flex-direction: column; min-height: 100vh; background-color: #f8f9fa; }

    /* ===== WRAPPER ===== */
    .main-wrapper { display: flex; flex: 1; gap: 1rem; align-items: flex-start; }

    /* ===== SIDEBAR ===== */
    .app-sidebar {
      width: 260px;
      background: linear-gradient(180deg,#0a978e,#0a978e);
      color: #fff;
      min-height: 100vh;
      padding: 1.5rem 1rem;
      display: flex;
      flex-direction: column;
      box-shadow: 4px 0 20px rgba(0,0,0,0.05);
    }

    /* ===== BRAND (LOGO + TEXT) ===== */
    .app-sidebar .brand {
      display: flex;
      align-items: center;
      justify-content: center; /* center horizontal */
      font-size: 2rem;
      font-weight: 700;
      gap: 0;
      margin-bottom: 2rem;
    }

    /* Logo */
    .app-sidebar .brand img {
      height: 3.2rem; /* BESAR & PROPORSIONAL */
      width: auto;
      display: block;
      transform: translateY(1px); /* center vertikal presisi */
    }

    /* Text */
    .app-sidebar .brand span {
      font-size: 2rem;
      line-height: 1;
      margin-left: -8px; /* nempel ke logo */
    }

    /* ===== MENU ===== */
    .app-sidebar .nav-link {
      color: rgba(255,255,255,0.9);
      margin-bottom: 0.5rem;
      border-radius: .5rem;
      text-decoration:none;
      padding: 0.6rem 0.75rem;
      transition: all 0.2s ease;
    }

    .app-sidebar .nav-link:hover {
      background-color: rgba(255,255,255,0.15);
      transform: translateX(3px);
    }

    .app-sidebar .nav-link.active {
      background-color: rgba(255,255,255,0.2);
      font-weight: 600;
    }

    /* ===== LOGOUT ===== */
    .app-sidebar .logout-btn button {
      width: 100%;
      background: #dc3545;
      border: none;
      color: #fff;
      padding: 0.6rem;
      border-radius: .5rem;
      font-weight:600;
      transition: 0.2s;
    }

    .app-sidebar .logout-btn button:hover {
      background: #bb2d3b;
    }

    /* ===== CONTENT ===== */
    .main-with-sidebar { flex:1; padding:1rem; overflow:auto; }

    .page-header-card {
      background: linear-gradient(135deg, #0a978e 0%, #0d7f76 100%);
      color: #fff;
      padding: 1.5rem 1.75rem;
      border-radius: 1rem;
      margin-bottom: 1.5rem;
      box-shadow: 0 16px 30px rgba(10, 151, 142, 0.18);
      border: 1px solid rgba(255,255,255,0.12);
    }

    .page-header-card h1,
    .page-header-card .page-header-title {
      margin: 0;
      font-size: 2.25rem;
      font-weight: 700;
      letter-spacing: 0.02em;
    }

    .page-header-card p,
    .page-header-card .page-header-subtitle {
      margin: 0.75rem 0 0;
      color: rgba(255,255,255,0.9);
      font-size: 1rem;
      line-height: 1.7;
      max-width: 42rem;
    }

    /* Footer */
    .app-footer {
      background: linear-gradient(180deg, #0a978e 0%, #0d7f76 100%);
      color: #ffffff;
      padding: 3rem 1.5rem 1.5rem;
    }

    .app-footer-grid {
      display: grid;
      grid-template-columns: repeat(3, minmax(180px, 1fr));
      gap: 2rem;
      max-width: 1200px;
      margin: 0 auto 1.75rem;
    }

    .app-footer-column {
      display: flex;
      flex-direction: column;
      gap: 0.75rem;
    }

    .app-footer-column h4 {
      margin: 0;
      font-size: 1.15rem;
      font-weight: 700;
    }

    .app-footer-column p,
    .app-footer-column a,
    .app-footer-column li {
      margin: 0;
      color: rgba(255,255,255,0.92);
      font-size: 0.98rem;
      line-height: 1.7;
    }

    .app-footer-column a {
      color: rgba(255,255,255,0.95);
      text-decoration: none;
    }

    .app-footer-column a:hover {
      text-decoration: underline;
    }

    .app-footer-list {
      list-style: none;
      margin: 0;
      padding: 0;
      display: grid;
      gap: 0.45rem;
    }

    .app-footer-bottom {
      text-align: center;
      border-top: 1px solid rgba(255,255,255,0.18);
      padding-top: 1rem;
      color: rgba(255,255,255,0.82);
      font-size: 0.95rem;
    }
  </style>
</head>

<body>

  <div class="main-wrapper">
    
    <!-- SIDEBAR -->
    <nav class="app-sidebar">
      
      <!-- BRAND -->
      <div class="brand">
        <img src="/Logo T.png" alt="Logo Tautan">
        <span>autan</span>
      </div>

      @auth
        @if(auth()->user()->role === 'admin')
          <a href="/app" class="nav-link {{ request()->is('app') ? 'active' : '' }}">Beranda</a>
        @endif

        <a href="/links" class="nav-link {{ request()->is('links*') ? 'active' : '' }}">Shortlink</a>

        @if(auth()->user()->role === 'admin')
          <a href="/admin/users" class="nav-link {{ request()->is('admin/users*') ? 'active' : '' }}">Kelola Pengguna</a>
        @endif
      @endauth
      
      <div class="logout-btn mt-auto">
        @auth
          <form method="POST" action="/logout">
            @csrf
            <button>Keluar</button>
          </form>
        @else
          <a href="/login" class="btn btn-outline-light w-100">Login</a>
        @endauth
      </div>

    </nav>

    <!-- CONTENT -->
    <main class="main-with-sidebar">
      @yield('content')
    </main>

  </div>

  <footer class="app-footer">
    <div class="app-footer-grid">
      <div class="app-footer-column">
        <h4>Alamat Kantor</h4>
        <p>Centennial Tower Lt. 42-45</p>
        <p>Jl. Gatot Subroto Kav. 24-25</p>
        <p>Jakarta 12930</p>
      </div>
      <div class="app-footer-column">
        <h4>Kontak</h4>
        <ul class="app-footer-list">
          <li>Telepon: (021) 3193 6590</li>
          <li>Email: <a href="mailto:humas@baktikominfo.id">humas@baktikominfo.id</a></li>
        </ul>
      </div>
      <div class="app-footer-column">
        <h4>Jam Operasional</h4>
        <ul class="app-footer-list">
          <li>Senin - Jumat</li>
          <li>08.00 - 17.00 WIB</li>
          <li>Layanan Online: 24 Jam</li>
        </ul>
      </div>
    </div>
    <div class="app-footer-bottom">
      © {{ date('Y') }} Tautan - @ Bakti Komdigi 2026.
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  @yield('scripts')

</body>
</html>