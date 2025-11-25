@extends('layouts.app')

@section('title','Criar Categoria')

@section('content')
  <h1>Criar Categoria</h1>

  @if($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form action="{{ route('categories.store') }}" method="POST">
    @csrf
    <div class="mb-3">
      <label class="form-label">Nome *</label>
      <input type="text" name="nome" class="form-control" value="{{ old('nome') }}" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Descrição</label>
      <textarea name="descricao" class="form-control">{{ old('descricao') }}</textarea>
    </div>
    <button class="btn btn-primary">Salvar</button>
    <a href="{{ route('categories.index') }}" class="btn btn-secondary">Voltar</a>
  </form>
@endsection
