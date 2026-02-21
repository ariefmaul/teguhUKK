# Middleware Role Laravel - UKK POS Koperasi

## 1. File RoleMiddleware.php

**Lokasi:** `app/Http/Middleware/RoleMiddleware.php`

```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $userRole = auth()->user()->role->nama_role;

        if (!in_array($userRole, $roles)) {
            abort(403, 'Unauthorized access');
        }

        return $next($request);
    }
}
```

---

## 2. Registrasi Middleware di bootstrap/app.php

```php
<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
```

---

## 3. Contoh Penggunaan di routes/web.php

```php
<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Super Admin Only
Route::middleware(['auth', 'role:super_admin'])->group(function () {
    Route::get('/dashboard-super', function () {
        return view('dashboard.super');
    })->name('dashboard.super');
});

// Admin Sekolah Only
Route::middleware(['auth', 'role:admin_sekolah'])->group(function () {
    Route::get('/dashboard-admin', function () {
        return view('dashboard.admin');
    })->name('dashboard.admin');
});

// Kasir Only
Route::middleware(['auth', 'role:kasir'])->group(function () {
    Route::get('/dashboard-kasir', function () {
        return view('dashboard.kasir');
    })->name('dashboard.kasir');
});

// Multiple Roles
Route::middleware(['auth', 'role:super_admin,admin_sekolah'])->group(function () {
    Route::get('/reports', function () {
        return view('reports');
    })->name('reports');
});

// Profile routes untuk semua user yang sudah login
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
```

---

## 4. Authenticated Session Controller (Redirect otomatis)

**Lokasi:** `app/Http/Controllers/Auth/AuthenticatedSessionController.php`

```php
<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        return redirect()->intended($this->getAuthenticatedRedirectPath());
    }

    /**
     * Get authenticated user redirect path based on role.
     */
    protected function getAuthenticatedRedirectPath(): string
    {
        $user = auth()->user();
        $role = $user->role->nama_role;

        return match($role) {
            'super_admin' => route('dashboard.super', absolute: false),
            'admin_sekolah' => route('dashboard.admin', absolute: false),
            'kasir' => route('dashboard.kasir', absolute: false),
            default => route('dashboard', absolute: false),
        };
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
```

---

## 5. Cara Penggunaan

### Single Role
```php
Route::get('/admin', function () {
    //
})->middleware('role:super_admin');
```

### Multiple Roles
```php
Route::get('/reports', function () {
    //
})->middleware('role:super_admin,admin_sekolah');
```

### Dalam Route Group
```php
Route::middleware(['auth', 'role:kasir'])->group(function () {
    Route::get('/pos', [PosController::class, 'index']);
    Route::post('/transaction', [PosController::class, 'store']);
});
```

---

## 6. Alur Kerja

1. User login → `AuthenticatedSessionController::store()`
2. Sistem mengambil role dari relasi `$user->role->nama_role`
3. Redirect otomatis ke dashboard sesuai role
4. Saat akses route dengan middleware `role:xxx`, middleware mengecek role
5. Jika tidak sesuai → HTTP 403 Unauthorized
6. Jika sesuai → Lanjut ke controller/action
