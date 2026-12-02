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
                <h1 class="m-0 text-primary"><i class="fas fa-users"></i> Usuários</h1>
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
                <h3 class="card-title"><i class="fas fa-table"></i> Tabela dos Usuários Cadastrados</h3>
            </div>

            <div class="card-body">
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-sm-4">
                            <a href="{{ route('user.create') }}" class="btn btn-primary">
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

                    <div class="col-md-8">
                        @if(old('id_funcionario'))
                        <div class="alert alert-success py-2 mb-0">
                            <strong>Usuário foi adicionado com sucesso!</strong>
                        </div>
                        @endif
                    </div>

                </div>

                <div class="table-responsive">
                    <table id="example1" class="table table-hover table-bordered align-middle">
                        <thead class="bg-light text-primary">
                            <tr>
                                <th>Nome do Usuário</th>
                                <th>Email</th>
                                <th>Categoria</th>
                                <th class="text-center">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $value)
                            <tr>
                                <td>{{ $value->nome }}</td>
                                <td>{{ $value->email }}</td>
                                <td>
                                    <span class="badge badge-info px-3 py-2">{{ $value->permition }}</span>
                                </td>
                                <td class="text-center">
                                    <form action="{{ route('user.destroy', $value->id) }}" method="post"
                                        class="d-inline" onsubmit="ConfirmarDelete(event, this)">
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

            </div>
            <!-- /.card-body -->

        </div>
    </div>
    <!-- /.card -->

    </div>
</section>

@endsection