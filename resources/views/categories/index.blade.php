@extends('layouts.app')

@section('title','Lista de Categorias')

@section('content')
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Categorias</h1>
    <a href="{{ route('categories.create') }}" class="btn btn-primary">Nova Categoria</a>
  </div>

  <table class="table table-striped">
    <thead>
      <tr>
        <th>#</th>
        <th>Nome</th>
        <th>Descrição</th>
        <th></th>
      </tr>
    </thead>
    <tbody>
      @forelse($categories as $category)
        <tr>
          <td>{{ $category->id }}</td>
          <td>{{ $category->nome }}</td>
          <td>{{ Str::limit($category->descricao, 80) }}</td>
          <td class="text-end">
            <a href="{{ route('categories.edit', $category) }}" class="btn btn-sm btn-secondary btn-edit">Editar</a>
            <form action="{{ route('categories.destroy', $category) }}" method="POST" class="d-inline" onsubmit="return confirm('Excluir?');">
              @csrf
              @method('DELETE')
              <button class="btn btn-sm btn-danger btn-delete">Excluir</button>
            </form>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="4">Nenhuma categoria encontrada.</td>
        </tr>
      @endforelse
    </tbody>
  </table>

  {{ $categories->links() }}
@endsection
