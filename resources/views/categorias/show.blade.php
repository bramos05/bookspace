@extends('layouts.app')

@section('title', $categoria->nome . ' | BookSpace')

@section('content')

<h1>{{ $categoria->nome }}</h1>

<p class="text-muted">
    {{ $categoria->descricao }}
</p>

<hr>

<h3 class="mb-4">Livros desta categoria</h3>

<div class="row g-4">

    @forelse($livros as $livro)

        <div class="col-6 col-md-4 col-lg-3">

            <div class="card h-100 shadow-sm">

                <img
                    src="{{ $livro->imagem ?: 'https://placehold.co/400x600?text=Sem+Capa' }}"
                    class="card-img-top"
                    alt="Capa de {{ $livro->titulo }}"
                    style="height: 250px; object-fit: cover;"
                >

                <div class="card-body">

                    <h5>{{ $livro->titulo }}</h5>

                    <p class="text-muted">
                        {{ $livro->autor }}
                    </p>

                    <a href="{{ route('livros.show', $livro) }}"
                       class="btn btn-primary btn-sm">
                        Ver detalhes
                    </a>

                </div>

            </div>

        </div>

    @empty

        <p>Ainda não existem livros nesta categoria.</p>

    @endforelse

</div>

<div class="mt-4">
    {{ $livros->links() }}
</div>

<a href="{{ route('categorias.index') }}"
   class="btn btn-secondary mt-3">
    Voltar às categorias
</a>

@endsection
