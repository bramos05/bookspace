@extends('layouts.app')

@section('title', 'Catálogo de Livros | BookSpace')

@section('content')

<h1 class="mb-4">Catálogo de Livros</h1>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

{{-- Pesquisa e filtros --}}

<form method="GET" action="{{ route('livros.index') }}"
      class="row g-2 mb-4">

    <div class="col-md-4">

        <input
            type="text"
            name="pesquisa"
            class="form-control"
            placeholder="Pesquisar livro..."
            value="{{ request('pesquisa') }}"
        >

    </div>

    <div class="col-md-3">

        <select name="categoria" class="form-select">

            <option value="">Todas as categorias</option>

            @foreach($categorias as $categoria)

                <option value="{{ $categoria->id }}"
                    {{ request('categoria') == $categoria->id ? 'selected' : '' }}>

                    {{ $categoria->nome }}

                </option>

            @endforeach

        </select>

    </div>

    <div class="col-md-3">

        <select name="ordem" class="form-select">

            <option value="asc" {{ $ordem == 'asc' ? 'selected' : '' }}>
                A-Z
            </option>

            <option value="desc" {{ $ordem == 'desc' ? 'selected' : '' }}>
                Z-A
            </option>

        </select>

    </div>

    <div class="col-md-2">

        <button class="btn btn-primary w-100">
            Pesquisar
        </button>

    </div>

</form>

{{-- Lista de livros --}}

<div class="row g-4">

    @forelse($livros as $livro)

        <div class="col-6 col-md-4 col-lg-3">

            <div class="card h-100 shadow-sm">

                <img
                    src="{{ $livro->imagem ?: 'https://placehold.co/400x600?text=Sem+Capa' }}"
                    class="card-img-top"
                    alt="Capa de {{ $livro->titulo }}"
                    style="height: 260px; object-fit: cover;"
                >

                
                <div class="card-body">

                    @if($livro->destaque)
                        <span class="badge bg-warning text-dark mb-2">
                            ★ Em destaque
                        </span>
                    @endif

                    <h5 class="card-title">
                        {{ $livro->titulo }}
                    </h5>

                    <p class="text-muted mb-1">
                        {{ $livro->autor }}
                    </p>

                    <span class="badge bg-secondary">
                        {{ $livro->categoria->nome }}
                    </span>

                    <div class="mt-3">

                        <a href="{{ route('livros.show', $livro) }}"
                        class="btn btn-primary btn-sm w-100 mb-2">
                            Ver detalhes
                        </a>

                        @auth

                            @if($livro->favoritos->isNotEmpty())

                                <form action="{{ route('favoritos.destroy', $livro) }}"
                                    method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-outline-danger btn-sm w-100">
                                        ♥ Remover dos favoritos
                                    </button>

                                </form>

                            @else

                                <form action="{{ route('favoritos.store', $livro) }}"
                                    method="POST">

                                    @csrf

                                    <button type="submit"
                                            class="btn btn-outline-danger btn-sm w-100">
                                        ♡ Adicionar aos favoritos
                                    </button>

                                </form>

                            @endif

                        @else

                            <p class="text-muted text-center small mb-0">
                                Inicia sessão para adicionar aos favoritos.
                            </p>

                        @endauth

                    </div>

                </div>

            </div>

        </div>

    @empty

        <div class="col-12">

            <div class="alert alert-warning">
                Não foram encontrados livros.
            </div>

        </div>

    @endforelse

</div>

<div class="mt-4">

    {{ $livros->links() }}

</div>

@endsection
