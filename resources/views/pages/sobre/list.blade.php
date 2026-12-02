@extends('Layout.homeLayout')
@section('content_principal')

<!-- Cabeçalho -->
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2 align-items-center">
            <div class="col-sm-6">
                <h1 class="m-0 text-primary">
                    <i class="fas fa-building mr-2"></i> Dados da Empresa
                </h1>
            </div>
        </div>
    </div>
</div>
<!-- /.content-header -->

<!-- Conteúdo Principal -->
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">

                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h3 class="card-title"><i class="fas fa-info-circle mr-2"></i> Informações Cadastradas</h3>
                        <button type="button" class="btn btn-light btn-sm" data-toggle="modal"
                            data-target="#modal-editar">
                            <i class="fas fa-edit"></i> Editar Dados
                        </button>
                    </div>

                    <div class="card-body table-responsive">
                        <table id="example1" class="table table-hover table-bordered text-center">
                            <thead class="thead-light">
                                <tr>
                                    <th>Nome da Empresa</th>
                                    <th>Telefone</th>
                                    <th>E-mail</th>
                                    <th>NIF</th>
                                    <th>Endereço</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>{{ $sobre->nome }}</td>
                                    <td>{{ $sobre->telefone }}</td>
                                    <td>{{ $sobre->email }}</td>
                                    <td>{{ $sobre->nif }}</td>
                                    <td>{{ $sobre->endereco }}</td>
                                    <td>
                                        <button class="btn btn-sm btn-info" data-toggle="modal"
                                            data-target="#modal-editar">
                                            <i class="fas fa-pen"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<!-- Modal de Edição -->
<div class="modal fade" id="modal-editar">
    <div class="modal-dialog modal-md">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h4 class="modal-title"><i class="fas fa-edit mr-2"></i> Alterar Dados da Empresa</h4>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form id="quickForm" action="{{ route('sobre.update', $sobre->id) }}" method="post">
                @csrf
                @method('put')
                <div class="modal-body">

                    @if($errors->any())
                    <div class="alert alert-danger">
                        @foreach ($errors->all() as $error)
                        <strong>{{ $error }}</strong><br>
                        @endforeach
                    </div>
                    @endif

                    <div class="form-group">
                        <label>Nome da Empresa</label>
                        <input type="text" name="nome" class="form-control" value="{{ $sobre->nome }}"
                            placeholder="Nome da Empresa" required>
                    </div>

                    <div class="form-group">
                        <label>Número de Telefone</label>
                        <input type="number" name="telefone" class="form-control" value="{{ $sobre->telefone }}"
                            placeholder="Número de Telefone" required>
                    </div>

                    <div class="form-group">
                        <label>E-mail</label>
                        <input type="email" name="email" class="form-control" value="{{ $sobre->email }}"
                            placeholder="E-mail da empresa" required>
                    </div>

                    <div class="form-group">
                        <label>Número de Identificação Fiscal (NIF)</label>
                        <input type="text" name="nif" class="form-control" value="{{ $sobre->nif }}"
                            placeholder="Número de Identificação Fiscal" required>
                    </div>

                    <div class="form-group">
                        <label>Endereço</label>
                        <textarea name="endereco" class="form-control" rows="3" placeholder="Endereço completo"
                            required>{{ $sobre->endereco }}</textarea>
                    </div>

                </div>

                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times mr-1"></i> Cancelar
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-1"></i> Guardar Alterações
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection