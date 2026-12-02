@extends('Layout.homeLayout')
@section('content_principal')

<!-- Content Header (Page header) -->
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2 align-items-center">
            <div class="col-sm-6">
                <h1 class="m-0 text-primary">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </h1>
            </div>

        </div>
    </div>
</div>
<!-- /.content-header -->

<!-- Main content -->
<section class="content">
    <div class="container-fluid">

        <div class="row mb-4">
            <div class="col-md-12">
                <div
                    class="d-flex align-items-center justify-content-between bg-white p-4 rounded shadow-sm border-left border-primary">
                    <div>
                        <h4 class="mb-1 font-weight-bold text-dark">Olá, {{ Session::get('nome_funcionario') }}!</h4>
                        <p class="text-muted mb-0">Aqui está o resumo do que está acontecendo no sistema hoje,
                            {{ date('d/m/Y') }}.</p>
                    </div>
                    <div class="d-none d-md-block">
                        <i class="fas fa-clinic-medical fa-3x text-light"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">

            @php
            $userPerm = Session::get('permition_user');
            @endphp

            @if($userPerm !== 'Medico')
            <div class="col-12 col-sm-6 col-md-3">
                <div class="info-box shadow-sm mb-3">
                    <span class="info-box-icon bg-info elevation-1"><i class="fas fa-calendar-check"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Marcações</span>
                        <span class="info-box-number h4 font-weight-bold">{{$marcacao->total}}</span>
                        <a href="{{ route('marcacao.index') }}" class="small text-info font-weight-bold">Ver detalhes <i
                                class="fas fa-chevron-right ml-1"></i></a>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-md-3">
                <div class="info-box shadow-sm mb-3">
                    <span class="info-box-icon bg-success elevation-1"><i class="fas fa-user-injured"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Pacientes</span>
                        <span class="info-box-number h4 font-weight-bold">{{$paciente->total}}</span>
                        <a href="{{ route('paciente.index') }}" class="small text-success font-weight-bold">Ver lista <i
                                class="fas fa-chevron-right ml-1"></i></a>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-md-3">
                <div class="info-box shadow-sm mb-3">
                    <span class="info-box-icon bg-warning elevation-1 text-white"><i
                            class="fas fa-file-invoice-dollar"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Faturação</span>
                        <span class="info-box-number h4 font-weight-bold">{{$facturacao->total}}</span>
                        <a href="{{ route('facturacao.index') }}"
                            class="small text-warning font-weight-bold text-dark">Financeiro <i
                                class="fas fa-chevron-right ml-1"></i></a>
                    </div>
                </div>
            </div>
            @endif

            @if($userPerm === 'Medico')
            <div class="col-12 col-sm-6 col-md-4">
                <div class="info-box shadow-sm mb-3">
                    <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-stethoscope"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Minhas Consultas</span>
                        <span class="info-box-number h4 font-weight-bold">{{$marcacao->total}}</span>
                        <a href="{{ route('consulta.index') }}" class="small text-danger font-weight-bold">Atender agora
                            <i class="fas fa-chevron-right ml-1"></i></a>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-md-4">
                <div class="info-box shadow-sm mb-3">
                    <span class="info-box-icon bg-success elevation-1"><i class="fas fa-notes-medical"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Fichas Clínicas</span>
                        <span class="info-box-number h4 font-weight-bold">{{$ficha->total}}</span>
                        <a href="{{ route('ficha.index') }}" class="small text-success font-weight-bold">Consultar
                            históricos <i class="fas fa-chevron-right ml-1"></i></a>
                    </div>
                </div>
            </div>
            @endif

            @if($userPerm === 'Admin')
            <div class="col-12 col-sm-6 col-md-3">
                <div class="info-box shadow-sm mb-3 border-bottom border-danger text-dark">
                    <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-hand-holding-medical"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Serviços Ativos</span>
                        <span class="info-box-number h4 font-weight-bold">{{$servico->total}}</span>
                        <a href="{{ route('servico.index') }}" class="small text-danger font-weight-bold">Gerenciar <i
                                class="fas fa-chevron-right ml-1"></i></a>
                    </div>
                </div>
            </div>
            @endif

        </div>

        <div class="row mt-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 py-3">
                        <h3 class="card-title font-weight-bold text-dark"><i
                                class="fas fa-chart-line mr-2 text-primary"></i> Atividade Semanal</h3>
                    </div>
                    <div class="card-body">
                        <div class="text-center p-5">
                            <i class="fas fa-chart-bar fa-4x text-light mb-3"></i>
                            <p class="text-muted small">Gráfico de desempenho será carregado aqui...</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 py-3">
                        <h3 class="card-title font-weight-bold text-dark"><i class="fas fa-history mr-2 text-info"></i>
                            Acesso Rápido</h3>
                    </div>
                    <div class="card-body p-0">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                <span><i class="fas fa-plus-circle mr-2 text-primary"></i> Nova Marcação</span>
                                <a href="{{ route('marcacao.index') }}"
                                    class="btn btn-xs btn-outline-primary rounded-pill px-3">Abrir</a>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                <span><i class="fas fa-user-plus mr-2 text-success"></i> Cadastrar Paciente</span>
                                <a href="{{ route('paciente.create') }}"
                                    class="btn btn-xs btn-outline-success rounded-pill px-3">Abrir</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection