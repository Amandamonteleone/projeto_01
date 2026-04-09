<?php

use Illuminate\Support\Facades\Route;
// Rota que o usuário pode acessar o navegador. Nessa rota o sistema vai mostrar a view welcome.blade.php.
Route::get('/', function () {
    return view('welcome');
});
//Importa o usuarioController para usar ele nas rotas
use App\Http\Controllers\UsuarioController;
// Rota que o usuário pode acessar o navegador. Essa rota leva para página do usuario
Route::get('/usuario', [UsuarioController::class, 'index']);
//Rota para enviar os dados do formulário
Route::post('/usuario/salvar', [UsuarioController::class, 'salvar']);
