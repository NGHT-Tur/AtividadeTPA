<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Responsavel extends Model
{
    use HasFactory;

    protected $table = 'responsaveis';

    protected $fillable = [
        'nome',
        'cpf',
        'telefone',
        'email',
        'senha'
    ];

    protected $hidden = [
        'senha'
    ];

    public function alunos()
    {
        return $this->hasMany(
            Aluno::class,
            'id_responsavel'
        );
    }
}