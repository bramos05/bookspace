@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Gestão de Livros</h1>

        <div class="d-flex gap-2">

            <a href="{{ route('admin.livros.create') }}"
               class="btn btn-primary">
                Adicionar Livro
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

                <h5 class="mb-0">Lista de Livros</h5>

                <div class="d-flex gap-2">
                    <span class="badge bg-primary">
                        Total de livros: {{ $livros->total() }}
                    </span>

                    <span class="badge bg-warning text-dark">
                        Em destaque: {{ $totalDestaques }}
                    </span>
                </div>

            </div>

            <form action="{{ route('admin.livros.index') }}"
                method="GET"
                class="row g-2 mb-4">

                <div class="col-md-4">

                    <select name="destaque" class="form-select">

                        <option value="">Todos os livros</option>

                        <option value="1"
                            {{ request('destaque') === '1' ? 'selected' : '' }}>
                            Apenas livros em destaque
                        </option>

                        <option value="0"
                            {{ request('destaque') === '0' ? 'selected' : '' }}>
                            Apenas livros normais
                        </option>

                    </select>

                </div>

                <div class="col-auto">

                    <button type="submit" class="btn btn-primary">
                        Filtrar
                    </button>

                    <a href="{{ route('admin.livros.index') }}"
                    class="btn btn-outline-secondary">
                        Limpar
                    </a>

                </div>

            </form>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if($livros->count() > 0)

                <div class="table-responsive">

                    <table class="table table-striped table-hover align-middle">

                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Título</th>
                                <th>Autor</th>
                                <th>Categoria</th>
                                <th>Ano</th>
                                <th>Destaque</th>
                                <th>Ações</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($livros as $livro)

                                <tr>

                                    <td>{{ $livro->id }}</td>

                                    <td>{{ $livro->titulo }}</td>

                                    <td>{{ $livro->autor }}</td>

                                    <td>
                                        {{ $livro->categoria->nome ?? 'Sem categoria' }}
                                    </td>

                                    <td>{{ $livro->ano_publicacao }}</td>

                                    <td>
                                        @if($livro->destaque)
                                            <span class="badge bg-success">
                                                Sim
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                Não
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="d-flex gap-2">

                                            {{-- Botão Editar --}}
                                            <a href="{{ route('admin.livros.edit', $livro) }}"
                                            class="btn btn-sm btn-warning">
                                                Editar
                                            </a>

                                            {{-- Formulário para eliminar --}}
                                            <form action="{{ route('admin.livros.destroy', $livro) }}"
                                                method="POST"
                                                onsubmit="return confirm('Tem a certeza de que pretende eliminar este livro? Esta ação é irreversível!');">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-sm btn-danger">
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
                    {{ $livros->links('pagination::bootstrap-5') }}
                </div>

            @else

                <div class="alert alert-info">
                    Ainda não existem livros registados.
                </div>

            @endif

        </div>

    </div>

</div>

@endsection
