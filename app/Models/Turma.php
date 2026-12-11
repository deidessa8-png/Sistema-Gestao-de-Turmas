<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Turma extends Model
{
    protected $fillable = [
        'nome',
        'classe_curso',
        'ano_letivo',
        'professor_id',
    ];

    public function professor()
    {
        return $this->belongsTo(Professor::class);
    }

    public function alunos()
    {
        return $this->hasMany(Aluno::class);
    }
}