<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Ficha;
use App\Paciente;
use PDF;      
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth; // Importante para pegar o usuário logado

class fichaController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $idFuncionarioLogado = $user->id_funcionario;

        // Buscar dados do funcionário para saber a função (Admin ou Medico)
        $funcionario = DB::table('funcionarios')->where('id', $idFuncionarioLogado)->first();
        $funcao = $funcionario ? strtolower(trim($funcionario->funcao)) : null;

        $query = DB::table('pacientes')
            ->join('marcacao', 'pacientes.id', '=', 'marcacao.id_paciente')
            ->whereIn('marcacao.status', [0, 1, 2])
            ->select('pacientes.*')
            ->distinct();

        // 🔐 REGRA DE OURO: Se não for admin nem recepção, filtra apenas os pacientes dele
        if (!in_array($funcao, ['admin', 'recepcao'])) {
            $query->where('marcacao.id_funcionario', $idFuncionarioLogado);
        }

        $pacientes = $query->orderBy('nome')->paginate(5);

        return view('pages.ficha.list', compact("pacientes"));
    }

    public function show($id)
{
    $user = Auth::user();
    $idFuncionarioLogado = $user->id_funcionario;

    // Buscar função do logado
    $funcionarioLogado = DB::table('funcionarios')->where('id', $idFuncionarioLogado)->first();
    $funcao = $funcionarioLogado ? strtolower(trim($funcionarioLogado->funcao)) : null;

    // 1. Buscar os dados principais da consulta/paciente
    $dados = DB::table('consultas')
        ->join('marcacao', 'marcacao.id', '=', 'consultas.id_marcacao')
        ->join('pacientes', 'pacientes.id', '=', 'marcacao.id_paciente')
        ->join('funcionarios', 'funcionarios.id', '=', 'marcacao.id_funcionario')
        ->select(
            'consultas.*', 
            'pacientes.*', 
            'marcacao.id_funcionario as id_medico_da_ficha',
            'funcionarios.nome as nome_medico',
            'funcionarios.n_ordem'
        )
        ->where('pacientes.id', $id)
        ->first();

    if (!$dados) {
        return redirect()->back()->with('error', 'Ficha não encontrada.');
    }

    if (!in_array($funcao, ['admin', 'recepcao']) && $dados->id_medico_da_ficha != $idFuncionarioLogado) {
        abort(403, 'Acesso Negado.');
    }

    // 2. Buscar serviços (Histórico) - CORRIGIDO AQUI
    $servicos = DB::table('servico_consulta')
        ->join('consultas', 'consultas.id', '=', 'servico_consulta.id_consulta')
        ->join('servicos', 'servicos.id', '=', 'servico_consulta.id_servico')
        ->join('marcacao', 'marcacao.id', '=', 'consultas.id_marcacao')
        ->join('pacientes', 'pacientes.id', '=', 'marcacao.id_paciente')
        ->join('funcionarios', 'funcionarios.id', '=', 'marcacao.id_funcionario') 
        ->select(
            'funcionarios.nome as medico',
            'marcacao.data', 
            'servicos.nome', 
            'servicos.preco', 
            'servico_consulta.dente',
            'servico_consulta.quantidade',
            'servico_consulta.status', // <--- ADICIONADO
            'servico_consulta.total',  // <--- ADICIONADO (para evitar erro no number_format)
            'servico_consulta.valor'   // <--- ADICIONADO
        )
        ->where('pacientes.id', $id)
        ->get();

    $pdf = PDF::loadView('pages.ficha.ficha', compact('dados', 'servicos'))
        ->setOptions(['isHtml5ParserEnabled' => TRUE,'isRemoteEnabled'=>TRUE])
        ->setWarnings(false);

    return $pdf->stream('ficha_'.$dados->nome.'.pdf');
}
    public function search(Request $request){
        $user = Auth::user();
        $idFuncionarioLogado = $user->id_funcionario;
        $funcionario = DB::table('funcionarios')->where('id', $idFuncionarioLogado)->first();
        $funcao = $funcionario ? strtolower(trim($funcionario->funcao)) : null;

        $filter = $request->filter;

        $query = DB::table('pacientes')
            ->join('marcacao', 'pacientes.id', '=', 'marcacao.id_paciente')
            ->whereIn('marcacao.status', [0, 1])
            ->where('pacientes.nome','LIKE',"%{$filter}%")
            ->select('pacientes.*')
            ->distinct();

        // Aplicar a mesma trava na busca
        if (!in_array($funcao, ['admin', 'recepcao'])) {
            $query->where('marcacao.id_funcionario', $idFuncionarioLogado);
        }

        $dados = $query->orderBy('nome')->paginate(25);
        $pacientes = $dados; // Ajuste para a sua view que usa as duas variáveis

        return view('pages.ficha.list', compact('pacientes','filter','dados'));
    }
}