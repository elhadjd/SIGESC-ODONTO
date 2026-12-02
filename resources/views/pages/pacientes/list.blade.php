<script type="text/javascript">
function ConfirmarDelete(event, form) {
    event.preventDefault();
    if (confirm("Tens a certeza que pretende excluir este registo?")) {
        form.submit();
    }
}
</script>

@extends('layout.homeLayout')
@section('content_principal')

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2 align-items-center">
            <div class="col-sm-6">
                <h1 class="m-0 text-primary">
                    <i class="fas fa-user-injured"></i> Pacientes
                </h1>
            </div>

        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title">{{ $titulo ?? 'Pacientes Cadastrados'}}</h3>
                </div>

                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-sm-4">
                            <a href="{{ route('paciente.create') }}" class="btn btn-primary">
                                <i class="fa fa-plus"></i> Novo
                            </a>
                        </div>
                        <div class="col-sm-8">
                            <form action="{{ route('paciente.search') }}" method="post"
                                class="d-flex justify-content-end">
                                @csrf
                                <div class="input-group col-md-6 p-0">
                                    <input name="filter" value="{{ isset($filter) ? $filter : '' }}" type="search"
                                        class="form-control" placeholder="Pesquisar pacientes...">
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
                    <div class="alert alert-success">
                        <strong>{{ old('nome') }} foi adicionado com sucesso!</strong>
                    </div>
                    @endif

                    <!-- Tabela -->
                    @if ($pacientes->isEmpty())
                    <div class="alert alert-info text-center">
                        Nenhum paciente cadastrado para o dia atual ({{ date('d/m/Y') }}).
                    </div>
                    @else
                    <table id="example1" class="table table-hover table-bordered">
                        <thead class="thead-light">
                            <tr class="text-center">
                                <th>Nome do Paciente</th>
                                <th>Sexo</th>
                                <th>Data de Nascimento</th>
                                <th>Morada</th>
                                <th>Telefone</th>
                                <th>NIF</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pacientes as $value)
                            <tr class="text-center">
                                <td>{{ $value->nome }}</td>
                                <td>{{ $value->sexo }}</td>
                                <td>{{ date('d/m/Y', strtotime($value->nascimento)) }}</td>
                                <td>{{ $value->morada }}</td>
                                <td>{{ $value->telefone }}</td>
                                <td>{{ $value->nif }}</td>
                                <td>
                                    <form action="{{ route('paciente.edit', $value->id) }}" class="d-inline">
                                        <button type="submit" class="btn btn-info btn-sm">
                                            <i class="fa fa-pen"></i>
                                        </button>
                                    </form>

                                    <form action="{{ route('paciente.destroy', $value->id) }}" method="post"
                                        class="d-inline" onsubmit="ConfirmarDelete(event, this)">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="fa fa-times"></i>
                                        </button>
                                    </form>

                                    <form action="{{ route('marcacao.show', $value->id) }}" class="d-inline">
                                        <button type="submit" class="btn btn-success btn-sm">
                                            <i class="fa fa-eye"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="mt-3">
                        {!! $pacientes->links() !!}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
@endsection