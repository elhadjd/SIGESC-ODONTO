<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProdutividadeController extends Controller
{
   public function index(Request $request)
{
    // Percentagem fixa de comissão
    $percentagem = 20; 

    $dataInicial = $request->input('data_inicial');
    $dataFinal = $request->input('data_final');

    $query = DB::table('funcionarios')
        // Começamos pelos funcionários para garantir que listamos os médicos corretamente
        ->join('marcacao', 'funcionarios.id', '=', 'marcacao.id_funcionario')
        ->join('consultas', 'marcacao.id', '=', 'consultas.id_marcacao')
        // O Left Join no pagamento é crucial: se não houver pagamento, o total é 0
        ->leftJoin('pagamento', 'consultas.id', '=', 'pagamento.id_consulta')
        ->select(
            'funcionarios.nome as medico',
            'funcionarios.n_ordem',
            // Contamos as consultas realizadas
            DB::raw('COUNT(DISTINCT consultas.id) as total_consultas'),
            // SOMA REAL: Apenas o que entrou em Dinheiro e TPA
            // Usamos COALESCE para transformar valores nulos em 0 antes da soma
            DB::raw('SUM(COALESCE(pagamento.dinheiro, 0) + COALESCE(pagamento.tpa, 0)) as total_pago')
        )
        ->where('funcionarios.funcao', 'LIKE', 'M%dico%') 
        ->groupBy('funcionarios.id', 'funcionarios.nome', 'funcionarios.n_ordem');

    // Filtro de data baseado na data da MARCAÇÃO (quando o serviço foi prestado)
    // Se preferir filtrar por quando o dinheiro entrou, use pagamento.updated_at
    if ($dataInicial) {
        $query->whereDate('marcacao.data', '>=', $dataInicial);
    }

    if ($dataFinal) {
        $query->whereDate('marcacao.data', '<=', $dataFinal);
    }

    $dados = $query->get();

    // Cálculo da comissão baseado no VALOR RECEBIDO
    foreach ($dados as $dado) {
        $dado->percentagem = $percentagem;
        // O cálculo agora é em cima do total_pago (valor líquido em caixa)
        $dado->valor_receber = ($dado->total_pago * $percentagem) / 100;
    }

    return view('pages.produtividade.produtividade', compact('dados', 'dataInicial', 'dataFinal', 'percentagem'));
}
}