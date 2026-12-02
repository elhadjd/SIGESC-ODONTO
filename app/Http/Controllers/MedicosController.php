<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Funcionario;
use App\Marcacao; 
use Illuminate\Support\Facades\Auth;

class MedicosController extends Controller
{
    public function index()
    {
        $medicos = Funcionario::whereIn('funcao', ['Médico', 'Medico'])
            ->orderBy('nome')
            ->paginate(25);
            
        $titulo = "Médicos Cadastrados";
        return view('pages.medico.list', compact('medicos', 'titulo'));
    }

    public function agenda($id = null)
    {
        $userLogado = Auth::user();
        $funcionarioLogado = $userLogado->funcionario;

        // 1. IDENTIFICAÇÃO DA FUNÇÃO
        $funcaoLogada = mb_strtolower($funcionarioLogado->funcao ?? '');
        $isMedico = in_array($funcaoLogada, ['médico', 'medico']);

        // 2. LÓGICA DE PERMISSÃO
        if ($isMedico) {
            /** * RESTRITO: Se o usuário é médico, ele só pode ver a SUA própria agenda.
             * Ignoramos qualquer ID que venha pela URL.
             */
            $medicoParaVisualizar = $funcionarioLogado;
        } else {
            /** * LIVRE: Se for Admin, Recepção ou qualquer outra função, 
             * ele pode visualizar a agenda de qualquer médico pelo ID.
             */
            if (!$id) {
                return redirect()->route('medicos.index')->with('error', 'Selecione um médico.');
            }
            $medicoParaVisualizar = Funcionario::findOrFail($id);
        }

        // 3. BUSCA DOS DADOS DA AGENDA
        $agenda = Marcacao::where('marcacao.id_funcionario', $medicoParaVisualizar->id)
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

        return view('pages.medico.agenda', [
            'medico' => $medicoParaVisualizar,
            'agenda' => $agenda,
            'titulo' => "Agenda: " . $medicoParaVisualizar->nome
        ]);
    }

    public function show($id)
    {
        // Se o admin clicar em "Ver", o show chama a agenda passando o ID selecionado
        return $this->agenda($id);
    }
}