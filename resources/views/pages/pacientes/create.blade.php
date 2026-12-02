@extends('Layout.homeLayout')
@section('content_principal')

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2 align-items-center">
            <div class="col-sm-6">
                <h1 class="m-0 text-primary">
                    <i class="fas fa-calendar-check"></i> Marcação de Consulta
                </h1>
            </div>
            <div class="col-sm-6 text-right">
                <small class="text-muted" id="dataHoraAtual">{{ date('d/m/Y H:i') }}</small>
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
                            <i class="fas fa-user-injured mr-2"></i> Dados do Paciente para Agendamento
                        </h3>
                    </div>

                    <div class="px-4 pt-3">
                        @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            <strong>Atenção:</strong> Verifique os erros abaixo.
                            <ul class="mt-2 mb-0">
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

                    <form id="quickForm" action="{{route('paciente.store')}}" method="post">
                        @csrf
                        <div class="card-body px-4">
                            <div class="row">
                                <div class="col-md-12 form-group">
                                    <label for="exampleInputNome">
                                        <i class="fas fa-user text-primary mr-1"></i> Nome do Paciente
                                    </label>
                                    <input type="text" name="nome"
                                        class="form-control form-control-border border-width-2" id="exampleInputNome"
                                        placeholder="Nome completo do paciente" value="{{old('nome')}}" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label><i class="fas fa-venus-mars text-primary mr-1"></i> Gênero</label>
                                    <div class="mt-2">
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input type="radio" id="sexoM" name="sexo" class="custom-control-input"
                                                value="Masculino" checked>
                                            <label class="custom-control-label font-weight-normal"
                                                for="sexoM">Masculino</label>
                                        </div>
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input type="radio" id="sexoF" name="sexo" class="custom-control-input"
                                                value="Femenino">
                                            <label class="custom-control-label font-weight-normal"
                                                for="sexoF">Feminino</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6 form-group">
                                    <label for="exampleInputNascimento">
                                        <i class="fas fa-birthday-cake text-primary mr-1"></i> Data de Nascimento
                                    </label>
                                    <input type="date" name="nascimento"
                                        class="form-control form-control-border border-width-2"
                                        id="exampleInputNascimento" value="{{old('nascimento')}}" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="exampleInputMorada">
                                    <i class="fas fa-map-marked-alt text-primary mr-1"></i> Morada (Endereço)
                                </label>
                                <textarea class="form-control form-control-border border-width-2" name="morada"
                                    id="exampleInputMorada" cols="30" rows="2"
                                    placeholder="Ex: Bairro, Rua, Casa nº">{{old('morada')}}</textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label for="exampleInputTelefone">
                                        <i class="fas fa-phone-alt text-primary mr-1"></i> Telefone / WhatsApp
                                    </label>
                                    <input type="number" name="telefone"
                                        class="form-control form-control-border border-width-2"
                                        id="exampleInputTelefone" placeholder="Ex: 9xx xxx xxx"
                                        value="{{old('telefone')}}" required>
                                </div>

                                <div class="col-md-6 form-group">
                                    <label for="exampleInputNif">
                                        <i class="fas fa-fingerprint text-primary mr-1"></i> NIF
                                    </label>
                                    <input type="text" name="nif"
                                        class="form-control form-control-border border-width-2   @error('nif') is-invalid @enderror"
                                        id="exampleInputNif" placeholder="Número de Identificação Fiscal"
                                        value="{{old('nif')}}">

                                    @error('nif')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="card-footer bg-white border-top-0 px-4 pb-4">
                            <button type="submit" class="btn btn-primary rounded-pill px-5 shadow-sm">
                                <i class="fas fa-save mr-2"></i> Concluir Marcação
                            </button>
                            <button type="reset" class="btn btn-outline-secondary rounded-pill px-4 ml-2">
                                Limpar Campos
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection