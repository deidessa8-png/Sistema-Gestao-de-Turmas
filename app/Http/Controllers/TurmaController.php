<?php

namespace App\Http\Controllers;

use App\Models\Professor;
use App\Models\Turma;
use Illuminate\Http\Request;

class TurmaController extends Controller
{
    /**
     * Listar todas as turmas.
     */
    public function index()
    {
        $turmas = Turma::with('professor')
            ->latest()
            ->get();

        return view('turmas.index', compact('turmas'));
    }

    /**
     * Mostrar formulário para criar uma turma.
     */
    public function create()
    {
        $professores = Professor::orderBy('nome')->get();

        return view('turmas.create', compact('professores'));
    }

    /**
     * Guardar uma nova turma.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'classe_curso' => 'required|string|max:255',
            'ano_letivo' => 'required|string|max:20',
            'professor_id' => 'required|exists:professores,id',
        ], [
            'nome.required' => 'O nome da turma é obrigatório.',
            'classe_curso.required' => 'A classe/curso é obrigatório.',
            'ano_letivo.required' => 'O ano lectivo é obrigatório.',
            'professor_id.required' => 'Seleccione um professor.',
            'professor_id.exists' => 'O professor seleccionado não existe.',
        ]);

        Turma::create($validated);

        return redirect()
            ->route('turmas.index')
            ->with('success', 'Turma criada com sucesso.');
    }

    /**
     * Mostrar detalhes de uma turma.
     */
    public function show(Turma $turma)
    {
        $turma->load('professor');

        return view('turmas.show', compact('turma'));
    }

    /**
     * Mostrar formulário para editar uma turma.
     */
    public function edit(Turma $turma)
    {
        $professores = Professor::orderBy('nome')->get();

        return view('turmas.edit', compact('turma', 'professores'));
    }

    /**
     * Actualizar uma turma.
     */
    public function update(Request $request, Turma $turma)
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'classe_curso' => 'required|string|max:255',
            'ano_letivo' => 'required|string|max:20',
            'professor_id' => 'required|exists:professores,id',
        ], [
            'nome.required' => 'O nome da turma é obrigatório.',
            'classe_curso.required' => 'A classe/curso é obrigatório.',
            'ano_letivo.required' => 'O ano lectivo é obrigatório.',
            'professor_id.required' => 'Seleccione um professor.',
            'professor_id.exists' => 'O professor seleccionado não existe.',
        ]);

        $turma->update($validated);

        return redirect()
            ->route('turmas.index')
            ->with('success', 'Turma actualizada com sucesso.');
    }

    /**
     * Eliminar uma turma.
     */
    public function destroy(Turma $turma)
    {
        $turma->delete();

        return redirect()
            ->route('turmas.index')
            ->with('success', 'Turma eliminada com sucesso.');
    }
}