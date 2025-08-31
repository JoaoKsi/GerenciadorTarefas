<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TarefaController;

Route::get('/', function () {
    return view('welcome');
});


Route::resource('tarefas', TarefaController::class);

Route::patch('tarefas/{tarefa}/toggle', [TarefaController::class, 'toggleConcluida'])->name('tarefas.toggle');

