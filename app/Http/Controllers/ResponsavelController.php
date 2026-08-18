<?php

namespace App\Http\Controllers;

use App\Models\Responsavel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ResponsavelController extends Controller
{
    /**
     * Listar todos os responsáveis
     */
    public function index()
    {
        $responsaveis = Responsavel::all();

        return response()->json([
            'success' => true,
            'data' => $responsaveis
        ], 200);
    }


    /**
     * Criar um novo responsável
     */
    public function store(Request $request)
    {
        $dados = $request->validate([
            'nome' => 'required|string|max:150',

            'cpf' => 'required|string|max:14|unique:responsaveis,cpf',

            'telefone' => 'nullable|string|max:20',

            'email' => 'required|email|max:150|unique:responsaveis,email',

            'senha' => 'required|string|min:6'
        ]);

        $dados['senha'] = Hash::make($dados['senha']);

        $responsavel = Responsavel::create($dados);

        return response()->json([
            'success' => true,
            'message' => 'Responsável criado com sucesso!',
            'data' => $responsavel
        ], 201);
    }


    /**
     * Buscar um responsável pelo ID
     */
    public function show(string $id)
    {
        $responsavel = Responsavel::find($id);

        if (!$responsavel) {
            return response()->json([
                'success' => false,
                'message' => 'Responsável não encontrado.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $responsavel
        ], 200);
    }


    /**
     * Atualizar um responsável
     */
    public function update(Request $request, string $id)
    {
        $responsavel = Responsavel::find($id);

        if (!$responsavel) {
            return response()->json([
                'success' => false,
                'message' => 'Responsável não encontrado.'
            ], 404);
        }

        $dados = $request->validate([
            'nome' => 'sometimes|string|max:150',

            'cpf' => 'sometimes|string|max:14|unique:responsaveis,cpf,' . $id,

            'telefone' => 'sometimes|nullable|string|max:20',

            'email' => 'sometimes|email|max:150|unique:responsaveis,email,' . $id,

            'senha' => 'sometimes|string|min:6'
        ]);

        if (isset($dados['senha'])) {
            $dados['senha'] = Hash::make($dados['senha']);
        }

        $responsavel->update($dados);

        return response()->json([
            'success' => true,
            'message' => 'Responsável atualizado com sucesso!',
            'data' => $responsavel
        ], 200);
    }


    /**
     * Excluir um responsável
     */
    public function destroy(string $id)
    {
        $responsavel = Responsavel::find($id);

        if (!$responsavel) {
            return response()->json([
                'success' => false,
                'message' => 'Responsável não encontrado.'
            ], 404);
        }

        $responsavel->delete();

        return response()->json([
            'success' => true,
            'message' => 'Responsável excluído com sucesso!'
        ], 204);
    }
}