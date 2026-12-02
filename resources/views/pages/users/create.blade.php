@extends('Layout.homeLayout')

@section('content_principal')

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark">
                    <i class="fas fa-user-shield text-primary mr-2"></i>Gestão de Acessos
                </h1>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-8 offset-lg-2"> {{-- Centralizado para melhor leitura --}}

                <div class="card card-outline card-primary shadow-sm">
                    <div class="card-header bg-white">
                        <h3 class="card-title font-weight-bold">
                            <i class="fas fa-user-plus mr-1"></i> Criar Novo Usuário de Sistema
                        </h3>
                    </div>

                    <form id="quickForm" action="{{ route('user.store') }}" method="post">
                        @csrf
                        <div class="card-body">

                            {{-- Tratamento de Erros --}}
                            @if($errors->any())
                            <div class="alert alert-danger alert-dismissible">
                                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                                <h5><i class="icon fas fa-ban"></i> Atenção!</h5>
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif

                            <div class="row">
                                {{-- Seleção do Funcionário --}}
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="id_funcionario">Vincular a um Funcionário</label>
                                        <select
                                            class="form-control select2 @error('id_funcionario') is-invalid @enderror"
                                            id="id_funcionario" name="id_funcionario" required style="width: 100%;">
                                            <option value="">-- Selecione o funcionário que terá acesso --</option>
                                            @foreach($funcionario as $value)
                                            <option value="{{ $value->id }}"
                                                {{ old('id_funcionario') == $value->id ? 'selected' : '' }}>
                                                {{ $value->nome }} ({{ $value->funcao }})
                                            </option>
                                            @endforeach
                                        </select>
                                        <small class="form-text text-muted">Apenas funcionários cadastrados podem ter
                                            usuários.</small>
                                    </div>
                                </div>

                                {{-- Email / Login --}}
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="email">E-mail de Acesso</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                            </div>
                                            <input type="email" name="email" id="email"
                                                class="form-control @error('email') is-invalid @enderror"
                                                placeholder="exemplo@clinica.com" value="{{ old('email') }}" required>
                                        </div>
                                    </div>
                                </div>

                                {{-- Password --}}
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="password">Senha Temporária</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                            </div>
                                            <input type="password" name="password" id="password"
                                                class="form-control @error('password') is-invalid @enderror"
                                                placeholder="Mínimo 6 caracteres" required>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="card-footer bg-light text-right">
                            <button type="reset" class="btn btn-outline-secondary px-4 mr-2">
                                <i class="fas fa-eraser mr-1"></i> Limpar
                            </button>
                            <button type="submit" class="btn btn-primary px-5 shadow">
                                <i class="fas fa-save mr-1"></i> Criar Acesso
                            </button>
                        </div>
                    </form>
                </div>

                <div class="mt-3 text-center">
                    <a href="{{ route('user.index') }}" class="text-muted">
                        <i class="fas fa-list mr-1"></i> Ver lista de usuários existentes
                    </a>
                </div>

            </div>
        </div>
    </div>
</section>

@endsection