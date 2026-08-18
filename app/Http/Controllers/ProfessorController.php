<?php

namespace App\Http\Controllers;

use App\Models\Professor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfessorController extends Controller
{
    /**
     * Listar todos os professores
     */
    public function index()
    {
        $professores = Professor::all();

        return response()->json([
            'success' => true,
            'data' => $professores
        ], 200);
    }


    /**
     * Criar um novo professor
     */
    public function store(Request $request)
    {
        $dados = $request->validate([
            'nome' => 'required|string|max:150',

            'email' => 'required|email|max:150|unique:professores,email',

            'senha' => 'required|string|min:6',

            'disciplina' => 'nullable|string|max:100',

            'escola' => 'nullable|string|max:150'
        ]);

        $dados['senha'] = Hash::make($dados['senha']);

        $professor = Professor::create($dados);

        return response()->json([
            'success' => true,
            'message' => 'Professor criado com sucesso!',
            'data' => $professor
        ], 201);
    }


    /**
     * Buscar um professor pelo ID
     */
    public function show(string $id)
    {
        $professor = Professor::find($id);

        if (!$professor) {
            return response()->json([
                'success' => false,
                'message' => 'Professor não encontrado.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $professor
        ], 200);
    }


    /**
     * Atualizar um professor
     */
    public function update(Request $request, string $id)
    {
        $professor = Professor::find($id);

        if (!$professor) {
            return response()->json([
                'success' => false,
                'message' => 'Professor não encontrado.'
            ], 404);
        }

        $dados = $request->validate([
            'nome' => 'sometimes|string|max:150',

            'email' => 'sometimes|email|max:150|unique:professores,email,' . $id,

            'senha' => 'sometimes|string|min:6',

            'disciplina' => 'sometimes|nullable|string|max:100',

            'escola' => 'sometimes|nullable|string|max:150'
        ]);

        if (isset($dados['senha'])) {
            $dados['senha'] = Hash::make($dados['senha']);
        }

        $professor->update($dados);

        return response()->json([
            'success' => true,
            'message' => 'Professor atualizado com sucesso!',
            'data' => $professor
        ], 200);
    }


    /**
     * Excluir um professor
     */
    public function destroy(string $id)
    {
        $professor = Professor::find($id);

        if (!$professor) {
            return response()->json([
                'success' => false,
                'message' => 'Professor não encontrado.'
            ], 404);
        }

        $professor->delete();

        return response()->json([
            'success' => true,
            'message' => 'Professor excluído com sucesso!'
        ], 204);
    }
}