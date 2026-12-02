@extends('Layout.homeLayout')

@section('content_principal')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2 align-items-center">
            <div class="col-sm-6">
                <h1 class="m-0">Produtividade Médica</h1>
            </div>
            <div class="col-sm-6 text-right">
                <button onclick="window.print()" class="btn btn-outline-secondary">
                    <i class="fas fa-print"></i> Imprimir Relatório
                </button>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">

        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h3 class="card-title"><i class="fas fa-user-md mr-2"></i>Resumo de Produtividade por Médico</h3>
            </div>


            <div class="card-body">
                <!-- Filtro por datas -->
                <form method="GET" action="{{ route('produtividade.index') }}" class="mb-4">
                    <div class="row">
                        <div class="col-md-3">
                            <label for="data_inicial">Data Inicial</label>
                            <input type="date" name="data_inicial" id="data_inicial" class="form-control"
                                value="{{ request('data_inicial') }}" max="{{ date('Y-m-d') }}">
                        </div>

                        <div class="col-md-3">
                            <label for="data_final">Data Final</label>
                            <input type="date" name="data_final" id="data_final" class="form-control"
                                value="{{ request('data_final') }}" max="{{ date('Y-m-d') }}">
                        </div>

                        <div class="col-md-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-success">
                                <i class="fa fa-filter"></i> Filtrar Produtividade
                            </button>
                            <a href="{{ route('produtividade.index') }}" class="btn btn-link btn-sm ml-2">Limpar</a>
                        </div>
                    </div>
                </form>
                <!-- Tabela dinâmica -->
                <div class="table-responsive">
                    <table class="table table-hover table-bordered">
                        <thead class="thead-light">
                            <tr>
                                <th>Médico</th>
                                <th>Nº de Consultas</th>
                                <th>Total Pago (Kz)</th>
                                <th>Percentagem (%)</th>
                                <th>Valor a Receber (Kz)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($dados as $item)
                            <tr>
                                <td>{{ $item->medico }}</td>
                                <td>{{ $item->total_consultas }}</td>
                                <td>{{ number_format($item->total_pago, 2, ',', '.') }}</td>
                                <td>{{ $item->percentagem }}%</td>
                                <td class="text-success font-weight-bold">
                                    {{ number_format($item->valor_receber, 2, ',', '.') }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">Nenhum registro encontrado.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="text-muted small mt-3">
                    <i class="fas fa-info-circle"></i>
                    Cada médico recebe {{ $percentagem }}% do valor total das consultas realizadas.
                </div>
            </div>
        </div>
    </div>
</section>
@endsection