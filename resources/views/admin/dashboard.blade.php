@extends('layouts.app')

@section('content')

<div class="container mt-4">

    {{-- Cabeçalho --}}
    <div class="mb-4">
        <h1 class="mb-2">Painel Administrativo</h1>

        <div class="alert alert-success">
            Bem-vindo à área de administração do BookSpace!
        </div>
    </div>

    {{-- Estatísticas --}}
    <div class="row mb-4">

        <div class="col-md-6 mb-3">
            <div class="card shadow-sm border-primary">
                <div class="card-body">
                    <h5 class="card-title text-primary">
                        Total de Livros
                    </h5>

                    <h2 class="mb-0">
                        {{ $totalLivros }}
                    </h2>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card shadow-sm border-success">
                <div class="card-body">
                    <h5 class="card-title text-success">
                        Total de Categorias
                    </h5>

                    <h2 class="mb-0">
                        {{ $totalCategorias }}
                    </h2>
                </div>
            </div>
        </div>

    </div>

    {{-- Gestão do BookSpace --}}
    <h3 class="mb-3">Gestão do BookSpace</h3>

    <div class="row">

        {{-- Gestão de Livros --}}
        <div class="col-md-6 mb-3">

            <div class="card shadow-sm h-100">

                <div class="card-body">

                    <h5 class="card-title">
                        Gestão de Livros
                    </h5>

                    <p class="card-text">
                        Adicionar, consultar, editar e eliminar livros.
                    </p>

                    <a href="{{ route('admin.livros.index') }}"
                       class="btn btn-primary">
                        Gerir Livros
                    </a>

                </div>

            </div>

        </div>

        {{-- Gestão de Categorias --}}
        <div class="col-md-6 mb-3">

            <div class="card shadow-sm h-100">

                <div class="card-body">

                    <h5 class="card-title">
                        Gestão de Categorias
                    </h5>

                    <p class="card-text">
                        Adicionar, consultar, editar e eliminar categorias.
                    </p>

                    <a href="{{ route('admin.categorias.index') }}"
                       class="btn btn-success">
                        Gerir Categorias
                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
