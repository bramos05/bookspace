@extends('layouts.app')

@section('title', 'Contactos | BookSpace')

@section('content')

<div class="row justify-content-center">

    <div class="col-md-8 col-lg-7">

        <div class="card shadow-sm">

            <div class="card-body p-4 p-md-5">

                <h1 class="mb-3 text-center">
                    Contactos
                </h1>

                <p class="text-muted text-center mb-4">
                    Estamos disponíveis para esclarecer
                    dúvidas e receber sugestões.
                </p>

                <hr>

                <div class="mb-4">

                    <h5>BookSpace — Biblioteca Online</h5>

                    <p class="text-muted mb-0">
                        Uma plataforma dedicada à descoberta e partilha
                        de livros.
                    </p>

                </div>

                <div class="mb-4">

                    <h5>E-mail</h5>

                    <p class="mb-0">
                        <a href="mailto:contacto@bookspace.pt">
                            contacto@bookspace.pt
                        </a>
                    </p>

                    <small class="text-muted">
                        Estamos disponíveis para falar entre as 09:00 e 18:00
                    </small>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
