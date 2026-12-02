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

<!-- Content Header -->
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2 align-items-center">
            <div class="col-sm-6">
                <h1 class="m-0 text-primary"><i class="fas fa-user-tie"></i> Funcionários</h1>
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
                <h3 class="card-title"><i class="fas fa-table"></i> Tabela dos Funcionários Cadastrados</h3>
            </div>

            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-sm-4">
                        <a href="{{ route('funcionario.create') }}" class="btn btn-primary">
                            <i class="fa fa-plus"></i> Novo Funcionário
                        </a>


                    </div>
                    <div class="col-sm-8">
                        <form action="{{ route('funcionario.search') }}" method="post"
                            class="d-flex justify-content-end">
                            @csrf
                            <div class="input-group col-md-6 p-0">
                                <input name="filter" value="{{ isset($filter) ? $filter : '' }}" type="search"
                                    class="form-control" placeholder="Pesquisar funcionário...">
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
                    <strong>{{ old('nome') }} foi adicionado com sucesso!</strong>
                </div>
                @endif

                <div class="table-responsive">
                    <table id="example1" class="table table-hover table-bordered align-middle">
                        <thead class="bg-light text-primary">
                            <tr>
                                <th>Nome do Funcionário</th>
                                <th>Função</th>
                                <th>Número de Ordem</th>
                                <th>Número de Bilhete</th>
                                <th class="text-center">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($funcionarios as $value)
                            <tr>
                                <td>{{ $value->nome }}</td>
                                <td>{{ $value->funcao }}</td>
                                <td>{{ $value->n_ordem }}</td>
                                <td>{{ $value->bi }}</td>
                                <td class="text-center">
                                    <form action="{{ route('funcionario.edit', $value->id) }}" class="d-inline">
                                        <button type="submit" class="btn btn-info btn-sm rounded-pill px-3">
                                            <i class="fa fa-pen"></i> Editar
                                        </button>
                                    </form>
                                    <form action="{{ route('funcionario.destroy', $value->id) }}" class="d-inline"
                                        method="post" onsubmit="ConfirmarDelete(event , this)">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm rounded-pill px-3">
                                            <i class="fa fa-trash"></i> Excluir
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {!! $funcionarios->links() !!}
                </div>

            </div>
            <!-- /.card-body -->
        </div>
        <!-- /.card -->

    </div>
</section>


@endsection