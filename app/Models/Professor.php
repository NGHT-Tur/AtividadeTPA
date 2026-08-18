<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Professor extends Model
{
    use HasFactory;

    protected $table = 'professores';

    protected $fillable = [
        'nome',
        'email',
        'senha',
        'disciplina',
        'escola'
    ];

    protected $hidden = [
        'senha'
    ];

    public function alunos()
    {
        return $this->belongsToMany(
            Aluno::class,
            'professor_aluno',
            'id_professor',
            'id_aluno'
        );
    }
}