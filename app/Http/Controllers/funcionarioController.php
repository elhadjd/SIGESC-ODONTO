<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Cargo;
use App\Funcionario;
use App\Http\Requests\FuncionarioStoreUpdateRequest;
use App\Http\Requests\FuncionarioStoreRequest;
use Illuminate\Support\Facades\DB;

class funcionarioController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $funcionarios = Funcionario::orderBy('nome')->paginate(25);
        return view('pages.funcionario.list', compact("funcionarios"));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('pages.funcionario.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(FuncionarioStoreRequest $request)
    {
        $data = $request->all();

        // 🔒 Verificar se já existe funcionário com o mesmo BI
        $existeFuncionario = Funcionario::where('bi', $request->bi)->exists();

        if ($existeFuncionario) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Já existe um funcionário com este número de bilhete (BI).');
        }

        // Atribuir permissão padrão caso não venha do formulário
        $data['permition'] = $request->input('permition', 'Recepcao');

        // Criar funcionário
        if (Funcionario::create($data)) {
            return redirect(route('funcionario.index'))
                ->with('success', 'Funcionário cadastrado e permissão atribuída com sucesso!');
        }

        return redirect(route('funcionario.index'))
            ->with('error', 'Erro ao cadastrar o funcionário.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $funcionario = Funcionario::where('id', $id)->first();
        if (!$funcionario)
            return redirect()->back();

        return view('pages.funcionario.edit', compact('funcionario'));
    }

    /**
     * Update the specified resource in storage.
     */
 public function update(FuncionarioStoreUpdateRequest  $request, $id)
{
    $funcionario = Funcionario::find($id);
    if (!$funcionario) {
        return redirect()->back();
    }

    $existeOutro = Funcionario::where('bi', $request->bi)
        ->where('id', '!=', $id)
        ->exists();

    if ($existeOutro) {
        return redirect()->back()
            ->withInput()
            ->with('error', 'Já existe outro funcionário com este BI.');
    }

    $data = $request->validated();
    $data['permition'] = $request->input('permition', 'Recepcao');

    $funcionario->update($data);

    return redirect()
        ->route('funcionario.index')
        ->with('success', 'Funcionário atualizado com sucesso!');
}
    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $funcionario = Funcionario::where('id', $id)->first();
        if (!$funcionario)
            return redirect()->back();

        $funcionario->delete();

        return redirect(route('funcionario.index'))
            ->with('success', 'Funcionário removido com sucesso!');
    }

    public function search(Request $request)
    {
        $filter = $request->input('filter');
        $modelo = new Funcionario();
        $funcionarios = $modelo->search($request->filter);
        return view('pages.funcionario.list', compact('funcionarios', 'filter'));
    }
}