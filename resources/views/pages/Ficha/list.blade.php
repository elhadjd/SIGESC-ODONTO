<script type="text/javascript">
function ConfirmarDelete(event, form) {
    event.preventDefault();
    var decision = confirm("Tens a certeza que pretende excluir este registo?");
    if (decision) {
        form.submit();
    }
}
</script>

@extends('Layout.homeLayout')
@section('content_principal')

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2 align-items-center">
            <div class="col-sm-6">
                <h1 class="m-0 text-primary"><i class="fas fa-file-medical"></i> Fichas Clínicas</h1>
            </div>
        </div>
    </div>
</div>
<section class="content">
    <div class="container-fluid">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h3 class="card-title"><i class="fas fa-table"></i> Tabela de Ficha Clínica</h3>
                </div>

                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-sm-4">

                        </div>
                        <div class="col-sm-8">
                            <form action="{{ route('ficha.search') }}" method="post" class="d-flex justify-content-end">
                                @csrf
                                <div class="input-group col-md-6 p-0">
                                    <input name="filter" value="{{ isset($filter) ? $filter : '' }}" type="search"
                                        class="form-control" placeholder="Pesquisar paciente...">
                                    <div class="input-group-append">
                                        <button type="submit" class="btn btn-outline-primary">
                                            <i class="fa fa-search"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    @if(session('success'))
                    <div class="alert alert-success py-2">
                        <strong>{{ session('success') }}</strong>
                    </div>
                    @endif

                    <table id="example1" class="table table-hover table-bordered">
                        <thead class="table-primary">
                            <tr>
                                <th>Nome do Paciente</th>
                                <th>Data de Nascimento</th>
                                <th>Morada</th>
                                <th>Telefone</th>
                                <th class="text-center">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pacientes as $value)
                            <tr>
                                <td class="font-weight-bold">{{ $value->nome }}</td>
                                <td>{{ date("d/m/Y", strtotime($value->nascimento)) }}</td>
                                <td>{{ $value->morada }}</td>
                                <td>{{ $value->telefone }}</td>
                                <td class="text-center">
                                    <a href="{{ route('ficha.show', $value->id) }}" target="_blank"
                                        class="btn btn-info btn-sm rounded-pill px-3">
                                        <i class="fa fa-print"></i> Imprimir
                                    </a>

                                    <form action="#" class="d-inline" method="post"
                                        onsubmit="ConfirmarDelete(event, this)">
                                        @csrf
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {!! $pacientes->links() !!}
                </div>

            </div>
        </div>
    </div>
</section>

@endsection