@extends('Layout.homeLayout')

@section('content_principal')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2 align-items-center">
            <div class="col-sm-6">
                <h1 class="m-0 font-weight-bold text-primary">📊 Contabilidade</h1>
            </div>
            <div class="col-sm-6 text-right">
                <small class="text-muted">Painel de gestão financeira</small>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">

        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h3 class="card-title mb-0"><i class="fas fa-chart-line"></i> Estatísticas Financeiras</h3>
            </div>

            <div class="card-body">
                <div class="row">

                    <!-- FILTROS -->
                    <div class="col-md-5">
                        <form id="filtroForm" action="{{ route('contabilidade.search') }}" method="POST"
                            class="border p-3 rounded bg-light">
                            @csrf
                            <h5 class="mb-3 text-primary">📅 Período de pesquisa</h5>

                            <div class="form-group mb-3">
                                <label for="data_i" class="font-weight-bold">Data Inicial</label>
                                <input type="date" name="data_i" id="data_i" class="form-control"
                                    value="{{ isset($data_i) ? date('Y-m-d', strtotime($data_i)) : '' }}" required>
                            </div>

                            <div class="form-group mb-3">
                                <label for="data_f" class="font-weight-bold">Data Final</label>
                                <input type="date" name="data_f" id="data_f" class="form-control"
                                    value="{{ isset($data_f) ? date('Y-m-d', strtotime($data_f)) : '' }}" required>
                            </div>

                            <h6 class="text-secondary mb-2">💳 Tipo de Pagamento</h6>
                            <div class="d-flex flex-wrap mb-3">
                                @php $filtros = ['Dinheiro', 'TPA', 'Ambos', 'Todos']; @endphp
                                @foreach ($filtros as $f)
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" id="radio_{{ $f }}" name="filtro" class="custom-control-input"
                                        value="{{ $f }}" {{ $f == 'Todos' ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="radio_{{ $f }}">{{ $f }}</label>
                                </div>
                                @endforeach
                            </div>

                            <button type="submit" class="btn btn-primary btn-block">
                                <i class="fas fa-table"></i> Gerar Tabela
                            </button>
                        </form>

                        @if(Route::currentRouteName() === 'contabilidade.search')
                        <form action="{{ route('contabilidade.show') }}" method="POST" class="mt-3" target="_blank">
                            @csrf
                            <input type="hidden" name="data_i" value="{{ $data_i ?? '' }}">
                            <input type="hidden" name="data_f" value="{{ $data_f ?? '' }}">
                            <input type="hidden" name="filtro" value="{{ $filtro ?? '' }}">
                            <button type="submit" class="btn btn-danger btn-block" target="_blank">
                                <i class="fas fa-file-pdf"></i> Imprimir Relatório
                            </button>
                        </form>
                        @endif
                    </div>

                    <!-- ESTATÍSTICAS -->
                    <div class="col-md-3">
                        <div class="border rounded p-3 bg-white shadow-sm">
                            <h5 class="text-center text-primary mb-3">📈 Resumo Financeiro</h5>
                            <p>Movimentos: <strong>{{ $quantidade ?? 0 }}</strong></p>
                            <p>Total de Entradas: <strong>{{ number_format($total ?? 0, 2, ',', '.') }} Kz</strong></p>
                            <hr>
                            <p>Dinheiro: <strong>{{ $quantidadeDinheiro ?? 0 }}</strong></p>
                            <p>TPA: <strong>{{ $quantidadeTPA ?? 0 }}</strong></p>
                            <p>Ambos: <strong>{{ $quantidadeAmbos ?? 0 }}</strong></p>
                        </div>
                    </div>

                    <!-- TABELA -->
                    <div class="col-md-12 mt-4">
                        <div class="table-responsive">
                            <table id="example1" class="table table-striped table-bordered table-hover">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>Paciente</th>
                                        <th>Data</th>
                                        <th>Hora</th>
                                        <th>Tipo de Pagamento</th>
                                        <th>Dinheiro (Kz)</th>
                                        <th>TPA (Kz)</th>
                                        <th>Total (Kz)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($dados ?? [] as $i => $item)
                                    @php
                                    // Somamos apenas o que entrou efetivamente (Dinheiro + TPA)
                                    $totalEntradaReal = ($item->dinheiro ?? 0) + ($item->tpa ?? 0);
                                    @endphp
                                    <tr>
                                        <td>{{ $item->nome }}</td>
                                        <td>{{ $item->data ? date('d/m/Y', strtotime($item->data)) : '---' }}</td>
                                        <td>{{ $item->hora }}</td>
                                        <td>
                                            {{-- Badge elegante para o tipo de pagamento --}}
                                            <span
                                                class="badge {{ $item->tipo_pagamento == 'Dinheiro' ? 'badge-success' : ($item->tipo_pagamento == 'TPA' ? 'badge-primary' : 'badge-info') }}">
                                                {{ $item->tipo_pagamento }}
                                            </span>
                                        </td>
                                        <td class="text-right">{{ number_format($item->dinheiro, 2, ',', '.') }}</td>
                                        <td class="text-right">{{ number_format($item->tpa, 2, ',', '.') }}</td>

                                        {{-- COLUNA CONTABILÍSTICA: Apenas o que entrou --}}
                                        <td class="text-right font-weight-bold">
                                            {{ number_format($totalEntradaReal, 2, ',', '.') }}
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">
                                            <i class="fas fa-excurtion-triangle mr-2"></i>
                                            Nenhum movimento de caixa encontrado para o período selecionado.
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div> <!-- /row -->
            </div> <!-- /card-body -->
        </div> <!-- /card -->

    </div>
</section>
@endsection