@extends('Layout.homeLayout')

@section('content_principal')

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark">
                    <i class="fas fa-calendar-plus text-primary mr-2"></i>Nova Marcação de Consulta
                </h1>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-10 offset-lg-1"> {{-- Centralizar o formulário --}}

                <div class="card card-outline card-primary shadow-sm">
                    <div class="card-header bg-white">
                        <h3 class="card-title font-weight-bold text-muted">
                            Informações da Consulta
                        </h3>
                    </div>

                    <form id="quickForm" action="{{ route('marcacao.store') }}" method="POST">
                        @csrf
                        <div class="card-body">

                            {{-- Mensagens de Erro --}}
                            @if($errors->any())
                            <div class="alert alert-danger alert-dismissible">
                                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                                <h5><i class="icon fas fa-ban"></i> Erro ao validar!</h5>
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif

                            {{-- Hidden ID Paciente --}}
                            <input type="hidden" name="id_paciente" value="{{ $pacientes->id }}">

                            <div class="row">
                                {{-- Dados do Paciente (Somente Leitura) --}}
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><i class="fas fa-user mr-1"></i> Paciente</label>
                                        <input type="text" class="form-control bg-light" value="{{ $pacientes->nome }}"
                                            readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><i class="fas fa-phone mr-1"></i> Telefone</label>
                                        <input type="text" class="form-control bg-light"
                                            value="{{ $pacientes->telefone }}" readonly>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <hr>
                                </div>

                                {{-- Seleção do Médico --}}
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="id_funcionario" class="text-primary">
                                            <i class="fas fa-user-md mr-1"></i> Selecione o Médico Responsável
                                        </label>
                                        <select name="id_funcionario" id="id_funcionario"
                                            class="form-control select2 shadow-sm border-primary @error('id_funcionario') is-invalid @enderror"
                                            style="width: 100%;" required>
                                            <option value="">-- Clique para escolher o médico --</option>
                                            @foreach ($medicos as $medico)
                                            <option value="{{ $medico->id }}"
                                                {{ old('id_funcionario') == $medico->id ? 'selected' : '' }}>
                                                {{ $medico->nome }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                {{-- Data e Hora --}}
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="data"><i class="fas fa-calendar-alt mr-1"></i> Data da
                                            Consulta</label>
                                        <input type="date" name="data" id="data"
                                            class="form-control @error('data') is-invalid @enderror"
                                            value="{{ old('data', date('Y-m-d')) }}" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="hora"><i class="fas fa-clock mr-1"></i> Hora</label>
                                        <input type="time" name="hora" id="hora"
                                            class="form-control @error('hora') is-invalid @enderror"
                                            value="{{ old('hora') }}" required>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-footer bg-light text-right">
                            <a href="{{ url()->previous() }}" class="btn btn-outline-secondary px-4 mr-2">
                                <i class="fas fa-arrow-left mr-1"></i> Voltar
                            </a>
                            <button type="submit" class="btn btn-primary px-5 shadow">
                                <i class="fas fa-check-circle mr-1"></i> Confirmar Marcação
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</section>

@endsection