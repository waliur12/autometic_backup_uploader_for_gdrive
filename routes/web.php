<?php

use App\Livewire\Auth\LoginComponent;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\{Artisan, Cache, Route};
use App\Livewire\{AccountSettingsComponent, DashboardComponent};
use App\Livewire\ACL\{PermissionComponent, RoleComponent, UserComponent};
use App\Http\Controllers\GoogleDriveController;
use App\Http\Controllers\GoogleOAuthController;
use App\Http\Controllers\BackupDashboardController;






Route::get('/cl', function () {
    Cache::flush();
    die('Cache Cleared');
});


Route::get('/optimize', function () {
    Artisan::call('route:clear');
    $exitCode = Artisan::call('optimize:clear');
    return "Optimized! Exit code: {$exitCode}";
});

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', LoginComponent::class)->name('login')->middleware('guest');

// ! every route has to be assigned a name to compare in SidebarComponent //

Route::middleware(['auth'])->group(function () {

    Route::get('/logout', [HomeController::class, 'logout'])->name('logout');

    Route::get('/dashboard', DashboardComponent::class)->name('dashboard');
    Route::get('/account_settings', AccountSettingsComponent::class)->name('account.settings');


    Route::get('/permissions', PermissionComponent::class)->name('permission')->middleware('userPermission:permission');
    Route::get('/roles', RoleComponent::class)->name('role')->middleware('userPermission:role');
    Route::get('/users', UserComponent::class)->name('user')->middleware('userPermission:user');

    Route::get('/backup', function () {
            return view('backup');
        });
});




// Google OAuth
Route::get('google/auth', [GoogleOAuthController::class, 'redirectToGoogle'])->name('google.auth');
Route::get('google/callback', [GoogleOAuthController::class, 'handleGoogleCallback'])->name('google.callback');

// Backup Dashboard (add auth middleware in production)
Route::prefix('backup')->group(function () {
    Route::get('/', [BackupDashboardController::class, 'index'])->name('backup.dashboard');
    Route::get('/search', [BackupDashboardController::class, 'search'])->name('backup.search');
    Route::get('/{id}', [BackupDashboardController::class, 'show'])->name('backup.show');
    Route::post('/trigger-queue', [BackupDashboardController::class, 'triggerQueue'])->name('backup.trigger-queue');
    Route::post('/trigger-process', [BackupDashboardController::class, 'triggerProcess'])->name('backup.trigger-process');
    Route::post('/retry-failed', [BackupDashboardController::class, 'retryFailed'])->name('backup.retry-failed');
    Route::post('/{id}/restore', [BackupDashboardController::class, 'restore'])->name('backup.restore');
    Route::get('/api/stats', [BackupDashboardController::class, 'apiStats'])->name('backup.api-stats');
});
