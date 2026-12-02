@extends('Layout.homeLayout')
@section('content_principal')

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2 align-items-center">
            <div class="col-sm-6">
                <h1 class="m-0 text-primary">
                    <i class="fas fa-file-prescription"></i> Prescrição Médica
                </h1>
            </div>
            <div class="col-sm-6 text-right">
                <small class="text-muted"><i class="far fa-calendar-alt"></i> {{ date('d/m/Y H:i') }}</small>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white">
                        <h3 class="card-title font-weight-bold">
                            <i class="fas fa-pen-nib mr-2"></i> Emitir Nova Receita
                        </h3>
                    </div>

                    <div class="px-4 pt-3">
                        @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                            <i class="fas fa-exclamation-triangle mr-2"></i>
                            <strong>Erro ao processar:</strong> Por favor, corrija os campos abaixo.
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

                    <form id="receitaForm" action="{{ route('receita.store') }}" method="post">
                        @csrf
                        <div class="card-body px-4">
                            <div class="row mb-4">
                                <div class="col-md-8 form-group">
                                    <label for="paciente_nome">
                                        <i class="fas fa-user text-primary mr-1"></i> Nome Completo do Paciente
                                    </label>
                                    <input type="text" name="paciente_nome" class="form-control"
                                        placeholder="Digite o nome do paciente..." required>
                                </div>
                            </div>
                            <div class="col-md-4 form-group">
                                <label for="tipo_receita">
                                    <i class="fas fa-list text-primary mr-1"></i> Tipo de Receita
                                </label>
                                <select name="tipo" class="form-control" id="tipo_receita">
                                    <option value="Comum">Comum</option>
                                    <option value="Controlada">Controlada (Especial)</option>
                                    <option value="Exame">Solicitação de Exames</option>
                                </select>
                            </div>
                        </div>

                        <hr>

                        <div class="row">
                            <div class="col-md-12 form-group">
                                <label for="prescricao">
                                    <i class="fas fa-pills text-primary mr-1"></i> Medicamentos e Posologia
                                </label>
                                <textarea name="prescricao" id="prescricao" rows="8" class="form-control"
                                    placeholder="Ex: 1. Amoxicilina 500mg --- Tomar 1 comprimido de 8 em 8 horas por 7 dias."
                                    required>{{ old('prescricao') }}</textarea>
                                <small class="text-muted">Descreva detalhadamente o medicamento, a dosagem e o tempo
                                    de tratamento.</small>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12 form-group">
                                <label for="observacoes">
                                    <i class="fas fa-comment-medical text-primary mr-1"></i> Recomendações
                                    Adicionais
                                </label>
                                <input type="text" name="observacoes" class="form-control"
                                    placeholder="Ex: Repouso, dieta leve, evitar exposição ao sol..."
                                    value="{{ old('observacoes') }}">
                            </div>
                        </div>
                </div>

                <div class="card-footer bg-light border-top px-4 py-3">
                    <div class="row">
                        <div class="col-sm-6">
                            <button type="submit" class="btn btn-success rounded-pill px-4 shadow-sm font-weight-bold">
                                <i class="fas fa-print mr-2"></i> Finalizar e Imprimir
                            </button>
                            <button type="reset" class="btn btn-outline-secondary rounded-pill px-4 ml-2">
                                Limpar
                            </button>
                        </div>
                        <div class="col-sm-6 text-right">
                            <a href="{{ route('receita.index') }}" class="btn btn-link text-muted mt-1">
                                <i class="fas fa-history mr-1"></i> Histórico de Receitas
                            </a>
                        </div>
                    </div>
                </div>
                </form>
            </div>
        </div>
    </div>
    </div>
</section>

@endsection