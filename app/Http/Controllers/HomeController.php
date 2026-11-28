<?php

namespace App\Http\Controllers;

use App\Models\Livro;

class HomeController extends Controller
{
    public function index()
    {
        $livroDestaque = Livro::with('categoria')
            ->where('destaque', true)
            ->inRandomOrder()
            ->first();

        return view('home', compact('livroDestaque'));
    }
}
