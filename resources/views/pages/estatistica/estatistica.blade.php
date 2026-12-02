@extends('Layout.homeLayout')

@section('content_principal')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-primary font-weight-bold">📊 Estatística Financeira do Médico</h1>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">

        {{-- Filtros --}}
        <div class="card shadow-sm mb-3">
            <div class="card-header bg-primary text-white">
                <h3 class="card-title mb-0">
                    <i class="fas fa-filter"></i> Filtros de Pesquisa
                </h3>
            </div>

            <div class="card-body">
                <form method="GET" action="{{ route('estatistica.index') }}">
                    <div class="row align-items-end">
                        <div class="col-md-4">
                            <label>Data Inicial</label>
                            <input type="date" name="data_inicial" class="form-control"
                                value="{{ request('data_inicial') }}">
                        </div>
                        <div class="col-md-4">
                            <label>Data Final</label>
                            <input type="date" name="data_final" class="form-control"
                                value="{{ request('data_final') }}">
                        </div>

                        @if(in_array(strtolower(trim($funcao)), ['admin', 'recepcao']))
                        <div class="col-md-4">
                            <label>Médico</label>
                            <select name="medico_id" class="form-control">
                                <option value="">-- Todos os Médicos --</option>
                                @foreach($medicos as $medico)
                                <option value="{{ $medico->id }}"
                                    {{ request('medico_id') == $medico->id ? 'selected' : '' }}>
                                    {{ $medico->nome }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        @endif

                    </div>
                </form>
            </div>
        </div>
        <div class="row g-4 mb-4">
            @php
            $totalPacientes = $dados->sum('total_consultas');
            $totalArrecadado = $dados->sum('total_pago');
            $meuGanho = ($totalArrecadado * $percentagem) / 100;
            @endphp

            <div class="col-12 col-sm-6 col-xl-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <p class="text-muted mb-1 fw-medium">Pacientes Atendidos</p>
                                <h3 class="mb-0 fw-bold">{{ number_format($totalPacientes, 0, '', '.') }}</h3>
                            </div>
                            <div class="bg-light-info p-3 rounded-3 text-info">
                                <i class="fas fa-user-injured fa-2x"></i>
                            </div>
                        </div>
                        <div class="mt-3">
                            <span class="badge bg-soft-info text-info">Total do período</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <p class="text-muted mb-1 fw-medium">Faturamento Total</p>
                                <h3 class="mb-0 fw-bold text-dark">{{ number_format($totalArrecadado, 2, ',', '.') }}
                                    <small class="fs-6">Kz</small>
                                </h3>
                            </div>
                            <div class="bg-light-success p-3 rounded-3 text-success">
                                <i class="fas fa-wallet fa-2x"></i>
                            </div>
                        </div>
                        <div class="mt-3">
                            <span class="badge bg-soft-success text-success">Valor Bruto</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-4">
                <div class="card border-0 shadow-sm h-100 border-start border-primary border-4">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <p class="text-muted mb-1 fw-medium">Meu Ganho Líquido</p>
                                <h3 class="mb-0 fw-bold text-primary">{{ number_format($meuGanho, 2, ',', '.') }} <small
                                        class="fs-6">Kz</small></h3>
                            </div>
                            <div class="bg-light-primary p-3 rounded-3 text-primary">
                                <i class="fas fa-chart-line fa-2x"></i>
                            </div>
                        </div>
                        <div class="mt-3 d-flex align-items-center">
                            <span class="badge bg-primary rounded-pill me-2">{{ $percentagem }}%</span>
                            <small class="text-muted">da comissão aplicada</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <style>
        /* Estilos auxiliares para um visual moderno */
        .card {
            transition: transform 0.2s ease;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .bg-light-info {
            background-color: rgba(13, 202, 240, 0.15);
        }

        .bg-light-success {
            background-color: rgba(25, 135, 84, 0.15);
        }

        .bg-light-primary {
            background-color: rgba(13, 110, 253, 0.15);
        }

        .bg-soft-info {
            background-color: rgba(13, 202, 240, 0.1);
        }

        .bg-soft-success {
            background-color: rgba(25, 135, 84, 0.1);
        }

        .fw-bold {
            font-weight: 700 !important;
        }
        </style>

    </div>
</section>
@endsection