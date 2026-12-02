<script type="text/javascript">
function ConfirmarDelete(event, form) {
    event.preventDefault();
    // Usando uma confirmação nativa mais limpa, ou você poderia usar SweetAlert2 futuramente
    if (confirm("Tens a certeza que pretende excluir este registo?")) {
        form.submit();
    }
}
</script>

@extends('Layout.homeLayout')
@section('content_principal')

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-3 align-items-center">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark font-weight-bold">Gerenciamento de Serviços</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{route('servico.create')}}" class="btn btn-success shadow-sm">
                    <i class="fa fa-plus-circle mr-1"></i> Adicionar Novo Serviço
                </a>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">

        @if(old('nome'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="icon fas fa-check"></i>
            <strong>Sucesso!</strong> O serviço "{{old('nome')}}" foi cadastrado.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        @endif

        <div class="card card-outline card-primary shadow-sm">
            <div class="card-header border-0">
                <div class="d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Listagem de Serviços</h3>

                    <div class="card-tools">
                        <form action="{{route('servico.search')}}" method="post" class="form-inline">
                            @csrf
                            <div class="input-group input-group-sm" style="width: 250px;">
                                <input name="filter" type="text" value="{{ $filter ?? '' }}" class="form-control"
                                    placeholder="Buscar serviço...">
                                <div class="input-group-append">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover m-0">
                        <thead class="thead-light">
                            <tr>
                                <th class="pl-4">Nome do Serviço</th>
                                <th>Preço de Venda</th>
                                <th class="text-center" style="width: 150px;">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($servicos as $value)
                            <tr>
                                <td class="pl-4 align-middle font-weight-600">{{$value->nome}}</td>
                                <td class="align-middle text-primary font-weight-bold">
                                    {{number_format($value->preco, 2, ',', '.')}} <small>Kz</small>
                                </td>
                                <td class="text-center align-middle">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{route('servico.edit', $value->id)}}" class="btn btn-info"
                                            title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <form action="{{route('servico.destroy', $value->id)}}" method="post"
                                            onsubmit="ConfirmarDelete(event, this)" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger" title="Excluir">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center py-4 text-muted">
                                    Nenhum serviço encontrado.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white">
                <div class="d-flex justify-content-center">
                    {{-- 
                        Se a paginação estiver feia, lembre-se de adicionar 
                        Paginator::useBootstrap(); no AppServiceProvider.php 
                    --}}
                    {!! $servicos->appends(['filter' => $filter ?? ''])->links() !!}
                </div>
            </div>
        </div>
    </div>
</section>

@endsection