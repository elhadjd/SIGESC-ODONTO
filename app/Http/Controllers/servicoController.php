<?php

namespace App\Http\Controllers;

use App\Http\Requests\ServicoStoreUpdateRequest;
use Illuminate\Http\Request;
use App\Servico;

class servicoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $servicos = Servico::orderBy('nome')->paginate(8);
        return view('pages.servicos.list', compact("servicos"));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        return view('pages.servicos.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ServicoStoreUpdateRequest $request)
    {
        //

        $data = $request->all();
        if(Servico::create($data)){
            return redirect(route('servico.index'))->withInput();
        }

        return redirect(route('servico.index'))->withInput();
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

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
        $servico=Servico::where('id', $id)->first();
        if (!$servico)
            return redirect()->back();

         return view('pages.servicos.edit',compact('servico'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(ServicoStoreUpdateRequest $request, $id)
    {
        //
        $servico=Servico::where('id',$id)->first();
        if (!$servico)
            return redirect()->back();

        $servico->update($request->all());
        return redirect(route('servico.index'));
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
        $servico=Servico::where('id',$id)->first();
       if (!$servico)
           return redirect()->back();


       $servico->delete();
       return redirect(route('servico.index'));
    }

    public  function search(Request $request){

        $filter=$request->input('filter');
        $modelo=new Servico();
        $servicos = $modelo->search($request->filter);
        return view('pages.servicos.list', compact('servicos','filter'));

    }
}