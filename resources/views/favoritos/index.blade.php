@extends('layouts.app')

@section('title', 'Os meus favoritos | BookSpace')

@section('content')

<h1 class="mb-4">♥ Os meus favoritos</h1>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if($favoritos->isEmpty())

    <div class="alert alert-info">
        <h5 class="mb-2">Ainda não tens livros favoritos.</h5>

        <p class="mb-3">
            Explora o nosso catálogo e adiciona os livros
            de que mais gostas.
        </p>

        <a href="{{ route('livros.index') }}"
           class="btn btn-primary">
            Explorar catálogo
        </a>
    </div>

@else

    <p class="text-muted mb-4">
        Tens {{ $favoritos->count() }}
        {{ $favoritos->count() === 1 ? 'livro guardado' : 'livros guardados' }}
        nos teus favoritos.
    </p>

    <div class="row g-4">

        @foreach($favoritos as $livro)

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
                            {{ $livro->categoria->nome ?? 'Sem categoria' }}
                        </span>

                        <div class="mt-3">

                            <a href="{{ route('livros.show', $livro) }}"
                               class="btn btn-primary btn-sm w-100 mb-2">
                                Ver detalhes
                            </a>

                            <form action="{{ route('favoritos.destroy', $livro) }}"
                                  method="POST">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-outline-danger btn-sm w-100">
                                    ♥ Remover dos favoritos
                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            </div>

        @endforeach

    </div>

@endif

@endsection
