@extends('layouts.app')
@section('titulo', 'Materiais')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Materiais</h1>
    <a href="{{ route('admin.materiais.create') }}" class="btn btn-success">Novo material</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead><tr><th>Título</th><th>Série</th><th>Disciplina</th><th>Preço</th><th>Status</th></tr></thead>
            <tbody>
            @forelse ($materiais as $m)
                <tr>
                    <td>{{ $m->titulo }}</td>
                    <td>{{ $m->serie }}</td>
                    <td>{{ $m->disciplina }}</td>
                    <td>R$ {{ number_format($m->preco, 2, ',', '.') }}</td>
                    <td><span class="badge text-bg-{{ $m->ativo ? 'success' : 'secondary' }}">{{ $m->ativo ? 'Ativo' : 'Inativo' }}</span></td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Nenhum material cadastrado.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $materiais->links() }}</div>
@endsection