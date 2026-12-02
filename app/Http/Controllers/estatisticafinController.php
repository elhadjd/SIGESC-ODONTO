<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EstatisticafinController extends Controller
{
   public function index(Request $request)
{
    $data_inicial = $request->input('data_inicial');
    $data_final = $request->input('data_final');

    // Pegar o médico logado
    $medicoLogado = DB::table('funcionarios')
        ->where('email', auth()->user()->email) // ou outro campo de ligação
        ->first();

    $medico_id = $medicoLogado->id ?? null;

    $pagamentos = DB::table('pagamento')
        ->join('consultas', 'pagamento.id_consulta', '=', 'consultas.id')
        ->join('marcacao', 'consultas.id_marcacao', '=', 'marcacao.id')
        ->join('funcionarios', 'marcacao.id_funcionario', '=', 'funcionarios.id')
        ->when($data_inicial, fn($q) => $q->whereDate('marcacao.data', '>=', $data_inicial))
        ->when($data_final, fn($q) => $q->whereDate('marcacao.data', '<=', $data_final))
        ->when($medico_id, fn($q) => $q->where('marcacao.id_funcionario', $medico_id))
        ->select(
            'pagamento.id',
            'consultas.id as id_consulta',
            'funcionarios.nome as medico',
            'pagamento.tipo_pagamento',
            'pagamento.dinheiro',
            'pagamento.tpa',
            'pagamento.created_at'
        )
        ->get();

    $total_movimentos = $pagamentos->count();
    $valor_arrecadado = $pagamentos->sum(fn($p) => $p->dinheiro + $p->tpa);
    $produtividade = $total_movimentos > 0 ? ($valor_arrecadado / ($total_movimentos * 1000)) * 100 : 0;

    return view('pages.financeira.estatisticafin', compact(
        'pagamentos',
        'total_movimentos',
        'valor_arrecadado',
        'produtividade',
        'data_inicial',
        'data_final'
    ));
}}