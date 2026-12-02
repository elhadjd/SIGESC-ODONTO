<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

use App\ConfiguracaoSistema;
use App\Sobre;

use Illuminate\Support\Facades\DB;

class facturacaoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
public function index()
{
    $dados = DB::table('consultas')
        ->join('marcacao', 'marcacao.id', '=', 'consultas.id_marcacao')
        ->join('pacientes', 'pacientes.id', '=', 'marcacao.id_paciente')
        ->join('funcionarios', 'marcacao.id_funcionario', '=', 'funcionarios.id')

        ->leftJoin('pagamento', 'pagamento.id_consulta', '=', 'consultas.id')

        ->select(
            'consultas.id',

            'funcionarios.nome as medico_nome',

            'marcacao.data',
            'marcacao.hora',

            'pacientes.nome',
            'pacientes.morada',
            'pacientes.telefone',

            // 🔥 CONTROLO DO ESTADO
            DB::raw('COALESCE(pagamento.status, NULL) as pago'),

            // 🔥 SABER SE É PRESTAÇÃO OU COMPLETO
            'pagamento.formas_pagamentos',

            // 🔥 VALORES (opcional – útil para futuras melhorias visuais)
            DB::raw('COALESCE(pagamento.primeira_prestacao, 0) as valor_pago'),
            DB::raw('COALESCE(pagamento.ultima_prestacao, 0) as valor_divida')
        )

        ->orderBy('marcacao.data', 'desc')

        ->paginate(9);

    return view('pages.facturacao.list', compact("dados"));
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
    // 🔹 Buscar configuração do sistema
    $config = ConfiguracaoSistema::first();
    $formato = $config->formato_fatura ?? 'A4'; // se não existir usa A4

    // 🔹 Dados principais
    $dados = DB::table('consultas')
        ->join('marcacao', 'marcacao.id', '=', 'consultas.id_marcacao')
        ->join('pacientes', 'pacientes.id', '=', 'marcacao.id_paciente')
        ->leftJoin('pagamento', 'pagamento.id_consulta', '=', 'consultas.id') 
        ->where('consultas.id', $id)
        ->select(
            'consultas.id',
            'pacientes.nome', 
            'marcacao.data', 
            'pagamento.formas_pagamentos',
            'pagamento.primeira_prestacao',
            'pagamento.ultima_prestacao',
            'pagamento.dinheiro',
            'pagamento.tpa'
        )
        ->first();

    if ($dados) {
        $dados->dinheiro = $dados->dinheiro ?? 0;
        $dados->tpa = $dados->tpa ?? 0;
    }

    // 🔹 Serviços
    $servicos = DB::table('servico_consulta')
        ->join('servicos', 'servico_consulta.id_servico', '=', 'servicos.id')
        ->select('servicos.nome', 'servicos.preco', 'servico_consulta.quantidade')
        ->where('servico_consulta.id_consulta', $id)
        ->get();

    $sobre = Sobre::find(1);

    // 🔥 ESCOLHA DO TEMPLATE CONFORME FORMATO
    if ($formato === 'POS80') {

        $pdf = Pdf::loadView('pages.facturacao.factura', compact('dados', 'servicos', 'sobre'))
            ->setPaper([0, 0, 226.77, 800], 'portrait'); // largura 80mm

    } else {

        $pdf = Pdf::loadView('pages.facturacao.factura', compact('dados', 'servicos', 'sobre'))
            ->setPaper('a4', 'portrait');

    }

    return $pdf->stream('factura.pdf');
}    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
        $dados = DB::table('consultas')
        ->join('marcacao', 'marcacao.id', '=', 'consultas.id_marcacao')
        ->join('pacientes', 'pacientes.id', '=', 'marcacao.id_paciente')
        ->where('consultas.id', $id)
        ->select('consultas.id','pacientes.nome')
        ->get()[0];
        $total = DB::select("SELECT sum(servicos.preco) as total FROM servico_consulta join servicos on servico_consulta.id_servico = servicos.id where servico_consulta.id_consulta = $id")[0]->total;
        return view('pages.facturacao.pagamento', compact("total", "dados"));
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
    $formas_pagamentos = $request->get('formas_pagamentos');
    $tipoPagamento = $request->get('tipo_pagamento');
    
    // O 'total' enviado pelo formulário de liquidação é o que ele deve AGORA
    $totalConsultaOuDivida = (float) $request->get('total', 0);

    // Valores reais que entraram no caixa hoje
    $dinheiroHoje = (float) $request->get('dinheiro', 0);
    $tpaHoje = (float) $request->get('tpa', 0);
    $valorPagoNestaTransacao = $dinheiroHoje + $tpaHoje;

    $paciente = DB::table('consultas')
        ->join('marcacao', 'consultas.id_marcacao', '=', 'marcacao.id')
        ->join('pacientes', 'marcacao.id_paciente', '=', 'pacientes.id')
        ->where('consultas.id', $id)
        ->select('pacientes.id as id_paciente')->first();

    if (!$paciente) return redirect()->back();

    $dataAtual = now();
    $pagamentoExistente = DB::table('pagamento')->where('id_consulta', $id)->first();

    if ($formas_pagamentos === 'Completo') {
        // Se for completo e já existir registro (ex: virou completo agora), 
        // mantemos a lógica de substituição ou inserção direta.
        DB::table('pagamento')->updateOrInsert(
            ['id_consulta' => $id],
            [
                'id_paciente' => $paciente->id_paciente,
                'formas_pagamentos' => 'Completo',
                'tipo_pagamento' => $tipoPagamento,
                'dinheiro' => $dinheiroHoje,
                'tpa' => $tpaHoje,
                'primeira_prestacao' => $valorPagoNestaTransacao,
                'ultima_prestacao' => 0,
                'created_at' => $pagamentoExistente ? $pagamentoExistente->created_at : $dataAtual,
                'updated_at' => $dataAtual,
                'status' => 1
            ]
        );
        
        return redirect()->route('facturacao.index')->with('success', 'Pagamento efectuado com sucesso.');

    } else {
        // --- LÓGICA DE PRESTAÇÃO / LIQUIDAÇÃO ---
        
        // Buscamos o que já foi pago anteriormente para acumular
        $acumuladoAnterior = $pagamentoExistente ? (float)$pagamentoExistente->primeira_prestacao : 0;
        $dinheiroAnterior  = $pagamentoExistente ? (float)$pagamentoExistente->dinheiro : 0;
        $tpaAnterior       = $pagamentoExistente ? (float)$pagamentoExistente->tpa : 0;

        // Novos Totais (Soma o antigo com o de hoje)
        $novoAcumuladoTotal = $acumuladoAnterior + $valorPagoNestaTransacao;
        $novoTotalDinheiro  = $dinheiroAnterior + $dinheiroHoje;
        $novoTotalTpa       = $tpaAnterior + $tpaHoje;

        // Se o pagamento já existe, estamos liquidando ou pagando mais uma parte
        if ($pagamentoExistente) {
            // Calculamos o restante baseado no valor total original do serviço
            // Assumindo que o total original é a soma da dívida atual + o que já foi pago
            $valorTotalServico = $pagamentoExistente->ultima_prestacao + $acumuladoAnterior;
            $restante = max(0, $valorTotalServico - $novoAcumuladoTotal);

            DB::table('pagamento')->where('id_consulta', $id)->update([
                'tipo_pagamento' => $tipoPagamento, // Atualiza para o método mais recente ou 'Ambos'
                'dinheiro' => $novoTotalDinheiro,   // Acumulado para Produtividade
                'tpa' => $novoTotalTpa,             // Acumulado para Produtividade
                'primeira_prestacao' => $novoAcumuladoTotal, 
                'ultima_prestacao' => $restante,
                'updated_at' => $dataAtual,
                'status' => ($restante <= 0) ? 1 : 0,
            ]);
        } else {
            // Caso seja a primeira vez que entra como prestação
            $restante = max(0, $totalConsultaOuDivida - $valorPagoNestaTransacao);
            
            DB::table('pagamento')->insert([
                'id_consulta' => $id,
                'id_paciente' => $paciente->id_paciente,
                'formas_pagamentos' => 'Prestacao',
                'tipo_pagamento' => $tipoPagamento,
                'dinheiro' => $dinheiroHoje,
                'tpa' => $tpaHoje,
                'primeira_prestacao' => $valorPagoNestaTransacao,
                'ultima_prestacao' => $restante,
                'created_at' => $dataAtual,
                'updated_at' => $dataAtual,
                'status' => ($restante <= 0) ? 1 : 0,
            ]);
        }

        // Se liquidou tudo, volta para faturação geral, senão volta para dívidas
        if (isset($restante) && $restante <= 0) {
            return redirect()->route('facturacao.index')->with('success', 'Dívida liquidada!');
        }
        
        return redirect()->route('pacientesdividas.index')->with('info', 'Pagamento parcial registado.');
    }
} /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public  function search(Request $request){

        $filter = $request->input('filter');

        $dados = DB::table('consultas')
        ->join('marcacao', 'marcacao.id', '=', 'consultas.id_marcacao')
        ->join('pacientes', 'pacientes.id', '=', 'marcacao.id_paciente')
        ->leftjoin('pagamento', 'pagamento.id_consulta', '=', 'consultas.id')
        ->where('pacientes.nome','LIKE','%'.$filter.'%')
        ->select('consultas.id', 'consultas.medico','marcacao.data','marcacao.hora','pacientes.nome','pacientes.morada','pacientes.telefone', 'pagamento.status as pago')
        ->orderBy('marcacao.data', 'desc')->paginate(25);


        return view('pages.facturacao.list', compact('dados','filter'));

    }
public function proforma($id)
{
    // 🔹 Buscar configuração do sistema
    $config = ConfiguracaoSistema::first();
    $formato = $config->formato_fatura ?? 'A4';

    // 🔹 Dados principais (Ajustado para focar no Paciente e Consulta)
    $dados = DB::table('consultas')
        ->join('marcacao', 'marcacao.id', '=', 'consultas.id_marcacao')
        ->join('pacientes', 'pacientes.id', '=', 'marcacao.id_paciente')
        // No caso da proforma, os dados de pagamento podem ser nulos
        ->leftJoin('pagamento', 'pagamento.id_consulta', '=', 'consultas.id') 
        ->where('consultas.id', $id)
        ->select(
            'consultas.id',
            'pacientes.nome', 
            'marcacao.data', 
            'pagamento.formas_pagamentos',
            'pagamento.dinheiro',
            'pagamento.tpa'
        )
        ->first();

    // Garantir valores padrão caso não haja pagamento ainda
    if ($dados) {
        $dados->dinheiro = $dados->dinheiro ?? 0;
        $dados->tpa = $dados->tpa ?? 0;
        $dados->is_proforma = true; // Flag para identificar na View
    }

    // 🔹 Serviços
    $servicos = DB::table('servico_consulta')
        ->join('servicos', 'servico_consulta.id_servico', '=', 'servicos.id')
        ->select('servicos.nome', 'servicos.preco', 'servico_consulta.quantidade')
        ->where('servico_consulta.id_consulta', $id)
        ->get();

    $sobre = Sobre::find(1);

    // 🔥 ESCOLHA DO TEMPLATE (Reaproveitando as views existentes)
    $view = ($formato === 'POS80') ? 'pages.facturacao.faturaproforma_a4' : 'pages.facturacao.faturaproforma';
    
    $pdf = Pdf::loadView($view, compact('dados', 'servicos', 'sobre'));

    if ($formato === 'POS80') {
        $pdf->setPaper([0, 0, 226.77, 800], 'portrait');
    } else {
        $pdf->setPaper('a4', 'portrait');
    }

    return $pdf->stream('fatura_proforma_'.$id.'.pdf');
}
public function liquidar($id)
{
    // Buscar dados do paciente e consulta
    $dados = DB::table('consultas')
        ->join('marcacao', 'marcacao.id', '=', 'consultas.id_marcacao')
        ->join('pacientes', 'pacientes.id', '=', 'marcacao.id_paciente')
        ->leftJoin('pagamento', 'pagamento.id_consulta', '=', 'consultas.id')
        ->where('consultas.id', $id)
        ->select(
            'consultas.id',
            'pacientes.nome',
            DB::raw('COALESCE(pagamento.primeira_prestacao, 0) as primeira_prestacao'),
            DB::raw('COALESCE(pagamento.ultima_prestacao, 0) as ultima_prestacao'),
            'pagamento.formas_pagamentos'
        )
        ->first();

    if (!$dados) {
        return redirect()->back()->with('error', 'Consulta não encontrada.');
    }

    // Calcular total a pagar (restante)
    $total = $dados->ultima_prestacao;

    return view('pages.facturacao.liquidar_divida', compact('dados', 'total'));
}
}