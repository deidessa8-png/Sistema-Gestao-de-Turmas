<?php

namespace App\Http\Controllers;

use App\Models\Professor;
use Illuminate\Http\Request;

class ProfessorController extends Controller
{
    /**
     * Lista todos os professores.
     */
    public function index()
    {
        $professores = Professor::latest()->get();

        return view('professores.index', compact('professores'));
    }

    /**
     * Mostra o formulário para criar um professor.
     */
    public function create()
    {
        return view('professores.create');
    }

    /**
     * Guarda um novo professor.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'telefone' => 'nullable|string|max:50',
            'disciplina' => 'required|string|max:255',
        ]);

        Professor::create($validated);

        return redirect()
            ->route('professores.index')
            ->with('success', 'Professor criado com sucesso.');
    }

    /**
     * Mostra os dados de um professor.
     */
    public function show(Professor $professor)
    {
        return view('professores.show', compact('professor'));
    }

    /**
     * Mostra o formulário para editar um professor.
     */
   public function edit(Professor $professor)
{
    return view('professores.edit', compact('professor'));
}

    /**
     * Actualiza um professor.
     */
    public function update(Request $request, Professor $professor)
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'telefone' => 'nullable|string|max:50',
            'disciplina' => 'required|string|max:255',
        ]);

        $professor->update($validated);

        return redirect()
            ->route('professores.index')
            ->with('success', 'Professor actualizado com sucesso.');
    }

    /**
     * Elimina um professor.
     */
    public function destroy(Professor $professor)
    {
        $professor->delete();

        return redirect()
            ->route('professores.index')
            ->with('success', 'Professor eliminado com sucesso.');
    }
}