@extends('Layout.homeLayout')

@section('content_principal')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-primary font-weight-bold">📊 Estatística Financeira</h1>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">

        {{-- Filtros --}}
        <div class="card shadow-sm mb-3">
            <div class="card-header bg-primary text-white">
                <h3 class="card-title mb-0"><i class="fas fa-filter"></i> Filtros de Pesquisa</h3>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('estatisticafin.index') }}">
                    <div class="row align-items-end">
                        <div class="col-md-4">
                            <label>Data Inicial</label>
                            <input type="date" name="data_inicial" class="form-control"
                                value="{{ $data_inicial ?? '' }}">
                        </div>
                        <div class="col-md-4">
                            <label>Data Final</label>
                            <input type="date" name="data_final" class="form-control" value="{{ $data_final ?? '' }}">
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100"><i class="fas fa-search"></i>
                                Filtrar</button>
                        </div>
                        <div class="col-md-2">
                            {{-- Botão Todos --}}
                            <a href="{{ route('estatisticafin.index') }}" class="btn btn-secondary w-100">
                                <i class="fas fa-list"></i> Todos
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Estatísticas --}}
        <div class="row mb-3">
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body text-center">
                        <h5>Total de Movimentos</h5>
                        <h3>{{ $total_movimentos }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body text-center">
                        <h5>Valor Arrecadado</h5>
                        <h3>{{ number_format($valor_arrecadado, 2, ',', '.') }} AKZ</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body text-center">
                        <h5>Produtividade</h5>
                        <h3>{{ number_format($produtividade, 2) }}%</h3>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tabela de Movimentos --}}
        <div class="card shadow-sm">
            <div class="card-header bg-secondary text-white">
                <h3 class="card-title mb-0"><i class="fas fa-list"></i> Movimentos</h3>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover table-striped mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Consulta</th>
                            <th>Médico</th>
                            <th>Tipo Pagamento</th>
                            <th>Dinheiro</th>
                            <th>TPA</th>
                            <th>Data</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pagamentos as $p)
                        <tr>
                            <td>{{ $p->id }}</td>
                            <td>{{ $p->id_consulta }}</td>
                            <td>{{ $p->medico }}</td>
                            <td>{{ $p->tipo_pagamento }}</td>
                            <td>{{ number_format($p->dinheiro, 2, ',', '.') }}</td>
                            <td>{{ number_format($p->tpa, 2, ',', '.') }}</td>
                            <td>{{ date('d/m/Y', strtotime($p->created_at)) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">Nenhum movimento encontrado.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</section>
@endsection