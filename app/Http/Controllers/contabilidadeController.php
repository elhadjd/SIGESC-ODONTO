<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Marcacao;
use App\Consultas;
use PDF;

use Illuminate\Support\Facades\DB;

class contabilidadeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        return view('pages.contabilidade.contabilidade');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //

    }

    public function get(Request $request)
{
    $data_i_raw = $request->input('data_i');
    $data_f_raw = $request->input('data_f');
    $filtro = $request->input('filtro');

    // Converter datas para o padrão do banco
    $data_i = date('Y-m-d', strtotime($data_i_raw));
    $data_f = date('Y-m-d', strtotime($data_f_raw));

    $query = DB::table('pagamento')
        ->join('consultas', 'pagamento.id_consulta', '=', 'consultas.id')
        ->join('marcacao', 'marcacao.id', '=', 'consultas.id_marcacao')
        ->join('pacientes', 'pacientes.id', '=', 'pagamento.id_paciente')
        ->select(
            'consultas.id',
            'pagamento.created_at as data', 
            'marcacao.hora',
            'pacientes.nome',
            'pagamento.tipo_pagamento',
            'pagamento.dinheiro',
            'pagamento.tpa'
        )
        // Usamos updated_at para pegar os pagamentos de prestações feitos hoje
        ->whereBetween('pagamento.updated_at', [
            $data_i . ' 00:00:00',
            $data_f . ' 23:59:59'
        ]);

    if ($filtro !== 'Todos') {
        $query->where('pagamento.tipo_pagamento', $filtro);
    }

    $dados = $query->get();

    $quantidadeDinheiro = 0;
    $quantidadeTPA = 0;
    $quantidadeAmbos = 0;
    $totalGeral = 0;
    $valor = []; // Nome da variável que seu PDF espera

    foreach ($dados as $item) {
        if ($item->tipo_pagamento == 'Dinheiro') $quantidadeDinheiro++;
        elseif ($item->tipo_pagamento == 'TPA') $quantidadeTPA++;
        elseif ($item->tipo_pagamento == 'Ambos') $quantidadeAmbos++;

        $somaServicos = DB::table('servico_consulta')
            ->join('servicos', 'servico_consulta.id_servico', '=', 'servicos.id')
            ->where('servico_consulta.id_consulta', $item->id)
            ->sum(DB::raw('servicos.preco * servico_consulta.quantidade'));

        $valor[] = $somaServicos;
        $totalGeral += $somaServicos;
    }

    $quantidade = count($dados);
    $total = $totalGeral;

    // REMOVIDO: o return view(...) que estava aqui bloqueando o PDF

    $pdf = PDF::loadView('pages.contabilidade.relatorio', compact(
        'dados',
        'valor', 
        'total', 
        'quantidade', 
        'quantidadeDinheiro', 
        'quantidadeTPA', 
        'quantidadeAmbos', 
        'data_i',
        'data_f', 
        'filtro'
    ))
    ->setOptions(['isHtml5ParserEnabled' => TRUE, 'isRemoteEnabled' => TRUE])
    ->setWarnings(false);

    return $pdf->stream('relatorio.pdf');
}

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

 public function search(Request $request) {
    // Pegando os nomes corretos que estão no seu <input name="...">
    $data_i_raw = $request->input('data_i');
    $data_f_raw = $request->input('data_f');
    $filtro = $request->input('filtro');

    // Converter d-m-Y para Y-m-d (formato do Banco de Dados)
    // Se o seu <input type="date"> já envia Y-m-d, o código abaixo garante a compatibilidade
    $data_i = date('Y-m-d', strtotime($data_i_raw));
    $data_f = date('Y-m-d', strtotime($data_f_raw));

    $query = DB::table('pagamento')
        ->join('consultas', 'pagamento.id_consulta', '=', 'consultas.id')
        ->join('marcacao', 'marcacao.id', '=', 'consultas.id_marcacao')
        ->join('pacientes', 'pacientes.id', '=', 'pagamento.id_paciente')
        ->select(
            'consultas.id',
            'pagamento.created_at as data', 
            'marcacao.hora',
            'pacientes.nome',
            'pagamento.tipo_pagamento',
            'pagamento.dinheiro',
            'pagamento.tpa'
        );

    // CORREÇÃO DA SINTAXE: Usamos o nome real da coluna 'pagamento.created_at'
    // O whereBetween com 00:00:00 a 23:59:59 é excelente para pegar tudo de "hoje"
    $query->whereBetween('pagamento.updated_at', [
        $data_i . ' 00:00:00',
        $data_f . ' 23:59:59'
    ]);

    if ($filtro !== 'Todos') {
        $query->where('pagamento.tipo_pagamento', $filtro);
    }

    $dados = $query->get();

    $quantidadeDinheiro = 0;
    $quantidadeTPA = 0;
    $quantidadeAmbos = 0;
    $totalGeral = 0;
    $valorPorConsulta = [];

    foreach ($dados as $item) {
        if ($item->tipo_pagamento == 'Dinheiro') $quantidadeDinheiro++;
        elseif ($item->tipo_pagamento == 'TPA') $quantidadeTPA++;
        elseif ($item->tipo_pagamento == 'Ambos') $quantidadeAmbos++;

        $somaServicos = DB::table('servico_consulta')
            ->join('servicos', 'servico_consulta.id_servico', '=', 'servicos.id')
            ->where('servico_consulta.id_consulta', $item->id)
            ->sum(DB::raw('servicos.preco * servico_consulta.quantidade'));

        $valorPorConsulta[] = $somaServicos;
        $totalGeral += $somaServicos;
    }

    // Retornamos as datas originais para o formulário não "resetar"
    return view('pages.contabilidade.contabilidade', [
        'dados' => $dados,
        'valor' => $valorPorConsulta,
        'total' => $totalGeral,
        'quantidade' => count($dados),
        'quantidadeDinheiro' => $quantidadeDinheiro,
        'quantidadeTPA' => $quantidadeTPA,
        'quantidadeAmbos' => $quantidadeAmbos,
        'data_i' => $data_i_raw,
        'data_f' => $data_f_raw,
        'filtro' => $filtro
    ]);
}
}