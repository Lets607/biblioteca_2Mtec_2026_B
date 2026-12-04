<?php

namespace App\Http\Controllers;

use App\Models\Genero;
use Illuminate\Http\Request;
use App\Http\Requests\StoreGeneroRequest;
use App\Http\Requests\UpdateGeneroRequest;


/**
 * Controlador responsável pelo gerenciamento de gêneros.
 */
class GeneroController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $generos = Genero::orderBy('GNRNOME')->paginate(15);

        return view('generos.index', compact('generos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('generos.create');
    }

    /**
     * Store a newly created resource in storage.
     */


    /**
     * Display the specified resource.
     */
    public function show(Genero $genero)
    {
        return view('generos.show', compact('genero'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Genero $genero)
    {
        return view('generos.edit', compact('genero'));
    }

    /**
     * Update the specified resource in storage.
     */

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Genero $genero)
    {
        $genero->delete();

        return redirect()
            ->route('generos.index')
            ->with('success', 'Gênero excluído com sucesso.');
    }


    public function store(StoreGeneroRequest $request)
    {
        
        $dados = $request->validated();

        Genero::create($dados);

        return redirect()->route('generos.index')
            ->with('success', 'Gênero cadastrado com sucesso!');
    }

    public function update(UpdateGeneroRequest $request, Genero $genero) // ou $id, conforme criado na issue #31
    {
        $dados = $request->validated();

        $genero->update($dados);

        return redirect()->route('generos.index')
            ->with('success', 'Gênero atualizado com sucesso!');
    }
}







