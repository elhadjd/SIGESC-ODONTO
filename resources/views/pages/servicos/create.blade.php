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
                    <div class="card-header bg-primary text-white">
                        <h3 class="card-title font-weight-bold">
                            <i class="fas fa-plus-circle mr-2"></i> Novo Serviço ou Procedimento
                        </h3>
                    </div>

                    <div class="px-4 pt-3">
                        @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                            <i class="fas fa-exclamation-triangle mr-2"></i>
                            <strong>Erro ao validar:</strong> Verifique as informações.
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

                    <form id="quickForm" action="{{route('servico.store')}}" method="post">
                        @csrf
                        <div class="card-body px-4">
                            <div class="row">
                                <div class="col-md-8 form-group">
                                    <label for="servicoNome">
                                        <i class="fas fa-tag text-primary mr-1"></i> Nome do Serviço
                                    </label>
                                    <input type="text" name="nome"
                                        class="form-control form-control-border border-width-2" id="servicoNome"
                                        placeholder="Ex: Consulta Geral, Exame de Sangue..." value="{{old('nome')}}"
                                        required>
                                </div>

                                <div class="col-md-4 form-group">
                                    <label for="servicoPreco">
                                        <i class="fas fa-money-bill-wave text-primary mr-1"></i> Preço (AKZ)
                                    </label>
                                    <div class="input-group">
                                        <input type="number" name="preco"
                                            class="form-control form-control-border border-width-2" id="servicoPreco"
                                            placeholder="0.00" step="0.01" value="{{old('preco')}}" required>
                                    </div>
                                </div>
                            </div>

                            <p class="text-muted small mt-2">
                                <i class="fas fa-info-circle mr-1"></i> Certifique-se de que o nome seja claro para
                                facilitar a faturação.
                            </p>
                        </div>

                        <div class="card-footer bg-white border-top-0 px-4 pb-4 mt-2">
                            <button type="submit" class="btn btn-primary rounded-pill px-5 shadow-sm font-weight-bold">
                                <i class="fas fa-save mr-2"></i> Salvar Serviço
                            </button>
                            <button type="reset" class="btn btn-outline-secondary rounded-pill px-4 ml-2">
                                Limpar
                            </button>
                            <a href="{{ route('servico.index') }}" class="btn btn-link text-muted float-right mt-1">
                                Ver Lista de Serviços
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection