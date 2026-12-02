<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PacientesdividasController extends Controller
{public function index()
{
    $pacientesdividas = DB::table('pagamento')
        ->join('consultas', 'pagamento.id_consulta', '=', 'consultas.id')
        ->join('marcacao', 'consultas.id_marcacao', '=', 'marcacao.id')
        ->join('pacientes', 'marcacao.id_paciente', '=', 'pacientes.id')
        ->select(
            'pacientes.nome',
            'pagamento.id_consulta',
            'pagamento.primeira_prestacao',
            'pagamento.ultima_prestacao',
            'pagamento.created_at as data_pagamento' // 👈 Adicione a coluna de data aqui
        )
        ->where('pagamento.formas_pagamentos', '=', 'Prestacao')
        ->where(function($query) {
            $query->where('pagamento.ultima_prestacao', '>', 0)
                  ->orWhere('pagamento.status', '=', 'pendente');
        })
        ->orderBy('pacientes.nome', 'asc')
        ->paginate(10);

    return view('pages.dividaspacientes.pacientesdividas', compact('pacientesdividas'));
}
}