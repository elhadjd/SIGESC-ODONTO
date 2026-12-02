<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Receita;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;

class ReceitaController extends Controller
{
    // Listagem de todas as receitas
    public function index()
    {
        $receitas = Receita::orderBy('created_at', 'desc')->paginate(10);
        return view('pages.receita.lista', compact('receitas'));
    }

    public function create()
    {
        return view('pages.receita.receita');
    }

   public function store(Request $request)
{
    $request->validate([
        'paciente_nome' => 'required|string|max:255',
        'prescricao'    => 'required|string',
        'tipo'          => 'required'
    ]);

    // 1. Pegar o usuário logado e o seu registro de funcionário
    $usuarioLogado = auth()->user();
    
    // 2. Buscar os dados do funcionário (onde está o n_ordem e o nome real)
    // Assumindo que o seu model User tem o relacionamento 'funcionario' ou buscando direto:
    $funcionario = \App\Funcionario::find($usuarioLogado->id_funcionario);

    // 3. Montar o nome do médico com o número de ordem para a receita
    $nomeComOrdem = $funcionario 
        ? $funcionario->nome . " (Nº de Ordem: " . ($funcionario->n_ordem ?? 'N/A') . ")"
        : $usuarioLogado->name;

    Receita::create([
        'paciente_nome'      => $request->paciente_nome,
        'id_funcionario'     => $usuarioLogado->id_funcionario, // Usando o ID que adicionamos no banco
        'medico_nome'        => $nomeComOrdem, // Salva o nome já formatado para o PDF
        'tipo'               => $request->tipo,
        'prescricao'         => $request->prescricao,
        'observacoes'        => $request->observacoes,
        'codigo_verificacao' => strtoupper(Str::random(10)),
    ]);

    return redirect()->route('receita.index')
                     ->with('success', 'Receita emitida com sucesso!');
}
    public function imprimir(Receita $receita)
    {
        $customPaper = array(0, 0, 226, 600);
        $pdf = Pdf::loadView('pages.receita.comprovante', compact('receita'))
                  ->setPaper($customPaper);

        return $pdf->stream("receita-{$receita->codigo_verificacao}.pdf");
    }

    public function destroy(Receita $receita)
    {
        $receita->delete();
        return redirect()->route('receita.index')
                         ->with('success', 'Receita excluída com sucesso!');
    }
}