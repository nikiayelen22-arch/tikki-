<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GrupoController extends Controller
{
    public function index()
    {
        return view('kwamis', [
            'grupo' => 'Grupo 1 kwamis',
            'tema' => 'Kwamis de Miraculous Ladybug',
            'integrantes' => [
                'Nicol',
                'tikki',
                'plag',
            ]
        ]);g
    }
}