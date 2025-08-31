@extends('layout')

@section('title', 'Lista de Tarefas')

@section('content')
<div class="mb-3 text-end">
    <a href="{{ route('tarefas.create') }}" class="btn btn-primary btn-lg">+ Nova Tarefa</a>
</div>

<div class="row g-3">
    @foreach($tarefas as $tarefa)
        <div class="col-md-4">
            <div class="card card-tarefa {{ $tarefa->concluida ? 'bg-light' : '' }}">
                <div class="card-body">
                    <h5 class="card-title {{ $tarefa->concluida ? 'concluida' : '' }}">
                        {{ $tarefa->titulo }}
                    </h5>
                    <p>
                        <span class="badge {{ $tarefa->concluida ? 'bg-success' : 'bg-warning text-dark' }}">
                            {{ $tarefa->concluida ? 'Concluída' : 'Pendente' }}
                        </span>
                    </p>

                    <div class="d-flex justify-content-between flex-wrap">
                        <a href="{{ route('tarefas.show', $tarefa->id) }}" class="btn btn-sm btn-info mb-1">Ver</a>
                        <a href="{{ route('tarefas.edit', $tarefa->id) }}" class="btn btn-sm btn-warning mb-1">Editar</a>

                        <form action="{{ route('tarefas.destroy', $tarefa->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger mb-1">Excluir</button>
                        </form>

                        <form action="{{ route('tarefas.toggle', $tarefa->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-sm {{ $tarefa->concluida ? 'btn-secondary' : 'btn-success' }} mb-1">
                                {{ $tarefa->concluida ? 'Desmarcar' : 'Concluir' }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
