<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class EstatisticaController extends Controller
{
    public function index(Request $request)
    {
        $percentagem = 20;
        $dataInicial = $request->input('data_inicial');
        $dataFinal = $request->input('data_final');
        $medicoSelecionado = $request->input('medico_id');

        $user = Auth::user();
        $idFuncionarioLogado = $user->id_funcionario;

        // Buscar dados do funcionário logado
        $funcionarioLogado = DB::table('funcionarios')->where('id', $idFuncionarioLogado)->first();
        $funcao = $funcionarioLogado ? strtolower(trim($funcionarioLogado->funcao)) : null;

        // 1. Lista de médicos para o select (apenas Admin/Recepção)
        $medicos = collect();
        if (in_array($funcao, ['admin', 'recepcao'])) {
            $medicos = DB::table('funcionarios')
                ->whereRaw('LOWER(funcao) = ?', ['medico'])
                ->orderBy('nome')
                ->get();
        }

        // 2. Query Principal (Usando a lógica de Joins do ProdutividadeController)
        $query = DB::table('consultas')
            ->join('marcacao', 'consultas.id_marcacao', '=', 'marcacao.id')
            ->join('funcionarios', 'marcacao.id_funcionario', '=', 'funcionarios.id')
            ->leftJoin('pagamento', 'consultas.id', '=', 'pagamento.id_consulta')
            ->select(
                'funcionarios.id as medico_id',
                'funcionarios.nome as medico',
                DB::raw('COUNT(DISTINCT consultas.id) as total_consultas'),
                DB::raw('COALESCE(SUM(pagamento.dinheiro + pagamento.tpa), 0) as total_pago')
            )
            ->whereRaw('LOWER(funcionarios.funcao) = ?', ['medico']);

        // 3. 🔐 FILTRO DE SEGURANÇA E PERMISSÃO
        if ($funcao === 'medico') {
            // Se for médico, ele SÓ vê os dados dele
            $query->where('funcionarios.id', $idFuncionarioLogado);
        } else {
            // Se for Admin/Recepção e escolheu um médico no filtro
            if ($medicoSelecionado) {
                $query->where('funcionarios.id', $medicoSelecionado);
            }
        }

        // 4. Filtro por Data (usando a data da marcação, como no outro controller)
        if ($dataInicial && $dataFinal) {
            $query->whereBetween('marcacao.data', [$dataInicial, $dataFinal]);
        }

        $dados = $query
            ->groupBy('funcionarios.id', 'funcionarios.nome')
            ->get();

        // 5. Cálculo da Comissão
        foreach ($dados as $dado) {
            $dado->percentagem = $percentagem;
            $dado->valor_receber = ($dado->total_pago * $percentagem) / 100;
        }

        return view('pages.estatistica.estatistica', compact(
            'dados',
            'medicos',
            'medicoSelecionado',
            'dataInicial',
            'dataFinal',
            'percentagem',
            'funcao'
        ));
    }
}