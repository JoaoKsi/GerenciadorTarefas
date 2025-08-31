@extends('layout')

@section('title', 'Criar Tarefa')

@section('content')
<div class="card mx-auto" style="max-width: 600px;">
    <div class="card-body">
        <h3 class="card-title mb-4">Criar Nova Tarefa</h3>

        <form action="{{ route('tarefas.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="titulo" class="form-label">Título:</label>
                <input type="text" name="titulo" id="titulo" class="form-control" placeholder="Digite o título da tarefa" required>
            </div>
            <div class="d-flex justify-content-between">
                <button type="submit" class="btn btn-success">Salvar</button>
                <a href="{{ route('tarefas.index') }}" class="btn btn-secondary">Voltar</a>
            </div>
        </form>
    </div>
</div>
@endsection
