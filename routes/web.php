<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GrupoController;

Route::get('/', [GrupoController::class, 'index']);