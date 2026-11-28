@extends('layouts.app')

@section('title', 'Categorias | BookSpace')

@section('content')

<h1 class="mb-4">Categorias Literárias</h1>

<div class="row g-4">

    @foreach($categorias as $categoria)

        <div class="col-md-4">

            <div class="card shadow-sm h-100">

                <div class="card-body">

                    <h4>{{ $categoria->nome }}</h4>

                    <p class="text-muted">
                        {{ $categoria->descricao }}
                    </p>

                    <p>
                        <strong>
                            {{ $categoria->livros_count }}
                        </strong>
                        livros disponíveis
                    </p>

                    <a href="{{ route('categorias.show', $categoria) }}"
                       class="btn btn-primary">
                        Ver livros
                    </a>

                </div>

            </div>

        </div>

    @endforeach

</div>

@endsection
