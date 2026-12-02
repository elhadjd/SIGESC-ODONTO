@extends('Layout.homeLayout')
@section('content_principal')

<!-- Content Header (Page header) -->
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2 align-items-center">
            <div class="col-sm-6">
                <h1 class="m-0 text-primary">
                    <i class="fas fa-stethoscope"></i> Consultas
                </h1>
            </div>
        </div>
    </div>
</div>
<!-- /.content-header -->

<!-- Main content -->
<section class="content">
    <div class="container-fluid">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">
                    <i class="fas fa-clipboard-list"></i> Tabela das Consultas Marcadas
                </h3>
            </div>

            <div class="card-body">
                {{-- 🔹 Mensagem dinâmica --}}
                @if(isset($hoje) && $hoje)
                @if($dados->isEmpty())
                <div class="alert alert-warning d-flex align-items-center">
                    <i class="fa fa-exclamation-circle mr-2"></i>
                    Não há consulta marcada para o dia de hoje ({{ date('d/m/Y') }}).
                </div>
                @else
                <div class="alert alert-info d-flex align-items-center">
                    <i class="fa fa-calendar-day mr-2"></i>
                    Consultas marcadas para <strong class="ml-1">{{ date('d/m/Y') }}</strong>.
                </div>
                @endif
                @endif


                <!-- Formulário de filtro -->
                <form method="GET" action="{{ route('consulta.index') }}" class="mb-4">
                    <div class="row">
                        <div class="col-md-3">
                            <label for="data_inicial">Data Inicial</label>
                            <input type="date" name="data_inicial" id="data_inicial" class="form-control"
                                value="{{ request('data_inicial') }}" max="{{ date('Y-m-d') }}">
                        </div>

                        <div class="col-md-3">
                            <label for="data_final">Data Final</label>
                            <input type="date" name="data_final" id="data_final" class="form-control"
                                value="{{ request('data_final') }}">
                        </div>
                        <div class=" col-md-6 d-flex align-items-end">
                            <button type="submit" class="btn btn-success mr-2">
                                <i class="fa fa-filter"></i> Filtrar
                            </button>
                            <a href="{{ route('consulta.index', ['todas' => true]) }}" class="btn btn-secondary mr-2">
                                <i class="fa fa-list"></i> Ver Todos
                            </a>
                            <a href="{{ route('ficha.index') }}" class="btn btn-primary">
                                <i class="fa fa-folder-open"></i> Fichas Clínicas
                            </a>
                        </div>
                    </div>
                </form>

                <!-- Pesquisa -->
                <form action="{{ route('consulta.search') }}" method="post" class="mb-3">
                    @csrf
                    <div class="input-group col-md-4 p-0">
                        <input name="filter" value="{{ isset($filter) ? $filter : '' }}" type="search"
                            class="form-control" placeholder="Pesquisar paciente...">
                        <div class="input-group-append">
                            <button type="submit" class="btn btn-outline-primary">
                                <i class="fa fa-search"></i>
                            </button>
                        </div>
                    </div>
                </form>

                {{-- Mensagem de sucesso --}}
                @if(old('detalhe_paciente'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fa fa-check-circle"></i>
                    <strong>{{ old('detalhe_paciente') }}</strong> foi consultado com sucesso!
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                @endif

                <!-- Tabela -->
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle">
                        <thead class="thead-light">
                            <tr>
                                <th>Nome do Paciente</th>
                                <th>Telefone</th>
                                <th>Data Marcada</th>
                                <th>Hora</th>
                                <th>Status</th>
                                <th class="text-center">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($dados as $value)
                            <tr @if(isset($hoje) && $hoje && $value->data == date('Y-m-d')) class="table-success"
                                @endif>
                                <td>{{ $value->nome }}</td>
                                <td>{{ $value->telefone }}</td>
                                <td>{{ date("d/m/Y", strtotime($value->data)) }}</td>
                                <td>{{ $value->hora }}</td>
                                <td>
                                    @if($value->status)
                                    <span class="badge badge-success px-3 py-1">Realizada</span>
                                    @else
                                    <span class="badge badge-danger px-3 py-1">Não Realizada</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <form action="{{ route('consulta.show', $value->id) }}" class="d-inline">
                                        <button type="submit" class="btn btn-info btn-sm" title="Ver Detalhes">
                                            <i class="fa fa-eye"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Paginação -->
                @if(!$hoje && method_exists($dados, 'links'))
                <div class="mt-3">
                    {!! $dados->links() !!}
                </div>
                @endif
            </div>
        </div>
    </div>
</section>

@endsection