@extends('Layout.homeLayout')
@section('content_principal')

<script type="text/javascript">
function ConfirmarDelete(event, form) {
    event.preventDefault();
    var decision = confirm("Tens a certeza que pretende excluir este registo?");
    if (decision) {
        form.submit();
    }
}
</script>

<!-- Content Header -->
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2 align-items-center">
            <div class="col-sm-6">
                <h1 class="m-0 text-primary"><i class="fas fa-file-invoice-dollar"></i> Facturação</h1>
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
                <h3 class="card-title"><i class="fas fa-table"></i> Tabela das Facturas</h3>
            </div>

            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-sm-4">
                        <a href="{{ route('facturacao.create') }}" class="btn btn-primary">
                            <i class="fa fa-plus"></i> Nova Factura
                        </a>
                    </div>
                    <div class="col-sm-8">
                        <form action="{{ route('facturacao.search') }}" method="post"
                            class="d-flex justify-content-end">
                            @csrf
                            <div class="input-group col-md-6 p-0">
                                <input name="filter" value="{{ isset($filter) ? $filter : '' }}" type="search"
                                    class="form-control" placeholder="Pesquisar factura..." required>
                                <div class="input-group-append">
                                    <button type="submit" class="btn btn-outline-primary">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                @if(old('nome'))
                <div class="alert alert-success py-2">
                    <strong>{{ old('nome') }} foi adicionada com sucesso!</strong>
                </div>
                @endif

                <div class="table-responsive">
                    <table id="example1" class="table table-hover table-bordered align-middle">
                        <thead class="bg-light text-primary">
                            <tr>
                                <th>Nome do Paciente</th>
                                <th>Morada</th>
                                <th>Telefone</th>
                                <th>Médico</th>
                                <th>Data</th>
                                <th>Hora</th>
                                <th class="text-center">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($dados as $value)
                            <tr>
                                <td>{{ $value->nome }}</td>
                                <td>{{ $value->morada }}</td>
                                <td>{{ $value->telefone }}</td>
                                <td>{{ $value->medico_nome }}</td>
                                <td>{{ date("d/m/Y", strtotime($value->data)) }}</td>
                                <td>{{ $value->hora }}</td>
                                <td class="text-center">

                                    {{-- ❌ CENÁRIO 1: AINDA NÃO TEM NENHUM PAGAMENTO --}}
                                    @if($value->pago === null)
                                    <a href="{{ route('facturacao.faturaproforma', $value->id) }}"
                                        class="btn btn-secondary btn-sm rounded-pill" target="_blank"
                                        title="Fatura Proforma">
                                        <i class="fas fa-file-invoice"></i>
                                    </a>

                                    <form action="{{ route('facturacao.edit', $value->id) }}" class="d-inline">
                                        <button class="btn btn-success btn-sm rounded-pill" title="Efetuar Pagamento">
                                            <i class="fa fa-shopping-cart"></i>
                                        </button>
                                    </form>

                                    {{-- 🟡 CENÁRIO 2: PAGAMENTO PARCIAL (DÍVIDA ATIVA) --}}
                                    @elseif($value->pago == 0)
                                    <a href="{{ route('facturacao.faturaproforma', $value->id) }}"
                                        class="btn btn-secondary btn-sm rounded-pill" target="_blank" title="Proforma">
                                        <i class="fas fa-file-invoice"></i>
                                    </a>

                                    <a href="{{ route('facturacao.liquidar_divida', $value->id) }}"
                                        class="btn btn-warning btn-sm rounded-pill" title="Liquidar Dívida">
                                        <i class="fas fa-hand-holding-usd"></i>
                                    </a>

                                    <a href="{{ route('facturacao.show', $value->id) }}" target="_blank"
                                        class="btn btn-info btn-sm rounded-pill" title="Recibo Parcial">
                                        <i class="fa fa-print"></i>
                                    </a>

                                    {{-- ✅ CENÁRIO 3: PAGO COMPLETO --}}
                                    @elseif($value->pago == 1)
                                    <a href="{{ route('facturacao.show', $value->id) }}" target="_blank"
                                        class="btn btn-info btn-sm rounded-pill" title="Imprimir Recibo Final">
                                        <i class="fa fa-print"></i>
                                    </a>
                                    @endif

                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {!! $dados->links() !!}
                </div>

            </div>
            <!-- /.card-body -->
        </div>
        <!-- /.card -->

    </div>
</section>

@endsection