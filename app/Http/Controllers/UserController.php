<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\User;
use App\Funcionario;
use App\Http\Requests\UserStoreUpdateRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {


        $users = DB::table('users')
        ->join('funcionarios', 'funcionarios.id', '=', 'users.id_funcionario')
        ->select(
            'users.id',
            'funcionarios.nome',
            'users.email',
            'funcionarios.permition'
        )
        ->get();

        return view("pages.users.list",compact('users'));

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        $funcionario=Funcionario::all();
        return view('pages.users.create', compact('funcionario'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(UserStoreUpdateRequest $request)
    {

    $id_funcionario = $request->input('id_funcionario');
    $email = $request->input('email');
    $password = Hash::make($request->input('password'));

        if(DB::insert("INSERT INTO users (id_funcionario, email, password) VALUES ($id_funcionario, '$email', '$password')")){
        return redirect(route('user.index'))->with('success', 'Usuário criado com sucesso!');
    }

    return redirect(route('user.index'))->with('error', 'Erro ao criar o usuário.');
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
        $user=User::where('id',$id)->first();
        if (!$user)
            return redirect()->back();



         return view('pages.users.edit',compact('user'));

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
        //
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
           $user=User::where('id',$id)->first();
               if (!$user)
                   return redirect()->back();


               $user->delete();
               return redirect(route('user.index'));
    }

    public  function search(Request $request){

        $filter=$request->input('filter');
        $modelo=new User();
        $users=$modelo->search($request->filter);
        return view('pages.users.list', compact('users','filter'));

    }
}