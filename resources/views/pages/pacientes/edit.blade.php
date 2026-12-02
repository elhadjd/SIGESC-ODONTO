@extends('Layout.homeLayout')
@section('content_principal')

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2 align-items-center">
            <div class="col-sm-6">
                <h1 class="m-0 text-primary">
                    <i class="fas fa-calendar-alt"></i> Marcação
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
            <div class="col-md-10">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-info text-white">
                        <h3 class="card-title font-weight-bold">
                            <i class="fas fa-edit mr-2"></i> Alterar Dados da Marcação: {{ $paciente->nome }}
                        </h3>
                    </div>

                    <div class="px-4 pt-3">
                        @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                            <i class="fas fa-exclamation-triangle mr-2"></i>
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

                    <form id="quickForm" action="{{route('paciente.update', $paciente->id)}}" method="post">
                        @csrf
                        @method('put')

                        <div class="card-body px-4">
                            <div class="form-group">
                                <label for="exampleInputNome">
                                    <i class="fas fa-user text-info mr-1"></i> Nome do Paciente
                                </label>
                                <input type="text" name="nome" class="form-control form-control-border border-width-2"
                                    id="exampleInputNome" value="{{$paciente->nome}}" placeholder="Nome do paciente"
                                    required>
                            </div>

                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label><i class="fas fa-venus-mars text-info mr-1"></i> Gênero</label>
                                    <div class="mt-2 d-flex align-items-center border rounded p-2 bg-light shadow-sm"
                                        style="height: calc(2.25rem + 2px);">
                                        <div class="custom-control custom-radio custom-control-inline ml-2">
                                            <input type="radio" id="sexoM" name="sexo" class="custom-control-input"
                                                value="Masculino" {{$paciente->sexo === 'Masculino' ? 'checked' : ''}}>
                                            <label class="custom-control-label font-weight-normal"
                                                for="sexoM">Masculino</label>
                                        </div>
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input type="radio" id="sexoF" name="sexo" class="custom-control-input"
                                                value="Femenino" {{$paciente->sexo === 'Femenino' ? 'checked' : ''}}>
                                            <label class="custom-control-label font-weight-normal"
                                                for="sexoF">Feminino</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6 form-group">
                                    <label for="exampleInputNascimento">
                                        <i class="fas fa-birthday-cake text-info mr-1"></i> Data de Nascimento
                                    </label>
                                    <input type="date" name="nascimento"
                                        class="form-control form-control-border border-width-2"
                                        id="exampleInputNascimento" value="{{$paciente->nascimento}}">
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="exampleInputMorada">
                                    <i class="fas fa-map-marked-alt text-info mr-1"></i> Morada
                                </label>
                                <textarea class="form-control form-control-border border-width-2" name="morada"
                                    id="exampleInputMorada" rows="2"
                                    placeholder="Morada">{{$paciente->morada}}</textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label for="exampleInputTelefone">
                                        <i class="fas fa-phone-alt text-info mr-1"></i> Número de Telefone
                                    </label>
                                    <input type="number" name="telefone"
                                        class="form-control form-control-border border-width-2"
                                        id="exampleInputTelefone" value="{{$paciente->telefone}}"
                                        placeholder="Ex: 9xx xxx xxx">
                                </div>

                                <div class="col-md-6 form-group">
                                    <label for="exampleInputNIF">
                                        <i class="fas fa-id-card text-info mr-1"></i> NIF
                                    </label>
                                    <input type="text" name="nif"
                                        class="form-control form-control-border border-width-2" id="exampleInputNIF"
                                        value="{{$paciente->nif}}" placeholder="NIF">
                                </div>
                            </div>
                        </div>

                        <div class="card-footer bg-white border-top-0 px-4 pb-4">
                            <button type="submit" class="btn btn-info rounded-pill px-5 shadow-sm">
                                <i class="fas fa-check-circle mr-2"></i> Salvar Alterações
                            </button>
                            <a href="{{ route('paciente.index') }}"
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