@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-sm">

                <div class="card-header">
                    <h4 class="mb-0">Editar Categoria</h4>
                </div>

                <div class="card-body">

                    <form action="{{ route('admin.categorias.update', $categoria->id) }}" method="POST">

                        @csrf
                        @method('PUT')

                        {{-- Nome da categoria --}}
                        <div class="mb-3">
                            <label for="nome" class="form-label">
                                Nome da categoria
                            </label>

                            <input
                                type="text"
                                class="form-control @error('nome') is-invalid @enderror"
                                id="nome"
                                name="nome"
                                value="{{ old('nome', $categoria->nome) }}"
                                required
                            >

                            @error('nome')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Descrição da categoria --}}
                        <div class="mb-3">
                            <label for="descricao" class="form-label">
                                Descrição
                            </label>

                            <textarea
                                class="form-control @error('descricao') is-invalid @enderror"
                                id="descricao"
                                name="descricao"
                                rows="4"
                            >{{ old('descricao', $categoria->descricao) }}</textarea>

                            @error('descricao')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Botões --}}
                        <div class="d-flex justify-content-between">

                            <a href="{{ route('admin.categorias.index') }}"
                               class="btn btn-secondary">
                                Cancelar
                            </a>

                            <button type="submit" class="btn btn-primary">
                                Guardar Alterações
                            </button>

                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>
@endsection
