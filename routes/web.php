<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LivroController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminLivroController;
use App\Http\Controllers\AdminCategoriaController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\FavoritoController;

// Route::get('/', function () {
//     return view('home');
// })->name('home');
Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('/dashboard', function () {
    return redirect('/');
})->middleware(['auth'])->name('dashboard');

Route::get('/livros', [LivroController::class, 'index'])
    ->name('livros.index');

Route::get('/livros/{livro}', [LivroController::class, 'show'])
    ->name('livros.show');

Route::get('/categorias', [CategoriaController::class, 'index'])
    ->name('categorias.index');

Route::get('/categorias/{categoria}', [CategoriaController::class, 'show'])
    ->name('categorias.show');

// Página pública de contactos
Route::view('/contactos', 'contactos')
    ->name('contactos');
    
// Middleware da área administrativa
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'index'])
        ->name('dashboard');

    // Gestão de livros
    Route::get('/livros', [AdminLivroController::class, 'index'])
        ->name('livros.index');

    // Formulário de criação de livros
    Route::get('/livros/create', [AdminLivroController::class, 'create'])
        ->name('livros.create');

    // Guardar novo livro
    Route::post('/livros', [AdminLivroController::class, 'store'])
        ->name('livros.store');

    // Formulário de edição de livros
    Route::get('/livros/{livro}/edit', [AdminLivroController::class, 'edit'])
        ->name('livros.edit');

    // Atualizar livro
    Route::put('/livros/{livro}', [AdminLivroController::class, 'update'])
        ->name('livros.update');

    // Eliminar livro
    Route::delete('/livros/{livro}', [AdminLivroController::class, 'destroy'])
        ->name('livros.destroy');

    // Gestão de categorias
    Route::get('/categorias', [AdminCategoriaController::class, 'index'])
        ->name('categorias.index');

    // Formulário de criação de categorias
    Route::get('/categorias/create', [AdminCategoriaController::class, 'create'])
        ->name('categorias.create');

    // Guardar nova categoria
    Route::post('/categorias', [AdminCategoriaController::class, 'store'])
        ->name('categorias.store');

    // Formulário de edição de categorias
    Route::get('/categorias/{categoria}/edit', [AdminCategoriaController::class, 'edit'])
        ->name('categorias.edit');

    // Atualizar categoria
    Route::put('/categorias/{categoria}', [AdminCategoriaController::class, 'update'])
        ->name('categorias.update');

    // Eliminar categoria
    Route::delete('/categorias/{categoria}', [AdminCategoriaController::class, 'destroy'])
    ->name('categorias.destroy');
});

// Gestão de favoritos
Route::middleware('auth')->group(function () {
    // Página dos meus favoritos
    Route::get('/favoritos', [FavoritoController::class, 'index'])
    ->name('favoritos.index');

    // Adicionar livro aos favoritos
    Route::post('/favoritos/{livro}', [FavoritoController::class, 'store'])
        ->name('favoritos.store');

    // Remover livro dos favoritos
    Route::delete('/favoritos/{livro}', [FavoritoController::class, 'destroy'])
        ->name('favoritos.destroy');

});
require __DIR__.'/auth.php';
