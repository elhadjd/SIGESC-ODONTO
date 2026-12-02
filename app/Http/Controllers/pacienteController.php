<?php

namespace App\Http\Controllers;

use App\Http\Requests\PacienteStoreUpdateRequest;
use Illuminate\Http\Request;
use App\Paciente;
use Illuminate\Support\Facades\DB;

class pacienteController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $pacientes = Paciente::orderBy('nome')->paginate(7);
        return view('pages.pacientes.list', compact("pacientes"));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        return view('pages.pacientes.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     *
     */

    public function store(PacienteStoreUpdateRequest $request)
    {
        //
        $data = $request->all();
        if(Paciente::create($data)){
            return redirect(route('paciente.index'))->withInput();
        }

        return redirect(route('paciente.index'))->withInput();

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
        $paciente = Paciente::where('id', $id)->first();
        if (!$paciente)
            return redirect()->back();

         return view('pages.pacientes.edit', compact('paciente'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(PacienteStoreUpdateRequest $request, $id)
    {
        //
        $paciente = Paciente::where('id', $id)->first();
        if (!$paciente)
            return redirect()->back();

        $paciente->update($request->all());
        return redirect(route('paciente.index'));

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

       $paciente = Paciente::where('id', $id)->first();
       if (!$paciente)
           return redirect()->back();

       $paciente->delete();
       return redirect(route('paciente.index'));


    }



    public  function search(Request $request){

        $filter = $request->input('filter');
        $modelo = new Paciente();
        $pacientes = $modelo->search($request->filter);

        return view('pages.pacientes.list', compact('pacientes','filter'));

    }
}