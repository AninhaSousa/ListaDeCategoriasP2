@extends('layouts.app')

@section('title','Detalhes da Categoria')

@section('content')
  <h1>{{ $category->nome }}</h1>
  <p>{{ $category->descricao }}</p>

  <a href="{{ route('categories.edit', $category) }}" class="btn btn-secondary btn-edit">Editar</a>
  <a href="{{ route('categories.index') }}" class="btn btn-link">Voltar</a>
@endsection
