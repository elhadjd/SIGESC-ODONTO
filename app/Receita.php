<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Receita extends Model
{
    use HasFactory;

    protected $fillable = [
        'paciente_nome',
        'medico_nome',
        'tipo',
        'prescricao',
        'observacoes',
        'codigo_verificacao'
    ];
}