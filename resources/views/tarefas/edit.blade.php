@extends('layout')

@section('title', 'Editar Tarefa')

@section('content')
<div class="card mx-auto" style="max-width: 600px;">
    <div class="card-body">
        <h3 class="card-title mb-4">Editar Tarefa</h3>

        <form action="{{ route('tarefas.update', $tarefa->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="titulo" class="form-label">Título:</label>
                <input type="text" name="titulo" id="titulo" class="form-control" value="{{ $tarefa->titulo }}" required>
            </div>
            <div class="d-flex justify-content-between">
                <button type="submit" class="btn btn-primary">Atualizar</button>
                <a href="{{ route('tarefas.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
