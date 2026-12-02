<script type="text/javascript">
function ConfirmarDelete(event, form) {
    event.preventDefault();
    var decision = confirm("Tens a certeza que pretende excluir esta receita?");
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
                <h1 class="m-0 text-primary"><i class="fas fa-file-medical"></i> Receitas Emitidas</h1>
                <p class="text-muted small">Gerencie as prescrições da Clínica Djenda</p>
            </div>
            <div class="col-sm-6 text-right">
                <small class="text-muted" id="dataHoraAtual">{{ date('d/m/Y H:i') }}</small>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <div class="card shadow-sm border-left-primary">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h3 class="card-title text-primary font-weight-bold"><i class="fas fa-list"></i> Histórico de
                    Prescrições</h3>
            </div>

            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-sm-4">
                        <a href="{{ route('receita.create') }}" class="btn btn-primary shadow-sm">
                            <i class="fa fa-plus-circle"></i> Nova Receita
                        </a>
                    </div>
                    <div class="col-sm-8">
                        <form action="#" method="get" class="d-flex justify-content-end">
                            <div class="input-group col-md-6 p-0 shadow-sm">
                                <input name="filter" type="search" class="form-control"
                                    placeholder="Nome do paciente ou código...">
                                <div class="input-group-append">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Sucesso!</strong> {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle border">
                        <thead class="bg-primary text-white">
                            <tr>
                                <th>Data/Hora</th>
                                <th>Código</th>
                                <th>Paciente</th>
                                <th>Tipo</th>
                                <th class="text-center">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($receitas as $receita)
                            <tr>
                                <td class="align-middle">{{ $receita->created_at->format('d/m/Y H:i') }}</td>
                                <td class="align-middle"><span
                                        class="badge badge-light border">{{ $receita->codigo_verificacao }}</span></td>
                                <td class="align-middle font-weight-bold">{{ $receita->paciente_nome }}</td>
                                <td class="align-middle text-uppercase small text-muted">{{ $receita->tipo }}</td>
                                <td class="text-center">
                                    <a href="{{ route('receita.imprimir', $receita->id) }}" target="_blank"
                                        class="btn btn-outline-dark btn-sm rounded-pill px-3 mr-1"
                                        title="Imprimir Receita">
                                        <i class="fa fa-print"></i> Imprimir
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-3 d-flex justify-content-center">
                    {{ $receitas->links() }}
                </div>
            </div>
        </div>
    </div>
</section>
@endsection