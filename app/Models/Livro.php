<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Livro extends Model
{
    use HasFactory;

    protected $fillable = [
        'categoria_id',
        'titulo',
        'autor',
        'descricao',
        'editora',
        'ano_publicacao',
        'isbn',
        'imagem',
        'imagem_public_id',
        'destaque'
    ];

    public function favoritos(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favoritos')
            ->withTimestamps();
    }

    protected function casts(): array
    {
        return [
            'destaque' => 'boolean',
        ];
    }

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }
}
