<?php

namespace App\Controllers;

use App\Models\CategoriaModel;
use App\Models\JardinModel;

class Home extends BaseController
{
    public function index()
    {
        $jardin = (new JardinModel())
            ->where('usuario_id', session()->get('usuario_id'))
            ->first();

        return view('principal', [
            'nombre'     => session()->get('nombre'),
            'categorias' => (new CategoriaModel())->findAll(),
            'agua'       => $jardin['agua'] ?? 0,
        ]);
    }
}