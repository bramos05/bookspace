@extends('layouts.app')

@section('content')

<div class="container py-4">

    <div class="row justify-content-center">

        <div class="col-md-9 col-lg-8">

            <div class="d-flex justify-content-between align-items-center mb-4">

                <h2>Editar Livro</h2>

                <a href="{{ route('admin.livros.index') }}"
                   class="btn btn-secondary">
                    Voltar
                </a>

            </div>

            <div class="card shadow-sm">

                <div class="card-body p-4">

                    <form action="{{ route('admin.livros.update', $livro) }}"
                    method="POST" enctype="multipart/form-data">

                        @csrf
                        @method('PUT')

                        {{-- Categoria --}}
                        <div class="mb-3">

                            <label for="categoria_id" class="form-label">
                                Categoria
                            </label>

                            <select name="categoria_id"
                                    id="categoria_id"
                                    class="form-select @error('categoria_id') is-invalid @enderror">

                                <option value="">
                                    Selecionar categoria
                                </option>

                                @foreach($categorias as $categoria)

                                    <option value="{{ $categoria->id }}"
                                        {{ old('categoria_id', $livro->categoria_id) == $categoria->id ? 'selected' : '' }}>

                                        {{ $categoria->nome }}

                                    </option>

                                @endforeach

                            </select>

                            @error('categoria_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        {{-- Título --}}
                        <div class="mb-3">

                            <label for="titulo" class="form-label">
                                Título
                            </label>

                            <input type="text"
                                   name="titulo"
                                   id="titulo"
                                   class="form-control @error('titulo') is-invalid @enderror"
                                   value="{{ old('titulo', $livro->titulo) }}">

                            @error('titulo')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        {{-- Autor --}}
                        <div class="mb-3">

                            <label for="autor" class="form-label">
                                Autor
                            </label>

                            <input type="text"
                                   name="autor"
                                   id="autor"
                                   class="form-control @error('autor') is-invalid @enderror"
                                   value="{{ old('autor', $livro->autor) }}">

                            @error('autor')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        {{-- Descrição --}}
                        <div class="mb-3">

                            <label for="descricao" class="form-label">
                                Descrição
                            </label>

                            <textarea name="descricao"
                                      id="descricao"
                                      rows="4"
                                      class="form-control @error('descricao') is-invalid @enderror">{{ old('descricao', $livro->descricao) }}</textarea>

                            @error('descricao')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        {{-- Editora --}}
                        <div class="mb-3">

                            <label for="editora" class="form-label">
                                Editora
                            </label>

                            <input type="text"
                                   name="editora"
                                   id="editora"
                                   class="form-control @error('editora') is-invalid @enderror"
                                   value="{{ old('editora', $livro->editora) }}">

                            @error('editora')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        {{-- Ano de publicação --}}
                        <div class="mb-3">

                            <label for="ano_publicacao" class="form-label">
                                Ano de publicação
                            </label>

                            <input type="number"
                                   name="ano_publicacao"
                                   id="ano_publicacao"
                                   class="form-control @error('ano_publicacao') is-invalid @enderror"
                                   value="{{ old('ano_publicacao', $livro->ano_publicacao) }}">

                            @error('ano_publicacao')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        {{-- ISBN --}}
                        <div class="mb-3">

                            <label for="isbn" class="form-label">
                                ISBN
                            </label>

                            <input type="text"
                                   name="isbn"
                                   id="isbn"
                                   class="form-control @error('isbn') is-invalid @enderror"
                                   value="{{ old('isbn', $livro->isbn) }}">

                            @error('isbn')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        {{-- Imagem atual --}}
                        <div class="mb-3">

                            <label class="form-label">
                                Capa atual
                            </label>

                            @if($livro->imagem)

                                <div class="mb-2">
                                    <img src="{{ $livro->imagem }}"
                                        alt="Capa de {{ $livro->titulo }}"
                                        class="img-thumbnail"
                                        style="max-width: 150px;">
                                </div>

                            @else

                                <p class="text-muted">
                                    Este livro ainda não tem uma capa.
                                </p>

                            @endif

                        </div>

                        {{-- Nova imagem --}}
                        <div class="mb-4">

                            <label for="imagem" class="form-label">
                                Substituir capa
                            </label>

                            <input type="file"
                                name="imagem"
                                id="imagem"
                                class="form-control @error('imagem') is-invalid @enderror"
                                accept="image/jpeg,image/png,image/webp">

                            <div class="form-text">
                                Formatos permitidos: JPG, PNG e WEBP.
                                Deixa vazio para manter a capa atual.
                            </div>

                            @error('imagem')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        {{-- Destaque --}}
                        <div class="form-check mb-4">

                            <input type="checkbox"
                                   name="destaque"
                                   id="destaque"
                                   value="1"
                                   class="form-check-input"
                                   {{ old('destaque', $livro->destaque) ? 'checked' : '' }}>

                            <label for="destaque" class="form-check-label">
                                Marcar como livro em destaque
                            </label>

                        </div>

                        {{-- Botões --}}
                        <div class="d-flex gap-2">

                            <button type="submit" class="btn btn-primary">
                                Guardar Alterações
                            </button>

                            <a href="{{ route('admin.livros.index') }}"
                               class="btn btn-outline-secondary">
                                Cancelar
                            </a>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
