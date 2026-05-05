<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Cache;
use App\Models\Link;
use App\Models\Groups;
use App\Models\Analytic;
use App\Http\Controllers\Api\LinkController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\UserController;
use App\Services\ShortenerService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('welcome');
});

// AUTH ROUTES
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ADMIN ROUTES
Route::prefix('/admin/users')->middleware(['auth'])->group(function () {
    Route::get('/', [UserController::class, 'index'])->name('admin.users.index');
    Route::get('/create', [UserController::class, 'create'])->name('admin.users.create');
    Route::post('/', [UserController::class, 'store'])->name('admin.users.store');
    Route::get('/{user}/edit', [UserController::class, 'edit'])->name('admin.users.edit');
    Route::put('/{user}', [UserController::class, 'update'])->name('admin.users.update');
    Route::delete('/{user}', [UserController::class, 'destroy'])->name('admin.users.destroy');
});

// DEBUG ROUTE
Route::get('/debug-url', function () {
    $appUrl = config('app.url');
    $requestUrl = request()->getSchemeAndHttpHost();
    $finalUrl = $appUrl ?: $requestUrl;
    
    return response()->json([
        'APP_URL from config' => $appUrl,
        'Request URL' => $requestUrl,
        'Final URL used' => $finalUrl,
        'Sample QR URL' => rtrim($finalUrl, '/') . '/test123'
    ]);
});

// DEBUG QR VISUAL TEST
Route::get('/test-qr/{code?}', function ($code = 'test') {
    $appUrl = config('app.url') ?: request()->getSchemeAndHttpHost();
    $testUrl = rtrim($appUrl, '/') . '/' . $code;
    
    return view('test-qr', [
        'url' => $testUrl,
        'code' => $code,
        'appUrl' => $appUrl
    ]);
});


// Dashboard - Buat Short URL
Route::get('/app', function () {
    return view('links.create');
})->middleware('auth');

// Shortlink List - Semua Links untuk semua user
Route::get('/links', function () {
    $links = \App\Models\Link::with('user')->orderBy('id', 'desc')->get();
    return view('links.list', compact('links'));
})->middleware('auth')->name('shortlink.index');

Route::get('/links/{id}/edit', function ($id) {
    $link = Link::findOrFail($id);
    if (Auth::user()->role !== 'admin' && Auth::id() !== $link->user_id) {
        abort(403, 'Unauthorized action');
    }

    return view('links.edit', compact('link'));
})->middleware('auth');

Route::post('/links', function (Request $request) {
    $data = $request->validate([
        'long_url' => 'required|url|max:2000',
        'title' => 'required|string|max:255',
        'short_code' => 'required|string|regex:/^[a-zA-Z0-9_]{3,20}$/|unique:links,short_code'
    ], [
        'short_code.regex' => 'Short code hanya boleh huruf, angka, dan garis bawah (3-20 karakter)',
        'short_code.unique' => 'Short code sudah digunakan',
        'title.required' => 'Judul wajib diisi',
        'short_code.required' => 'Short code wajib diisi'
    ]);

    // Gunakan short_code yang disediakan user
    $code = $data['short_code'];
    $link = \App\Models\Link::create([
        'user_id' => Auth::id() ?? 1,
        'group_id' => null,
        'short_code' => $code,
        'long_url' => $data['long_url'],
        'title' => $data['title'],
        'total_clicks' => 0,
        'is_active' => true,
    ]);

    $shortUrl = 'https://' . $code; // displayed short URL (what user expects)

    // Prefer APP_URL, otherwise use the current request host so QR points to a reachable address
    $host = config('app.url') ?: request()->getSchemeAndHttpHost();
    $publicUrl = rtrim($host, '/') . '/' . $code;
    // For QR we will encode the public app URL so scanning opens the app and redirects properly
    $qrUrl = 'https://chart.googleapis.com/chart?cht=qr&chs=200x200&chl=' . urlencode($publicUrl) . '&choe=UTF-8';

    // Try to fetch the QR image and encode as data URI so it always displays
    $qrData = null;
    try {
        $img = @file_get_contents($qrUrl);
        if ($img !== false) {
            $qrData = 'data:image/png;base64,' . base64_encode($img);
        }
    } catch (\Exception $e) {
        $qrData = null;
    }

    return redirect('/app')->with([
        'short_url_display' => $shortUrl,
        'short_url' => $publicUrl, // short_url now stores the public app URL used by QR
        'public_url' => $publicUrl,
        'qr_code' => $qrData ?? $qrUrl
    ]);
});

Route::post('/check-short-code', function (Request $request) {
    $code = $request->input('short_code');
    
    if (!preg_match('/^[a-zA-Z0-9_]{3,20}$/', $code)) {
        return response()->json(['available' => false]);
    }
    
    $exists = \App\Models\Link::where('short_code', $code)->exists();
    return response()->json(['available' => !$exists]);
});

Route::post('/generate-qr', function (Request $request) {
    $shortCode = $request->input('short_code');
    // Prefer APP_URL, otherwise use the current request host so QR points to a reachable address
    $host = config('app.url') ?: request()->getSchemeAndHttpHost();
    $publicUrl = rtrim($host, '/') . '/' . $shortCode;
    $qrUrl = 'https://chart.googleapis.com/chart?cht=qr&chs=200x200&chl=' . urlencode($publicUrl) . '&choe=UTF-8';

    // Try to fetch and return data URI
    $qrData = null;
    try {
        $img = @file_get_contents($qrUrl);
        if ($img !== false) {
            $qrData = 'data:image/png;base64,' . base64_encode($img);
        }
    } catch (\Exception $e) {
        $qrData = null;
    }

    return response()->json(['qr_code' => $qrData ?? $qrUrl]);
});

// Update existing link
Route::put('/links/{id}', function (Request $request, $id) {
    $link = Link::findOrFail($id);
    if (Auth::user()->role !== 'admin' && Auth::id() !== $link->user_id) {
        abort(403, 'Unauthorized action');
    }

    $data = $request->validate([
        'long_url' => 'required|url|max:2000',
        'title' => 'required|string|max:255',
        'short_code' => 'required|string|regex:/^[a-zA-Z0-9_]{3,20}$/|unique:links,short_code,'.$id,
    ]);

    $link->update([
        'long_url' => $data['long_url'],
        'title' => $data['title'],
        'short_code' => $data['short_code'],
    ]);

    return redirect('/links')->with('success', 'Link updated');
})->middleware('auth');

// Delete link
Route::delete('/links/{id}', function (Request $request, $id) {
    // Hanya admin yang bisa delete
    if (Auth::user()->role !== 'admin') {
        abort(403, 'Unauthorized action');
    }
    
    $link = Link::findOrFail($id);
    $link->delete();
    return redirect('/links')->with('success', 'Link deleted');
});

// Simple logout handler (so /logout POST works even without full auth scaffolding)
Route::post('/logout', function () {
    try {
        \Illuminate\Support\Facades\Auth::logout();
    } catch (\Exception $e) {
        // ignore
    }
    return redirect('/');
});


Route::get('/{code}', function ($code) {
    // Cek IP + User Agent untuk detect double request
    $userSignature = md5(request()->ip() . request()->userAgent() . $code);
    $requestKey = "link_req.{$userSignature}";
    
    // Jika request ini sudah pernah di-handle dalam 2 detik terakhir, skip increment
    if (Cache::has($requestKey)) {
        // Redirect saja tanpa increment (ini double request)
        $link = \App\Models\Link::where('short_code', $code)->where('is_active', true)->first();
        if ($link) {
            return redirect()->away($link->long_url);
        }
        abort(404);
    }
    
    // Lookup link langsung dari database
    $link = \App\Models\Link::where('short_code', $code)->where('is_active', true)->first();
    
    if (!$link) {
        abort(404);
    }

    // Mark request sebagai sudah di-handle (2 detik window) SEBELUM operasi lainnya
    Cache::put($requestKey, true, 2);
    
    // Increment click count - JANGAN duplikasi di job
    $link->increment('total_clicks');

    // Dispatch tracking ke Queue untuk analytics (non-blocking)
    // JANGAN tunggu hasil, langsung redirect
    try {
        \App\Jobs\ProcessLinkClick::dispatch(
            $link->id, 
            request()->ip(), 
            request()->userAgent(), 
            request()->header('referer')
        )->onQueue('default');
    } catch (\Exception $e) {
        // Jika job dispatch gagal, tidak masalah - sudah increment click
        \Log::warning("Failed to dispatch ProcessLinkClick job: {$e->getMessage()}");
    }

    return redirect()->away($link->long_url);
});



