<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\FuncionarioController;
use App\Http\Controllers\MarcacaoController;
use App\Http\Controllers\EstatisticafinController;
use App\Http\Controllers\ServicoController;
use App\Http\Controllers\ConsultaController;
use App\Http\Controllers\FacturacaoController;
use App\Http\Controllers\FichaController;
use App\Http\Controllers\SobreController;
use App\Http\Controllers\PacienteController;
use App\Http\Controllers\ContabilidadeController;
use App\Http\Controllers\PacientesdividasController;
use App\Http\Controllers\EstatisticaController;
use App\Http\Controllers\ProdutividadeController;
use App\Http\Controllers\MedicosController;
use App\Http\Controllers\ReceitaController;
use App\Http\Controllers\UserController;

// Rotas protegidas por autenticação
Route::middleware('auth')->group(function () {
    Route::resource('funcionario', FuncionarioController::class);
    Route::resource('marcacao', MarcacaoController::class);
    Route::resource('servico', ServicoController::class);
    Route::resource('consulta', ConsultaController::class);
    Route::resource('facturacao', FacturacaoController::class);
    Route::resource('ficha', FichaController::class);
    Route::resource('sobre', SobreController::class);
    Route::resource('paciente', PacienteController::class);
    Route::resource('contabilidade', ContabilidadeController::class);
    Route::resource('estatistica', EstatisticaController::class);
    Route::resource('produtividade', ProdutividadeController::class);
    Route::resource('estatisticafin', EstatisticafinController::class);
    Route::resource('pacientesdividas', PacientesdividasController::class);
    Route::resource('medicos', MedicosController::class);
    Route::get('/facturacao/proforma/{id}', [App\Http\Controllers\FacturacaoController::class, 'proforma'])
    ->name('facturacao.faturaproforma');
    Route::get('/facturacao/liquidar/{id}', [facturacaoController::class, 'liquidar'])
    ->name('facturacao.liquidar_divida');
    // Rotas da Clínica Djenda
Route::resource('receita', ReceitaController::class);
Route::get('/receita/imprimir/{receita}', [ReceitaController::class, 'imprimir'])->name('receita.imprimir');
    Route::resource('user', UserController::class);
Route::get('/agenda/{id?}', [MedicosController::class, 'agenda'])->name('medicos.agenda');
Route::post('/consulta/{id_consulta}/procedimentos',
    [consultaController::class, 'atualizarProcedimentos']
)->name('consulta.procedimentos.update');


    // Rotas de pesquisa
    Route::any('funcionario/search', [FuncionarioController::class, 'search'])->name('funcionario.search');
    Route::any('paciente/search', [PacienteController::class, 'search'])->name('paciente.search');
    Route::any('servico/search', [ServicoController::class, 'search'])->name('servico.search');
    Route::any('marcacao/search', [MarcacaoController::class, 'search'])->name('marcacao.search');
    Route::any('consulta/search', [ConsultaController::class, 'search'])->name('consulta.search');
    Route::any('facturacao/search', [FacturacaoController::class, 'search'])->name('facturacao.search');
    Route::any('ficha/search', [FichaController::class, 'search'])->name('ficha.search');
    Route::any('dividas/search', [FichaController::class, 'search'])->name('dividas.search');
    Route::any('contabilidade/search', [ContabilidadeController::class, 'search'])->name('contabilidade.search');
    Route::any('contabilidade/show', [ContabilidadeController::class, 'get'])->name('contabilidade.show');
    Route::any('user/search', [UserController::class, 'search'])->name('user.search');

    // Página de cartão
    Route::view('/cartao', 'pages.cartao.cartao')->name('cartao');
});

// Página inicial
Route::get('/', [HomeController::class, 'index'])->name('sistema.home')->middleware('auth');

// Rotas de login e logout
Route::get('/login', [HomeController::class, 'showloginForm'])->name('login');
Route::post('/login/do', [HomeController::class, 'login'])->name('login.do');
Route::post('/logout', [HomeController::class, 'logout'])->name('logout');
Route::get('/home', [HomeController::class, 'index'])->name('home')->middleware('auth');