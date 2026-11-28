@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h1>Gestão de Categorias</h1>

        <div class="d-flex gap-2">

            <a href="{{ route('admin.categorias.create') }}"
               class="btn btn-primary">
                Adicionar Categoria
            </a>

            <a href="{{ route('admin.dashboard') }}"
               class="btn btn-secondary">
                Voltar ao Dashboard
            </a>

        </div>

    </div>

    <div class="card shadow-sm">

        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">

                <h5 class="mb-0">Lista de Categorias</h5>

                <span class="badge bg-primary">
                    Total: {{ $categorias->total() }}
                </span>

            </div>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @if($categorias->count() > 0)

                <div class="table-responsive">

                    <table class="table table-striped table-hover align-middle">

                        <thead class="table-dark">

                            <tr>
                                <th>ID</th>
                                <th>Nome</th>
                                <th>Descrição</th>
                                <th>Livros Associados</th>
                                <th>Ações</th>
                            </tr>

                        </thead>

                        <tbody>

                            @foreach($categorias as $categoria)

                                <tr>

                                    <td>{{ $categoria->id }}</td>

                                    <td>{{ $categoria->nome }}</td>

                                    <td>
                                        {{ $categoria->descricao ?? 'Sem descrição' }}
                                    </td>

                                    <td>
                                        <span class="badge bg-info text-dark">
                                            {{ $categoria->livros_count }}
                                        </span>
                                    </td>

                                    <td>

                                        <div class="d-flex gap-2">

                                            <a href="{{ route('admin.categorias.edit', $categoria) }}"
                                               class="btn btn-sm btn-warning">
                                                Editar
                                            </a>

                                            <form action="{{ route('admin.categorias.destroy', $categoria) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Tem a certeza de que pretende eliminar esta categoria? Esta ação é irreversível!');">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-sm btn-danger">
                                                    Eliminar
                                                </button>
                                            </form>

                                        </div>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                <div class="mt-3">
                    {{ $categorias->links('pagination::bootstrap-5') }}
                </div>

            @else

                <div class="alert alert-info">
                    Ainda não existem categorias registadas.
                </div>

            @endif

        </div>

    </div>

</div>

@endsection
