<?php

use App\Http\Controllers\cadastroController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\loginController;
use App\Http\Controllers\materiaisController;
use App\Http\Controllers\testesController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CadastroMaterialController;

Route::get('/', function () {
    return view('welcome');
});
//rota login
route::middleware('guest')->group(function () {
    route::get('/login', [loginController::class, 'formLogin'])->name('login');
    route::post('/login', [loginController::class, 'login']);
});

//rota cadastro
route::middleware('guest')->group(function () {
    route::get('/cadastroUsuario', [cadastroController::class, 'formCadastro'])->name('cadastroUsuario');
    route::post('/cadastroUsuario', [cadastroController::class, 'cadastroUsuario']);
});

//rota testes
route::middleware('guest')->group(function () {
    route::get('/testes', [testesController::class, 'testes'])->name('testes');
    //route::post('/testes', [testesController::class, 'testes']);
});

//rota logout
route::middleware('auth')->group(function () {
    route::post('/logout', [loginController::class, 'logout'])->name('logout');
});

//rota materiais visivel também para usuários não autenticados
Route::get('/materiais', [materiaisController::class, 'materiais'])->name('TelaMateriais');

//invoca controller da dashboard, com autenticação
Route::get('/dashboard', DashboardController::class)
    ->middleware('auth')
    ->name('dashboard');

// rotas de materiais e vendas da professora


// ROTA TEMPORÁRIA PARA VISUALIZAÇÃO
Route::get('/preview-cadastroMaterial', [
    CadastroMaterialController::class,
    'formCadastroMaterial'
])->name('previewCadastroMaterial');



Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('materiais', CadastroMaterialController::class)
        ->only(['index', 'create', 'store'])
        ->parameters(['materiais' => 'material']);
});
