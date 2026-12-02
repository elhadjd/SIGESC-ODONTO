@extends('Layout.homeLayout')
@section('content_principal')

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2 align-items-center">
            <div class="col-sm-6">
                <h1 class="m-0 text-primary">
                    <i class="fas fa-user-edit"></i> Editar Funcionário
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
                    <div class="card-header bg-info text-white">
                        <h3 class="card-title font-weight-bold">
                            <i class="fas fa-sync-alt mr-2"></i> Atualizar Informações de: {{ $funcionario->nome }}
                        </h3>
                    </div>

                    <div class="px-4 pt-3">
                        @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                            <i class="fas fa-exclamation-triangle mr-2"></i>
                            <strong>Corrija os erros abaixo:</strong>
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

                    <form id="quickForm" action="{{route('funcionario.update', $funcionario->id)}}" method="post">
                        @csrf
                        @method('put')

                        <div class="card-body px-4">
                            <div class="row">
                                <div class="col-md-8 form-group">
                                    <label for="InputNome">
                                        <i class="fas fa-user text-info mr-1"></i> Nome do Funcionário
                                    </label>
                                    <input type="text" name="nome"
                                        class="form-control form-control-border border-width-2" id="InputNome"
                                        value="{{$funcionario->nome}}" placeholder="Nome completo" required>
                                </div>

                                <div class="col-md-4 form-group">
                                    <label for="data_nascimento">
                                        <i class="fas fa-calendar-alt text-info mr-1"></i> Data de Nascimento
                                    </label>
                                    <input type="date" name="data_nascimento"
                                        class="form-control form-control-border border-width-2" id="data_nascimento"
                                        value="{{$funcionario->data_nascimento}}" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="exampleInputMorada">
                                    <i class="fas fa-map-marker-alt text-info mr-1"></i> Morada
                                </label>
                                <textarea name="morada" class="form-control form-control-border border-width-2"
                                    id="exampleInputMorada" rows="2" required>{{$funcionario->morada}}</textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label for="exampleInputBI">
                                        <i class="fas fa-id-card text-info mr-1"></i> Número de Bilhete
                                    </label>
                                    <input type="text" name="bi" class="form-control form-control-border border-width-2"
                                        id="exampleInputBI" value="{{$funcionario->bi}}" placeholder="BI" required>
                                </div>

                                <div class="col-md-6 form-group">
                                    <label for="Inputfuncao">
                                        <i class="fas fa-briefcase text-info mr-1"></i> Função
                                    </label>
                                    <select name="funcao" class="form-control form-control-border border-width-2"
                                        id="Inputfuncao" onchange="mostrarNumeroOrdem()" required>
                                        <option value="Admin"
                                            {{ old('funcao', $funcionario->funcao) == 'Admin' ? 'selected' : '' }}>Admin
                                        </option>
                                        <option value="Medico"
                                            {{ old('funcao', $funcionario->funcao) == 'Medico' ? 'selected' : '' }}>
                                            Médico</option>
                                        <option value="Recepcao"
                                            {{ old('funcao', $funcionario->funcao) == 'Recepcao' ? 'selected' : '' }}>
                                            Recepção</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group mt-2" id="campoOrdem" style="display: none;">
                                <div class="p-3 bg-light border rounded shadow-sm">
                                    <label for="InputNumeroOrdem" class="text-info font-weight-bold">Número de Ordem
                                        Profissional</label>
                                    <input type="text" name="n_ordem" class="form-control" id="InputNumeroOrdem"
                                        value="{{ old('n_ordem', $funcionario->n_ordem) }}" placeholder="Ex: ONM-0000">
                                </div>
                            </div>

                            <div class="form-group mt-4">
                                <label class="d-block mb-3 text-secondary font-weight-bold">Permissões de Acesso</label>
                                <div class="d-flex flex-wrap border rounded p-3">
                                    <div class="custom-control custom-radio mr-4">
                                        <input type="radio" id="permAdmin" name="permition" value="Admin"
                                            class="custom-control-input"
                                            {{ $funcionario->permition == 'Admin' ? 'checked' : '' }}>
                                        <label class="custom-control-label font-weight-normal"
                                            for="permAdmin">Administrador</label>
                                    </div>

                                    <div class="custom-control custom-radio mr-4">
                                        <input type="radio" id="permMedico" name="permition" value="Medico"
                                            class="custom-control-input"
                                            {{ $funcionario->permition == 'Medico' ? 'checked' : '' }}>
                                        <label class="custom-control-label font-weight-normal"
                                            for="permMedico">Médico</label>
                                    </div>

                                    <div class="custom-control custom-radio">
                                        <input type="radio" id="permRecepcao" name="permition" value="Recepcao"
                                            class="custom-control-input"
                                            {{ $funcionario->permition == 'Recepcao' ? 'checked' : '' }}>
                                        <label class="custom-control-label font-weight-normal"
                                            for="permRecepcao">Recepção</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-footer bg-white border-top-0 px-4 pb-4">
                            <button type="submit" class="btn btn-info rounded-pill px-5 shadow-sm">
                                <i class="fas fa-check-circle mr-2"></i> Salvar Alterações
                            </button>
                            <a href="{{ route('funcionario.index') }}"
                                class="btn btn-outline-secondary rounded-pill px-4 ml-2">
                                Voltar para Lista
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function mostrarNumeroOrdem() {
    const funcao = document.getElementById('Inputfuncao').value;
    const campoOrdem = document.getElementById('campoOrdem');

    if (funcao === 'Medico') {
        campoOrdem.style.display = 'block';
    } else {
        campoOrdem.style.display = 'none';
        document.getElementById('InputNumeroOrdem').value = '';
    }
}
document.addEventListener('DOMContentLoaded', mostrarNumeroOrdem);
</script>

@endsection