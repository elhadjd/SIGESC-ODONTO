@extends('Layout.homeLayout')
@section('content_principal')

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2 align-items-center">
            <div class="col-sm-6">
                <h1 class="m-0 text-primary">
                    <i class="fas fa-hand-holding-medical"></i> Gestão de Serviços
                </h1>
            </div>
            <div class="col-sm-6 text-right">
                <small class="text-muted">{{ date('d/m/Y H:i') }}</small>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-info text-white">
                        <h3 class="card-title font-weight-bold">
                            <i class="fas fa-edit mr-2"></i> Editar Serviço: {{ $servico->nome }}
                        </h3>
                    </div>

                    <div class="px-4 pt-3">
                        @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            <strong>Atenção:</strong> Erro ao atualizar o registro.
                            <ul class="mt-2 mb-0 small">
                                @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="close text-white" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        @endif
                    </div>

                    <form id="quickForm" action="{{route('servico.update', $servico->id)}}" method="post">
                        @csrf
                        @method('put')

                        <div class="card-body px-4">
                            <div class="row">
                                <div class="col-md-8 form-group">
                                    <label for="servicoNome">
                                        <i class="fas fa-tag text-info mr-1"></i> Nome do Serviço
                                    </label>
                                    <input type="text" name="nome"
                                        class="form-control form-control-border border-width-2" id="servicoNome"
                                        value="{{ old('nome', $servico->nome) }}" placeholder="Nome do Serviço"
                                        required>
                                </div>

                                <div class="col-md-4 form-group">
                                    <label for="servicoPreco">
                                        <i class="fas fa-money-check-alt text-info mr-1"></i> Preço Atual (AKZ)
                                    </label>
                                    <input type="number" name="preco"
                                        class="form-control form-control-border border-width-2" id="servicoPreco"
                                        value="{{ old('preco', $servico->preco) }}" step="0.01" placeholder="0.00"
                                        required>
                                </div>
                            </div>

                            <div class="mt-3 p-3 bg-light rounded border shadow-sm">
                                <small class="text-muted d-block">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    <strong>Nota:</strong> Alterar o preço aqui não afetará faturas já emitidas
                                    anteriormente, apenas as novas marcações.
                                </small>
                            </div>
                        </div>

                        <div class="card-footer bg-white border-top-0 px-4 pb-4 mt-2">
                            <button type="submit" class="btn btn-info rounded-pill px-5 shadow-sm font-weight-bold">
                                <i class="fas fa-sync-alt mr-2"></i> Atualizar Dados
                            </button>
                            <a href="{{ route('servico.index') }}"
                                class="btn btn-outline-secondary rounded-pill px-4 ml-2">
                                Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection