@extends('Layout.homeLayout')
@section('content_principal')

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2 align-items-center">
            <div class="col-sm-6">
                <h1 class="m-0 text-primary"><i class="fas fa-user-plus"></i> Cadastro de Funcionário</h1>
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
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h3 class="card-title font-weight-bold">
                            <i class="fas fa-edit mr-2"></i> Formulário de Registro
                        </h3>
                    </div>

                    <div class="px-4 pt-3">
                        @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                            <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
                            <button type="button" class="close text-white" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        @endif

                        @if (session('error') || $errors->any())
                        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                            <i class="fas fa-exclamation-triangle mr-2"></i>
                            <strong>Ops! Verifique os campos abaixo:</strong>
                            <ul class="mt-2 mb-0">
                                @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                                @endforeach
                                @if(session('error')) <li>{{ session('error') }}</li> @endif
                            </ul>
                            <button type="button" class="close text-white" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        @endif
                    </div>

                    <form id="quickForm" action="{{route('funcionario.store')}}" method="post">
                        @csrf
                        <div class="card-body px-4">
                            <div class="row">
                                <div class="col-md-8 form-group">
                                    <label for="InputNome"><i class="fas fa-user text-primary mr-1"></i> Nome
                                        Completo</label>
                                    <input type="text" name="nome"
                                        class="form-control form-control-border border-width-2" id="InputNome"
                                        placeholder="Nome do Funcionário" value="{{old('nome')}}" required>
                                </div>

                                <div class="col-md-4 form-group">
                                    <label for="data_nascimento"><i class="fas fa-calendar-alt text-primary mr-1"></i>
                                        Data de Nascimento</label>
                                    <input type="date" name="data_nascimento"
                                        class="form-control form-control-border border-width-2" id="data_nascimento"
                                        value="{{old('data_nascimento')}}" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="morada"><i class="fas fa-map-marker-alt text-primary mr-1"></i>
                                    Morada</label>
                                <textarea name="morada" class="form-control form-control-border border-width-2"
                                    id="morada" rows="2" placeholder="Endereço completo"
                                    required>{{old('morada')}}</textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label for="bi"><i class="fas fa-id-card text-primary mr-1"></i> Número de Bilhete
                                        (BI)</label>
                                    <input type="text" name="bi" class="form-control form-control-border border-width-2"
                                        id="bi" placeholder="Número do documento" value="{{old('bi')}}" required>
                                </div>

                                <div class="col-md-6 form-group">
                                    <label for="Inputfuncao"><i class="fas fa-briefcase text-primary mr-1"></i>
                                        Função</label>
                                    <select name="funcao" class="form-control form-control-border border-width-2"
                                        id="Inputfuncao" onchange="mostrarNumeroOrdem()">
                                        <option value="">-- Selecione a Função --</option>
                                        <option value="Admin" {{ old('funcao') == 'Admin' ? 'selected' : '' }}>
                                            Administrador</option>
                                        <option value="Medico" {{ old('funcao') == 'Medico' ? 'selected' : '' }}>Médico
                                        </option>
                                        <option value="Recepcao" {{ old('funcao') == 'Recepcao' ? 'selected' : '' }}>
                                            Recepção</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group mt-2" id="campoOrdem" style="display: none;">
                                <div class="p-3 bg-light border rounded">
                                    <label for="InputNumeroOrdem" class="text-primary font-weight-bold">Número de Ordem
                                        Profissional</label>
                                    <input type="text" name="n_ordem" class="form-control" id="InputNumeroOrdem"
                                        placeholder="Ex: ONM-12345" value="{{ old('n_ordem') }}">
                                    <small class="text-muted">Obrigatório apenas para médicos.</small>
                                </div>
                            </div>

                            <div class="form-group mt-4">
                                <label class="d-block mb-3 text-secondary font-weight-bold">Nível de Permissão no
                                    Sistema</label>
                                <div class="d-flex flex-wrap">
                                    <div class="custom-control custom-radio mr-4">
                                        <input type="radio" id="permAdmin" class="custom-control-input" value="Admin"
                                            name="permition">
                                        <label class="custom-control-label" for="permAdmin">Administrador</label>
                                    </div>
                                    <div class="custom-control custom-radio mr-4">
                                        <input type="radio" id="permMedico" name="permition" value="Medico"
                                            class="custom-control-input">
                                        <label class="custom-control-label" for="permMedico">Médico</label>
                                    </div>
                                    <div class="custom-control custom-radio">
                                        <input type="radio" id="permRecepcao" name="permition" value="Recepcao"
                                            class="custom-control-input" checked>
                                        <label class="custom-control-label" for="permRecepcao">Recepção</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-footer bg-white border-top-0 px-4 pb-4">
                            <button type="submit" class="btn btn-primary rounded-pill px-5 shadow-sm">
                                <i class="fas fa-save mr-2"></i> Cadastrar Funcionário
                            </button>
                            <a href="{{ route('funcionario.index') }}"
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