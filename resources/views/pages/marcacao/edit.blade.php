@extends('Layout.homeLayout')
@section('content_principal')

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2 align-items-center">
            <div class="col-sm-6">
                <h1 class="m-0 text-primary">
                    <i class="fas fa-clock"></i> Agendamento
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
                            <i class="fas fa-calendar-alt mr-2"></i> Reagendar Consulta
                        </h3>
                    </div>

                    <div class="px-4 pt-3">
                        @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            @foreach ($errors->all() as $error)
                            <strong>{{$error}}</strong><br>
                            @endforeach
                            <button type="button" class="close text-white" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        @endif
                    </div>

                    <form id="quickForm" action="{{route('marcacao.update', $dados->id)}}" method="post">
                        @csrf
                        @method('put')

                        <div class="card-body px-4">
                            <input type="hidden" name="id_paciente" value="{{$dados->id_paciente}}">

                            <div class="row bg-light rounded p-3 mb-4 border-left border-info shadow-sm">
                                <div class="col-md-7">
                                    <label class="text-muted small mb-1">Paciente</label>
                                    <p class="h6 font-weight-bold mb-0">{{$dados->nome}}</p>
                                </div>
                                <div class="col-md-5">
                                    <label class="text-muted small mb-1">Contacto</label>
                                    <p class="h6 mb-0">{{$dados->telefone}}</p>
                                </div>
                            </div>

                            <hr class="my-4">

                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label for="exampleInputData">
                                        <i class="fas fa-calendar-day text-info mr-1"></i> Nova Data
                                    </label>
                                    <input type="date" name="data"
                                        class="form-control form-control-border border-width-2" id="exampleInputData"
                                        value="{{$dados->data}}" required>
                                </div>

                                <div class="col-md-6 form-group">
                                    <label for="exampleInputHora">
                                        <i class="fas fa-user-clock text-info mr-1"></i> Novo Horário
                                    </label>
                                    <input type="time" name="hora"
                                        class="form-control form-control-border border-width-2" id="exampleInputHora"
                                        value="{{$dados->hora}}" required>
                                </div>
                            </div>
                        </div>

                        <div class="card-footer bg-white border-top-0 px-4 pb-4 mt-2">
                            <button type="submit" class="btn btn-info rounded-pill px-5 shadow-sm">
                                <i class="fas fa-sync-alt mr-2"></i> Confirmar Reagendamento
                            </button>
                            <a href="{{ url()->previous() }}" class="btn btn-outline-secondary rounded-pill px-4 ml-2">
                                Voltar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection