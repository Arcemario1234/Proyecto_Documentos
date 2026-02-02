<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Pages\CompraDocumento;
use App\Livewire\Pages\Catalogo;
use App\Livewire\Pages\VisualizarDocumento;

Route::get('/', function () {
    return view('Landing.index');
})->name('home');
Route::get ('/welcome', function () {
    return view('welcome');
})->name('welcome');

// Registro de Administrador (Ruta Pública)
Route::get('/registroadmin', \App\Livewire\Auth\RegisterAdmin::class)->name('register.admin');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('catalogo', 'pages.catalogos.catalogo')
        ->name('catalogo');

    Route::get('documento/{document}/comprar', \App\Livewire\Pages\CompraDocumento::class)
        ->name('compra-documento');

    Route::get('mis-documentos', \App\Livewire\Pages\MisDocumentos::class)
        ->name('mis-documentos');

    Route::get('documento/{purchase}/visualizar', \App\Livewire\Pages\VisualizarDocumento::class)
        ->name('visualizar-documento');

    Route::get('pagos/historial', function () {
        return view('pages.pagos.historial');
    })->name('pagos.historial');

    // Rutas para cargar documentos (admin)
    Route::view('admin/cargar-documento', 'pages.documentos.cargar')
        ->name('cargar-documento');
});

// Rutas de Administración
Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('dashboard', \App\Livewire\Admin\Dashboard::class)->name('dashboard');
    Route::get('usuarios', \App\Livewire\Admin\Users::class)->name('users');
    Route::get('pagos', \App\Livewire\Admin\PaymentVerification::class)->name('payments');
    Route::get('accesos', \App\Livewire\Admin\AccessManagement::class)->name('access');
    Route::get('crear-admin', \App\Livewire\Admin\CreateAdmin::class)->name('create-admin');
    Route::get('documentos', \App\Livewire\Admin\ManageDocuments::class)->name('documents');
});

require __DIR__.'/settings.php';
