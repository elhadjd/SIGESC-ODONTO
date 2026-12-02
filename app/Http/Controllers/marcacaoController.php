<?php

namespace App\Http\Controllers;

use App\Http\Requests\MarcacaoStoreUpdateRequest;
use Illuminate\Http\Request;
use App\Marcacao;
use App\Paciente;
use App\Funcionario;
use Illuminate\Support\Facades\DB;

class MarcacaoController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('marcacao')
            ->join('pacientes', 'marcacao.id_paciente', '=', 'pacientes.id')
            ->join('funcionarios', 'marcacao.id_funcionario', '=', 'funcionarios.id')
            ->select(
                'marcacao.*',
                'pacientes.nome as paciente_nome',
                'pacientes.telefone',
                'funcionarios.nome as medico_nome'
            )
            ->orderBy('marcacao.data', 'desc')
            ->orderBy('marcacao.hora', 'desc');

        if ($request->filled('data_inicial') && $request->filled('data_final')) {

            $query->whereBetween('marcacao.data', [$request->data_inicial, $request->data_final]);

            $titulo = "Consultas Marcadas de "
                . date('d/m/Y', strtotime($request->data_inicial))
                . " até "
                . date('d/m/Y', strtotime($request->data_final));

        } elseif ($request->has('todas')) {

            $titulo = "Todas as Consultas Marcadas";

        } else {

            $query->whereDate('marcacao.data', date('Y-m-d'));
            $titulo = "Consultas Marcadas Hoje (" . date('d/m/Y') . ")";
        }

        $dados = $query->paginate(25);

        return view('pages.marcacao.list', compact('dados', 'titulo'));
    }

    public function store(MarcacaoStoreUpdateRequest $request)
    {
        $data = $request->validated();

        // pega nome do médico para estatística
        $medico = Funcionario::find($data['id_funcionario']);
        $data['medico'] = $medico->nome ?? null;

        Marcacao::create($data);

        return redirect()
            ->route('marcacao.index')
            ->with('success', 'Consulta agendada com sucesso!');
    }

    public function show($id)
    {
        $pacientes = Paciente::find($id);

        if (!$pacientes) {
            return redirect()->back()->with('error', 'Paciente não encontrado.');
        }

        $medicos = Funcionario::whereIn('funcao', ['Médico', 'Medico', 'medico', 'médico'])
            ->orderBy('nome')
            ->get();

        return view('pages.marcacao.create', compact('pacientes', 'medicos'));
    }

    public function edit($id)
    {
        $dados = DB::table('marcacao')
            ->join('pacientes', 'marcacao.id_paciente', '=', 'pacientes.id')
            ->select(
                'marcacao.*',
                'pacientes.nome as paciente_nome',
                'pacientes.telefone'
            )
            ->where('marcacao.id', $id)
            ->first();

        return view('pages.marcacao.edit', compact('dados'));
    }

    public function update(MarcacaoStoreUpdateRequest $request, $id)
    {
        $marcacao = Marcacao::find($id);

        if (!$marcacao) {
            return redirect()->back()->with('error', 'Marcação não encontrada.');
        }

        $data = $request->validated();

        $medico = Funcionario::find($data['id_funcionario']);
        $data['medico'] = $medico->nome ?? null;

        $marcacao->update($data);

        return redirect()
            ->route('marcacao.index')
            ->with('success', 'Consulta atualizada com sucesso!');
    }

    public function destroy($id)
    {
        $marcacao = Marcacao::find($id);

        if (!$marcacao) {
            return redirect()->back()->with('error', 'Marcação não encontrada.');
        }

        $marcacao->delete();

        return redirect()
            ->route('marcacao.index')
            ->with('success', 'Consulta removida com sucesso!');
    }

    public function search(Request $request)
    {
        $filter = $request->input('filter');

        $dados = DB::table('marcacao')
            ->join('pacientes', 'marcacao.id_paciente', '=', 'pacientes.id')
            ->select(
                'marcacao.*',
                'pacientes.nome as paciente_nome',
                'pacientes.telefone'
            )
            ->where('pacientes.nome', 'LIKE', "%{$filter}%")
            ->orderBy('marcacao.data', 'desc')
            ->paginate(25);

        return view('pages.marcacao.list', compact('dados', 'filter'));
    }

    public function agendaMedico($id)
    {
        $medico = Funcionario::where('id', $id)
            ->where('funcao', 'Médico')
            ->first();

        if (!$medico) {
            return redirect()->back()->with('error', 'Médico não encontrado.');
        }

        $agenda = Marcacao::where('id_funcionario', $id)
            ->join('pacientes', 'marcacao.id_paciente', '=', 'pacientes.id')
            ->select(
                'marcacao.data',
                'marcacao.hora',
                'pacientes.nome as paciente_nome',
                'pacientes.telefone'
            )
            ->orderBy('marcacao.data')
            ->orderBy('marcacao.hora')
            ->get();

        return view('pages.medico.agenda', compact('medico', 'agenda'));
    }
}