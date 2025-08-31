@extends('layout')

@section('title', 'Detalhes da Tarefa')

@section('content')
<div class="card mx-auto" style="max-width: 600px;">
    <div class="card-body">
        <h3 class="card-title mb-4">Detalhes da Tarefa</h3>

        <p><strong>ID:</strong> {{ $tarefa->id }}</p>
        <p><strong>Título:</strong> {{ $tarefa->titulo }}</p>
        <p><strong>Status:</strong> 
            <span class="badge {{ $tarefa->concluida ? 'bg-success' : 'bg-warning text-dark' }}">
                {{ $tarefa->concluida ? 'Concluída' : 'Pendente' }}
            </span>
        </p>

        <a href="{{ route('tarefas.index') }}" class="btn btn-secondary mt-3">Voltar</a>
    </div>
</div>
@endsection
