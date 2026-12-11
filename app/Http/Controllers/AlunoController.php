<?php

namespace App\Http\Controllers;

use App\Models\Aluno;
use App\Models\Turma;
use Illuminate\Http\Request;

class AlunoController extends Controller
{
    /**
     * Listar todos os alunos.
     */
    public function index(Request $request)
{
    $pesquisa = $request->input('pesquisa');

    $alunos = Aluno::with('turma')
        ->when($pesquisa, function ($query, $pesquisa) {
            $query->where(function ($q) use ($pesquisa) {
                $q->where('nome', 'like', '%' . $pesquisa . '%')
                  ->orWhere('numero_processo', 'like', '%' . $pesquisa . '%');
            });
        })
        ->latest()
        ->get();

    return view('alunos.index', compact('alunos', 'pesquisa'));
}

    /**
     * Mostrar formulário para criar um aluno.
     */
    public function create()
    {
        $turmas = Turma::orderBy('nome')->get();

        return view('alunos.create', compact('turmas'));
    }

    /**
     * Guardar um novo aluno.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'numero_processo' => 'required|string|max:100|unique:alunos,numero_processo',
            'data_nascimento' => 'required|date',
            'genero' => 'required|string|max:30',
            'telefone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'turma_id' => 'required|exists:turmas,id',
        ], [
            'nome.required' => 'O nome do aluno é obrigatório.',
            'numero_processo.required' => 'O número de processo é obrigatório.',
            'numero_processo.unique' => 'Este número de processo já está registado.',
            'data_nascimento.required' => 'A data de nascimento é obrigatória.',
            'data_nascimento.date' => 'Introduza uma data de nascimento válida.',
            'genero.required' => 'Seleccione o género do aluno.',
            'email.email' => 'Introduza um endereço de email válido.',
            'turma_id.required' => 'Seleccione uma turma.',
            'turma_id.exists' => 'A turma seleccionada não existe.',
        ]);

        Aluno::create($validated);

        return redirect()
            ->route('alunos.index')
            ->with('success', 'Aluno criado com sucesso.');
    }

    /**
     * Mostrar os detalhes de um aluno.
     */
    public function show(Aluno $aluno)
    {
        $aluno->load('turma.professor');

        return view('alunos.show', compact('aluno'));
    }

    /**
     * Mostrar formulário para editar um aluno.
     */
    public function edit(Aluno $aluno)
    {
        $turmas = Turma::orderBy('nome')->get();

        return view('alunos.edit', compact('aluno', 'turmas'));
    }

    /**
     * Actualizar um aluno.
     */
    public function update(Request $request, Aluno $aluno)
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'numero_processo' => 'required|string|max:100|unique:alunos,numero_processo,' . $aluno->id,
            'data_nascimento' => 'required|date',
            'genero' => 'required|string|max:30',
            'telefone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'turma_id' => 'required|exists:turmas,id',
        ], [
            'nome.required' => 'O nome do aluno é obrigatório.',
            'numero_processo.required' => 'O número de processo é obrigatório.',
            'numero_processo.unique' => 'Este número de processo já está registado.',
            'data_nascimento.required' => 'A data de nascimento é obrigatória.',
            'data_nascimento.date' => 'Introduza uma data de nascimento válida.',
            'genero.required' => 'Seleccione o género do aluno.',
            'email.email' => 'Introduza um endereço de email válido.',
            'turma_id.required' => 'Seleccione uma turma.',
            'turma_id.exists' => 'A turma seleccionada não existe.',
        ]);

        $aluno->update($validated);

        return redirect()
            ->route('alunos.index')
            ->with('success', 'Aluno actualizado com sucesso.');
    }

    /**
     * Eliminar um aluno.
     */
    public function destroy(Aluno $aluno)
    {
        $aluno->delete();

        return redirect()
            ->route('alunos.index')
            ->with('success', 'Aluno eliminado com sucesso.');
    }
}