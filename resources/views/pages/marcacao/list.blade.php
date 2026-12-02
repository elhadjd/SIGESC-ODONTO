@extends('layout.homeLayout')
@section('content_principal')

<script type="text/javascript">
function ConfirmarDelete(event, form) {
    event.preventDefault();
    if (confirm("Tens a certeza que pretende excluir este registo?")) {
        form.submit();
    }
}
</script>

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2 align-items-center">
            <div class="col-sm-6">
                <h1 class="m-0 text-primary">
                    <i class="fas fa-calendar-check"></i> Marcações

                </h1>

            </div>
        </div>
    </div>
</div>
<section class="content">
    <div class="container-fluid">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h3 class="card-title">{{ $titulo ?? 'Consultas Marcadas' }}</h3>
                </div>

                <div class="card-body">
                    {{-- Filtro por intervalo de datas --}}
                    <div class="card-body">

                        <!-- Filtro por datas -->
                        <form method="GET" action="{{ route('marcacao.index') }}" class="mb-4">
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
                                <div class="col-md-6 d-flex align-items-end">
                                    <button type="submit" class="btn btn-success mr-2">
                                        <i class="fa fa-filter"></i> Filtrar
                                    </button>
                                    <a href="{{ route('marcacao.index', ['todas' => true]) }}"
                                        class="btn btn-secondary mr-2">
                                        <i class="fa fa-list"></i> Ver Todos
                                    </a>

                                </div>
                            </div>
                        </form>


                        @if ($dados->isEmpty())
                        <div class="alert alert-info text-center">
                            Nenhuma marcação encontrada para o período selecionado.
                        </div>
                        @else
                        <table id="example1" class="table table-hover table-bordered">
                            <thead class="table-primary">
                                <tr>
                                <tr>
                                    <th>Paciente</th>
                                    <th>Telefone</th>
                                    <th>Médico</th>
                                    <th>Data</th>
                                    <th>Hora</th>
                                    <th>Status</th>
                                    <th class="text-center">Ações</th>
                                </tr>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($dados as $value)
                                <tr>
                                    <td>{{ $value->paciente_nome }}</td>
                                    <td>{{ $value->telefone }}</td>
                                    <td>{{ $value->medico_nome }}</td>
                                    <td>{{ date('d/m/Y', strtotime($value->data)) }}</td>
                                    <td>{{ $value->hora }}</td>
                                    <td>
                                        @if($value->status)
                                        <span class="badge badge-success px-3 py-1">Realizada</span>
                                        @else
                                        <span class="badge badge-danger px-3 py-1">Não Realizada</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <form action="{{ route('marcacao.edit', $value->id) }}" class="d-inline">
                                            <button type="submit" class="btn btn-info btn-sm">
                                                <i class="fa fa-pen"></i>
                                            </button>
                                        </form>
                                        <form action="{{ route('marcacao.destroy', $value->id) }}" method="post"
                                            class="d-inline" onsubmit="ConfirmarDelete(event, this)">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="fa fa-times"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <br>
                        {!! $dados->links() !!}
                        @endif
                    </div>
                </div>
            </div>
        </div>
</section>
@endsection