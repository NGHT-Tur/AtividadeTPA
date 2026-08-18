<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aluno extends Model
{
    use HasFactory;

    protected $table = 'alunos';

    protected $fillable = [
        'nome',
        'data_nascimento',
        'email',
        'senha',
        'serie',
        'escola',
        'id_responsavel'
    ];

    protected $hidden = [
        'senha'
    ];

    protected $casts = [
        'data_nascimento' => 'date',
    ];

    public function responsavel()
    {
        return $this->belongsTo(
            Responsavel::class,
            'id_responsavel'
        );
    }
}