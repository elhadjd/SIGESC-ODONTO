@extends('Layout.homeLayout')

@section('content_principal')

<!-- Content Header -->
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2 align-items-center">
            <div class="col-sm-6">
                <h1 class="m-0 text-primary"><i class="fas fa-users"></i> Pagamentos por Prestação</h1>
            </div>
            <div class="col-sm-6 text-right">
                <small class="text-muted" id="dataHoraAtual"></small>
            </div>
        </div>
    </div>
</div>
<!-- /.content-header -->

<!-- Main content -->
<section class="content">
    <div class="container-fluid">

        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h3 class="card-title"><i class="fas fa-table"></i> Lista de Pacientes com Pagamentos em Prestação</h3>
            </div>

            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-hover table-bordered align-middle">
                        <thead class="bg-light text-primary text-center">
                            <tr>
                                <th>Nome do Paciente</th>
                                <th>Data do Pagamento</th>
                                <th>Primeira Prestação (Paga)</th>
                                <th>Última Prestação (Em Falta)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pacientesdividas as $p)
                            <tr class="text-center">
                                <td>{{ $p->nome }}</td>
                                <td>{{ date('d/m/Y', strtotime($p->data_pagamento)) }}</td>
                                <td class="text-success fw-bold">
                                    {{ number_format($p->primeira_prestacao, 2, ',', '.') }} Kz
                                </td>
                                <td class="text-danger fw-bold">
                                    {{ number_format($p->ultima_prestacao, 2, ',', '.') }} Kz
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted"> Nenhum paciente com pagamento por
                                    prestação encontrado.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-3">
                        {!! $pacientesdividas->links() !!}
                    </div>
                </div>

            </div>
        </div>

    </div>
</section>

@endsection