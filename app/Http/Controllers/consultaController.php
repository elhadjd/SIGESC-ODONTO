<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Consultas;
use App\Http\Requests\ConsultaStoreUpdateRequest;
use App\Marcacao;
use Illuminate\Support\Facades\DB;

class consultaController extends Controller
{
    /**
     * Exibe a lista de consultas com filtros
     */
    public function index(Request $request)
    {
        $query = DB::table('marcacao')
            ->join('pacientes', 'marcacao.id_paciente', '=', 'pacientes.id')
            ->select(
                'marcacao.id',
                'marcacao.data',
                'marcacao.hora',
                'marcacao.status',
                'pacientes.nome',
                'pacientes.telefone'
            )
            ->where('marcacao.status', 0);

        $hoje = false;

        // 🔹 1. Filtro: Ver todas
        if ($request->has('todas') && $request->todas == true) {
            $dados = $query
                ->orderBy('marcacao.data', 'desc')
                ->paginate(7);
        }
        // 🔹 2. Filtro: Intervalo de datas
        elseif ($request->filled('data_inicial') && $request->filled('data_final')) {
            $dados = $query
                ->whereBetween('marcacao.data', [$request->data_inicial, $request->data_final])
                ->orderBy('marcacao.data', 'desc')
                ->paginate(7);
        }
        // 🔹 3. Sem filtros → Consultas do dia atual
        else {
            $hoje = true;
            $dados = $query
                ->whereDate('marcacao.data', date('Y-m-d'))
                ->orderBy('marcacao.hora', 'asc')
                ->get();
        }

        return view('pages.consulta.list', compact('dados', 'hoje'));
    }

    /**
     * Grava uma nova consulta e atualiza a marcação
     */
public function store(ConsultaStoreUpdateRequest $request)
{
    $data = $request->all();
    $id_marcacao = $request->input("id_marcacao");

    $realizadosNoForm = $request->input("realizados", []);

    DB::beginTransaction();

    try {

        $consulta = Consultas::create($data);

        $planejamento = json_decode($request->input("planejamento_final"), true);

        $temPendente = false;

        foreach ($planejamento as $item) {

            $servicoId = $item["id_servico"];
            $precoUnitario = $item["preco"] ?? 0;
            $dentes = $item["dente"] ?? $item["dentes"] ?? [];

            if (!empty($dentes)) {

                foreach ($dentes as $dente) {

                    $chave = "{$dente}-{$servicoId}";
                    $realizado = in_array($chave, $realizadosNoForm);

                    if (!$realizado) {
                        $temPendente = true;
                    }

                    DB::table('servico_consulta')->insert([
                        "id_consulta" => $consulta->id,
                        "id_servico"  => $servicoId,
                        "dente"       => $dente,
                        "valor"       => $realizado ? $precoUnitario : 0,
                        "status"      => $realizado ? 'realizado' : 'pendente',
                        "created_at"  => now(),
                        "updated_at"  => now()
                    ]);
                }

            } else {

                $chave = "servico-{$servicoId}";
                $realizado = in_array($chave, $realizadosNoForm);

                if (!$realizado) {
                    $temPendente = true;
                }

                DB::table('servico_consulta')->insert([
                    "id_consulta" => $consulta->id,
                    "id_servico"  => $servicoId,
                    "dente"       => null,
                    "valor"       => $realizado ? $precoUnitario : 0,
                    "status"      => $realizado ? 'realizado' : 'pendente',
                    "created_at"  => now(),
                    "updated_at"  => now()
                ]);
            }
        }
/*
        |--------------------------------------------------
        | DEFINE STATUS DA MARCAÇÃO
        |--------------------------------------------------
        | Se o botão 'finalizar' foi clicado (acao_finalizar == 1), 
        | o status será 1 independentemente de haver pendências.
        */
        
        $foiFinalizadoManual = $request->input("acao_finalizar") == "1";

        // Define o status: Se finalizou manual OU não tem pendente -> status 1. Caso contrário -> status 0.
       $novoStatus = $foiFinalizadoManual ? '1' : '0';

        DB::update(
            "UPDATE marcacao SET status = ? WHERE id = ?",
            [$novoStatus, $id_marcacao]
        );

        DB::commit();

        // Personaliza a mensagem de retorno
        if ($foiFinalizadoManual) {
            $mensagem = "Atendimento finalizado e removido da lista com sucesso!";
        } else {
            $mensagem = $temPendente 
                ? "Consulta guardada com procedimentos pendentes." 
                : "Consulta finalizada com sucesso!";
        }

        return redirect(route('consulta.index'))->with('success', $mensagem);

    } catch (\Throwable $e) {
        DB::rollBack();
        throw $e;
    }

}    /**
     * Mostra os detalhes da marcação selecionada
     */
public function show($id)
{
    // 1. Busca a marcação atual e o ID do paciente
    $marcacaoAtual = DB::table('marcacao')
        ->where('marcacao.id', $id)
        ->first();

    if (!$marcacaoAtual) {
        return redirect()->back()->with('error', 'Marcação não encontrada.');
    }

    $dados = DB::table('pacientes')
        ->select('pacientes.*', DB::raw($id . ' as id_marcacao'))
        ->where('id', $marcacaoAtual->id_paciente)
        ->first();

    $servico = DB::table('servicos')->orderBy('nome')->get();

    // 🔥 AQUI ESTÁ A MUDANÇA: 
    // Buscamos a última consulta pelo ID do PACIENTE, não importa a marcação
    $consulta = DB::table('consultas')
        ->join('marcacao', 'consultas.id_marcacao', '=', 'marcacao.id')
        ->where('marcacao.id_paciente', $marcacaoAtual->id_paciente)
        ->select('consultas.*')
        ->latest('consultas.id')
        ->first();

    if ($consulta) {
        // Busca os procedimentos daquela consulta encontrada
        $planejamento = DB::table('servico_consulta')
            ->join('servicos', 'servico_consulta.id_servico', '=', 'servicos.id')
            ->select(
                'servico_consulta.id',
                'servico_consulta.dente',
                'servicos.nome as nome_servico',
                'servico_consulta.status',
                'servico_consulta.id_servico'
            )
            ->where('servico_consulta.id_consulta', $consulta->id)
            ->get();

        // Verifica se ainda existem itens pendentes para decidir a view
        $temPendentes = $planejamento->contains('status', 'pendente');

        if ($temPendentes) {
            return view('pages.consulta.edit', compact(
                'dados',
                'servico',
                'consulta',
                'planejamento'
            ));
        }
    }

    // Se não tem consulta anterior OU se tudo já foi realizado, abre o create para novo plano
    return view('pages.consulta.create', [
        'dados' => $dados,
        'servico' => $servico,
        'procedimentos' => []
    ]);
}
  /**
     * Pesquisa consultas por nome do paciente
     */
    public function search(Request $request)
    {
        $filter = $request->filter;

        $dados = DB::table('marcacao')
            ->join('pacientes', 'marcacao.id_paciente', '=', 'pacientes.id')
            ->select('marcacao.*', 'pacientes.nome', 'pacientes.telefone')
            ->where('marcacao.status', 0)
            ->where('pacientes.nome', 'LIKE', "%{$filter}%")
            ->orderBy('marcacao.data', 'desc')
            ->paginate(25);

        return view('pages.consulta.list', compact('dados', 'filter'))
            ->with('hoje', false);
    }

    public function atualizarProcedimentos(Request $request, $id_consulta)
{
    // Se foram marcados procedimentos realizados
    if ($request->has('realizados')) {
        foreach ($request->realizados as $id_item) {
            DB::table('servico_consulta')
                ->where('id', $id_item)
                ->update([
                    'status' => 'realizado'
                ]);
        }
    }

    return redirect()->back()->with('success', 'Procedimentos atualizados com sucesso!');
}
public function update(Request $request, $id)
{
    // 1. Atualiza os dados básicos da consulta
    DB::table('consultas')
        ->where('id', $id)
        ->update($request->except([
            '_token',
            '_method',
            'realizados',
            'novos_procedimentos_json',
            'finalizar',
            'acao_finalizar',
            'id_marcacao',
            'planejamento_final'
        ]));

    // 2. Marca os procedimentos selecionados como realizados
    if ($request->filled('realizados')) {
        DB::table('servico_consulta')
            ->whereIn('id', $request->realizados)
            ->update([
                'status' => 'realizado',
                'updated_at' => now()
            ]);
    }

    // 3. ADICIONA NOVOS PROCEDIMENTOS
    if ($request->filled('novos_procedimentos_json')) {
        $dadosNovos = json_decode($request->novos_procedimentos_json, true);
        
        if (isset($dadosNovos['novos_procedimentos']) && !empty($dadosNovos['novos_procedimentos'])) {
            foreach ($dadosNovos['novos_procedimentos'] as $novo) {
                
                // Buscar o valor do serviço
                $servico = DB::table('servicos')->where('id', $novo['servico_id'])->first();
                $valor = $servico ? $servico->preco : 0;
                
                DB::table('servico_consulta')->insert([
                    'id_consulta' => $id,  // Nome correto da coluna
                    'id_servico' => $novo['servico_id'],
                    'dente' => $novo['dente'] ?? null,
                    'valor' => $valor,
                    'status' => 'pendente',
                    'quantidade' => 1,
                    'total' => $valor, // Ou $valor * quantidade se tiver quantidade
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }
        }
    }

    // 4. Lógica de Finalização
    $deveFinalizar = ($request->finalizar == 1 || $request->acao_finalizar == 1);

    if ($deveFinalizar) {
        DB::table('marcacao')
            ->where('id', $request->id_marcacao)
            ->update(['status' => 1]);
            
        $mensagem = 'Consulta finalizada com sucesso e removida da lista!';
    } else {
        $mensagem = 'Consulta atualizada com sucesso!';
    }

    return redirect()->route('consulta.index')->with('success', $mensagem);
}
}