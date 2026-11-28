@extends('layouts.app')

@section('title', 'Início | BookSpace')

@section('content')

<div class="p-5 mb-4 bg-primary text-white rounded-3">

    <div class="container-fluid py-4">

        <h1 class="display-4 fw-bold">
            Bem-vindo ao BookSpace
        </h1>

        <p class="fs-5">
            Descobre novos livros, explora diferentes categorias
            e encontra a tua próxima leitura.
        </p>

        <a href="{{ route('livros.index') }}"
           class="btn btn-light btn-lg">
            Explorar livros
        </a>

    </div>

</div>

<div class="text-center mb-4">
    <h2>Bem-vindo à nossa biblioteca</h2>

    @if($livroDestaque)

        <div class="container mb-5">

            <h2 class="text-center mb-4">
                Livro em destaque
            </h2>

            <div class="card shadow-lg border-0">
                <div class="row g-0">

                    <div class="col-md-4 text-center p-3">

                        <img
                            src="{{ $livroDestaque->imagem ?: 'https://placehold.co/400x600?text=Sem+Capa' }}"
                            class="img-fluid rounded"
                            style="max-height: 350px; object-fit: contain;"
                            alt="Capa de {{ $livroDestaque->titulo }}"
                        >

                    </div>

                    <div class="col-md-8">

                        <div class="card-body p-4">

                            <span class="badge bg-warning text-dark mb-3">
                                Destaque
                            </span>

                            <h3 class="card-title">
                                {{ $livroDestaque->titulo }}
                            </h3>

                            <p class="text-muted">
                                Por {{ $livroDestaque->autor }}
                            </p>

                            <p>
                                Categoria:
                                {{ $livroDestaque->categoria->nome ?? 'Sem categoria' }}
                            </p>

                            <p class="card-text">
                                {{ Str::limit($livroDestaque->descricao, 200) }}
                            </p>

                            <a
                                href="{{ route('livros.show', $livroDestaque) }}"
                                class="btn btn-primary"
                            >
                                Consultar livro
                            </a>

                        </div>

                    </div>

                </div>
            </div>

        </div>

    @else

        <div class="container mb-5 text-center">

            <h2>Livro em destaque</h2>

            <p class="text-muted">
                De momento, não existem livros destacados.
            </p>

        </div>

    @endif

    <p class="text-muted">
        Um espaço dedicado aos amantes da leitura.
    </p>
</div>

<div class="row g-4">

    <div class="col-md-6">

        <div class="card shadow-sm h-100">

            <div class="card-body text-center p-4">

                <h3>Os nossos livros</h3>

                <p>
                    Consulta o catálogo e descobre
                    os livros disponíveis.
                </p>

                <a href="{{ route('livros.index') }}"
                   class="btn btn-primary">
                    Ver livros
                </a>

            </div>

        </div>

    </div>

    <div class="col-md-6">

        <div class="card shadow-sm h-100">

            <div class="card-body text-center p-4">

                <h3>Categorias literárias</h3>

                <p>
                    Explora os diferentes géneros
                    literários disponíveis.
                </p>

                <a href="{{ route('categorias.index') }}"
                   class="btn btn-primary">
                    Ver categorias
                </a>

            </div>

        </div>

    </div>

</div>

@endsection
