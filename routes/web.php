<?php

use App\Livewire\Auth\LoginComponent;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\{Artisan, Cache, Route};
use App\Livewire\{AccountSettingsComponent, DashboardComponent};
use App\Livewire\ACL\{PermissionComponent, RoleComponent, UserComponent};
use App\Http\Controllers\GoogleDriveController;
use App\Http\Controllers\GoogleOAuthController;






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



// from z.ai

Route::get('/google-drive/upload', [GoogleDriveController::class, 'uploadForm'])->name('google-drive.upload-form');
Route::get('/google/connect', [GoogleOAuthController::class, 'redirectToGoogle'])->name('google.auth');
Route::get('/google/callback', [GoogleOAuthController::class, 'handleGoogleCallback'])->name('google.callback');
