<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

class UsuarioController extends Controller #Codigo responsavel por controlar as ações do usuário.
{
    public function index()#Função responsável por retornar a view do usuário.
    {
        return view('usuario');
    }
    public function salvar(Request $request)#Função responsável por salvar os dados do usuário no banco de dados.
    {
        DB::table('usuários')->insert(['nome' => $request->nome, 'email' => $request->email, 'cep' => $request->cep, 'rua' => $request->rua, 'bairro' => $request->bairro, 'cidade' => $request->cidade, 'estado' => $request->estado]);
        return redirect('/usuario');
    }
};
