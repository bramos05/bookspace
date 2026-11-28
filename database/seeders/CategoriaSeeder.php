<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Categoria;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = [
            [
                'nome' => 'Romance',
                'descricao' => 'Histórias de amor e relações humanas.'
            ],
            [
                'nome' => 'Fantasia',
                'descricao' => 'Mundos imaginários e aventuras fantásticas.'
            ],
            [
                'nome' => 'Ficção Científica',
                'descricao' => 'Histórias sobre ciência e tecnologia.'
            ],
            [
                'nome' => 'Mistério',
                'descricao' => 'Histórias de investigação e suspense.'
            ],
            [
                'nome' => 'História',
                'descricao' => 'Livros sobre acontecimentos históricos.'
            ],
        ];

        foreach ($categorias as $categoria) {
            Categoria::updateOrCreate(
                ['nome' => $categoria['nome']],
                $categoria
            );
        }
    }
}
