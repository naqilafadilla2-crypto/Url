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
  background: linear-gradient(180deg,#799ae8);
  color: #fff;
  min-height: 100vh;
  padding: 1.5rem 1rem;
  display: flex;
  flex-direction: column;
  border-radius: 0; /* supaya menyatu */
  box-shadow: 4px 0 20px rgba(0,0,0,0.05);
}

/* Brand */
.app-sidebar .brand {
  font-weight: 700;
  font-size: 1.4rem;
  margin-bottom: 2rem;
  display: flex;
  align-items: center;
  gap: 1rem;
}

/* Logo lebih besar & rapi */
.app-sidebar .brand img {
  width: 64px;      /* diperbesar */
  height: 64px;
  object-fit: contain;
}

/* Menu */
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

/* Logout */
.app-sidebar .logout-btn button {
  width: 100%;
  background: rgba(255,255,255,0.1);
  border: none;
  color: #fff;
  padding: 0.6rem;
  border-radius: .5rem;
  font-weight:600;
  transition: 0.2s;
}

.app-sidebar .logout-btn button:hover {
  background: rgba(255,255,255,0.25);
}
    /* ===== CONTENT ===== */
    .main-with-sidebar { flex:1; padding:1rem; overflow:auto; }

    /* Page header card */
    .page-header-card {
      background: linear-gradient(90deg,#3b62d6,#4e7ef0);
      color:#fff; padding:1.25rem; border-radius:.5rem; margin-bottom:1rem;
      box-shadow:0 6px 18px rgba(14,38,99,0.06);
    }

    /* Cards */
    .main-with-sidebar .card{ border-radius:.5rem; margin-bottom:1rem; }

    /* Footer */
    footer { flex-shrink: 0; background: #ffffff; border-top:1px solid #eaeaea; text-align:center; padding: 1rem 0; }
  </style>
</head>
<body>

  <!-- WRAPPER -->
  <div class="main-wrapper">
    <!-- SIDEBAR -->
    <nav class="app-sidebar">
      <div class="brand">
        <img src="/Logo (3).png" alt="Logo Tautan">
        <span>Tautan</span>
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

  <!-- FOOTER -->
  <footer>
    <small>© {{ date('Y') }} ShortBakt</small>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  @yield('scripts')
</body>
</html>