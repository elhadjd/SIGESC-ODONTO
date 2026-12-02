<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;

class HomeController extends Controller
{
    public function index()
    {
        if (Auth::check()) {
            // Pegar dados do funcionário logado
            $dadosFuncionario = DB::table('users')
                ->join('funcionarios', 'funcionarios.id', '=', 'users.id_funcionario')
                ->select(
                    'funcionarios.id as id_funcionario',
                    'funcionarios.nome',
                    'funcionarios.n_ordem',
                    'funcionarios.permition'
                )
                ->where('users.id', Auth::user()->id)
                ->first();

            if (!$dadosFuncionario) {
                Auth::logout();
                return redirect()->route('login')->withErrors(['Erro ao carregar dados do funcionário.']);
            }

            // Definir variáveis de sessão
            Session::put('id_funcionario', $dadosFuncionario->id_funcionario);
            Session::put('permition_user', $dadosFuncionario->permition);
            Session::put('nome_funcionario', $dadosFuncionario->nome);
            Session::put('ordem_funcionario', $dadosFuncionario->n_ordem);

            // Contagens para o dashboard
            $marcacao = DB::table('marcacao')->where('status', 0)->count();
            $servico = DB::table('servicos')->count();
            $facturacao = DB::table('consultas')->count();
            $paciente = DB::table('pacientes')->count();

            $ficha = DB::table('pacientes')
                ->join('marcacao', 'marcacao.id_paciente', '=', 'pacientes.id')
                ->where('marcacao.status', 1)
                ->count();

            // Retornar a view com os dados
            return view('pages.home.home', [
                'user_logado' => $dadosFuncionario->permition,
                'marcacao' => (object)['total' => $marcacao],
                'servico' => (object)['total' => $servico],
                'facturacao' => (object)['total' => $facturacao],
                'paciente' => (object)['total' => $paciente],
                'ficha' => (object)['total' => $ficha],
            ]);
        }

        return redirect()->route('login');
    }

    public function showloginForm()
    {
        // DB::table('users')->whereId(1)->update(['password'=>Hash::make('Teste1')]);

        return view('pages.login.login');
    }

    public function login(Request $request)
    {
        $credentials = [
            "email" => $request->email,
            "password" => $request->password
        ];

        if (Auth::attempt($credentials)) {
            return redirect()->route("home");
        }

        return redirect()->back()
            ->withInput()
            ->withErrors(["Os dados de acesso não estão correctos! Por favor insira novamente..."]);
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route("home");
    }
}
