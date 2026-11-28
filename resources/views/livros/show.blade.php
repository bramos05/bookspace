@extends('layouts.app')

@section('title', $livro->titulo . ' | BookSpace')

@section('content')

<div class="row g-4">

    <div class="col-md-4">

        <img
            src="{{ $livro->imagem ?: 'https://placehold.co/400x600?text=Sem+Capa' }}"
            class="img-fluid rounded shadow"
            alt="Capa de {{ $livro->titulo }}"
        >

    </div>

    <div class="col-md-8">

        <h1>{{ $livro->titulo }}</h1>

        @if($livro->destaque)
            <span class="badge bg-warning text-dark mb-3">
                ★ Livro em destaque
            </span>
        @endif

        <p class="text-muted">
            Autor: {{ $livro->autor }}
        </p>

        <span class="badge bg-primary">
            {{ $livro->categoria->nome ?? 'Sem categoria' }}
        </span>

        <hr>

        <h5>Descrição</h5>

        <p>{{ $livro->descricao }}</p>

        <p>
            <strong>Editora:</strong>
            {{ $livro->editora ?? 'Não indicada' }}
        </p>

        <p>
            <strong>Ano de publicação:</strong>
            {{ $livro->ano_publicacao ?? 'Não indicado' }}
        </p>

        <p>
            <strong>ISBN:</strong>
            {{ $livro->isbn ?? 'Não indicado' }}
        </p>

        <a href="{{ route('livros.index') }}"
           class="btn btn-secondary mt-3">
            Voltar ao catálogo
        </a>

    </div>

</div>

@endsection
