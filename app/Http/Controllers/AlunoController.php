<?php

namespace App\Http\Controllers;

use App\Models\Aluno;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AlunoController extends Controller
{
    /**
     * Listar todos os alunos
     */
    public function index()
    {
        $alunos = Aluno::all();

        return response()->json([
            'success' => true,
            'data' => $alunos
        ], 200);
    }


    /**
     * Criar um novo aluno
     */
    public function store(Request $request)
    {
        $dados = $request->validate([
            'nome' => 'required|string|max:150',

            'data_nascimento' => 'nullable|date',

            'email' => 'required|email|max:150|unique:alunos,email',

            'senha' => 'required|string|min:6',

            'serie' => 'nullable|string|max:30',

            'escola' => 'nullable|string|max:150',

            'id_responsavel' => 'required|integer|exists:responsaveis,id'
        ]);

        $dados['senha'] = Hash::make($dados['senha']);

        $aluno = Aluno::create($dados);

        return response()->json([
            'success' => true,
            'message' => 'Aluno criado com sucesso!',
            'data' => $aluno
        ], 201);
    }


    /**
     * Buscar um aluno pelo ID
     */
    public function show(string $id)
    {
        $aluno = Aluno::find($id);

        if (!$aluno) {
            return response()->json([
                'success' => false,
                'message' => 'Aluno não encontrado.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $aluno
        ], 200);
    }


    /**
     * Atualizar um aluno
     */
    public function update(Request $request, string $id)
    {
        $aluno = Aluno::find($id);

        if (!$aluno) {
            return response()->json([
                'success' => false,
                'message' => 'Aluno não encontrado.'
            ], 404);
        }

        $dados = $request->validate([
            'nome' => 'sometimes|string|max:150',

            'data_nascimento' => 'sometimes|nullable|date',

            'email' => 'sometimes|email|max:150|unique:alunos,email,' . $id,

            'senha' => 'sometimes|string|min:6',

            'serie' => 'sometimes|nullable|string|max:30',

            'escola' => 'sometimes|nullable|string|max:150',

            'id_responsavel' => 'sometimes|integer|exists:responsaveis,id'
        ]);

        if (isset($dados['senha'])) {
            $dados['senha'] = Hash::make($dados['senha']);
        }

        $aluno->update($dados);

        return response()->json([
            'success' => true,
            'message' => 'Aluno atualizado com sucesso!',
            'data' => $aluno
        ], 200);
    }


    /**
     * Excluir um aluno
     */
    public function destroy(string $id)
    {
        $aluno = Aluno::find($id);

        if (!$aluno) {
            return response()->json([
                'success' => false,
                'message' => 'Aluno não encontrado.'
            ], 404);
        }

        $aluno->delete();

        return response()->json([
            'success' => true,
            'message' => 'Aluno excluído com sucesso!'
        ], 204);
    }
}