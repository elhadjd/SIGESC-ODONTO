@extends('Layout.homeLayout')
@section('content_principal')

<!-- Content Header (Page header) -->
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card card-outline card-primary shadow-sm">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-notes-medical mr-2 text-primary"></i>
                            Editar Planejamento Clínico de Atendimento
                        </h3>
                    </div>
                    <!-- /.card-header -->
                    <!-- form start -->
                    <form method="POST" action="{{ route('consulta.update', $consulta->id ?? 0) }}">
                        @csrf
                        @method('PUT')

                        <div class="card-body p-0">
                            @if($errors->any())
                            <div class="alert alert-danger alert-dismissible m-3">
                                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                                <h5><i class="icon fas fa-ban"></i> Atenção!</h5>
                                @foreach ($errors->all() as $error)
                                <li>{{$error}}</li>
                                @endforeach
                            </div>
                            @endif
                            <input type="hidden" value="{{Session::get('nome_funcionario')}}" name="medico">

                            <nav class="bg-light border-bottom">
                                <div class="nav nav-tabs nav-fill" id="nav-tab" role="tablist">
                                    <a class="nav-item nav-link active py-3" id="nav-dados-tab" data-toggle="tab"
                                        href="#nav-dados">
                                        <i class="fas fa-user-circle mr-1"></i> Dados do Paciente
                                    </a>
                                    <a class="nav-item nav-link py-3" id="nav-perguntas-tab" data-toggle="tab"
                                        href="#nav-perguntas">
                                        <i class="fas fa-clipboard-list mr-1"></i> Anamnese
                                    </a>
                                    <a class="nav-item nav-link py-3" id="nav-perguntas2-tab" data-toggle="tab"
                                        href="#nav-perguntas2">
                                        <i class="fas fa-comment-medical mr-1"></i> Queixas e Exame
                                    </a>
                                    <a class="nav-item nav-link py-3" id="nav-planejamento-tab" data-toggle="tab"
                                        href="#nav-planejamento">
                                        <i class="fas fa-tooth mr-1"></i> Adicionar Procedimentos
                                    </a>
                                    <a class="nav-item nav-link py-3" id="nav-Atendimento-tab" data-toggle="tab"
                                        href="#nav-Atendimento">
                                        <i class="fas fa-calendar-check mr-1"></i> Atendimento Hoje
                                    </a>
                                </div>
                            </nav>

                            <div class="tab-content p-4" id="nav-tabContent">
                                <!-- Aba Dados do Paciente -->
                                <div class="tab-pane fade show active" id="nav-dados" role="tabpanel">
                                    <div class="row">
                                        <input type="hidden" name="id_marcacao" value="{{$dados->id_marcacao}}">
                                        <div class="form-group col-md-5">
                                            <label class="text-muted small uppercase">Nome do Paciente</label>
                                            <input type="text" class="form-control form-control-border border-width-2"
                                                value="{{$dados->nome}}" disabled>
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label class="text-muted small uppercase">Data de Nascimento</label>
                                            <input type="date" class="form-control form-control-border"
                                                value="{{$dados->nascimento}}" disabled>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="text-muted small uppercase">Sexo</label>
                                            <input type="text" class="form-control form-control-border"
                                                value="{{$dados->sexo}}" disabled>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="text-muted small uppercase">Telefone</label>
                                            <input type="text" class="form-control form-control-border"
                                                value="{{$dados->telefone}}" disabled>
                                        </div>
                                    </div>
                                </div>

                                <!-- Aba Anamnese -->
                                <div class="tab-pane fade p-5" id="nav-perguntas" role="tabpanel">
                                    <div class="form-row">
                                        <!-- Seus campos de anamnese existentes -->
                                        <div class="form-group col-md-6">
                                            <label>Já Fez Consulta Dentária Alguma Vez?</label><br>
                                            <div class="custom-control custom-radio custom-control-inline">
                                                <input type="radio" id="customRadioInline13" name="consulta_status"
                                                    class="custom-control-input" value="1"
                                                    {{ old('consulta_status', $consulta->consulta_status ?? null) == 1 ? 'checked' : '' }}>
                                                <label class="custom-control-label"
                                                    for="customRadioInline13">Sim</label>
                                            </div>
                                            <div class="custom-control custom-radio custom-control-inline">
                                                <input type="radio" id="customRadioInline14" name="consulta_status"
                                                    class="custom-control-input" value="0"
                                                    {{ old('consulta_status', $consulta->consulta_status ?? 0) == 0 ? 'checked' : '' }}>
                                                <label class="custom-control-label"
                                                    for="customRadioInline14">Não</label>
                                            </div>
                                        </div>
                                        <!-- ... outros campos de anamnese ... -->
                                    </div>
                                </div>

                                <!-- Aba Queixas e Exame -->
                                <div class="tab-pane fade p-5" id="nav-perguntas2" role="tabpanel">
                                    <div class="form-row">
                                        <div class="form-group col-md-6">
                                            <label>QUEIXA PRINCIPAL</label>
                                            <textarea class="form-control" cols="30" rows="4"
                                                placeholder="Escreva aqui a queixa do paciente"
                                                name="queija_principal">{{ old('queija_principal', $consulta->queija_principal ?? '') }}</textarea>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>EXAME FÍSICO</label>
                                            <textarea class="form-control" cols="30" rows="4"
                                                placeholder="Escreva aqui os detalhes do exame físico..."
                                                name="exame_fisico">{{ old('exame_fisico', $consulta->exame_fisico ?? '') }}</textarea>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Observação</label>
                                            <textarea class="form-control" cols="30" rows="4"
                                                placeholder="Escreva aqui os detalhes do planejamento..."
                                                name="planejamento">{{ old('planejamento', $consulta->planejamento ?? '') }}</textarea>
                                        </div>
                                    </div>
                                </div>

                                <!-- Aba Adicionar Procedimentos -->
                                <div class="tab-pane fade p-4" id="nav-planejamento" role="tabpanel">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <h4 class="mb-4"><i class="fas fa-tooth text-primary"></i> Adicionar Novos
                                                Procedimentos</h4>

                                            <div class="alert alert-info">
                                                <i class="fas fa-info-circle"></i> Aqui você pode adicionar novos
                                                procedimentos ao planejamento do paciente.
                                            </div>

                                            <div class="form-group mb-4">
                                                <label for="select-procedimento"><strong>Selecione o
                                                        Procedimento:</strong></label>
                                                <select id="select-procedimento" class="form-control form-control-lg"
                                                    onchange="alternarVisibilidadeServico(this.value)">
                                                    <option value="">-- Escolha um serviço --</option>
                                                    @foreach($servico as $s)
                                                    <option value="{{ $s->id }}" data-preco="{{ $s->preco }}"
                                                        data-nome="{{ $s->nome }}">{{ $s->nome }}
                                                        ({{ number_format($s->preco, 2, ',', '.') }} kz)</option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div id="container-servicos">
                                                @foreach($servico as $s)
                                                <div class="card card-outline card-primary mb-4 shadow-sm servico-card"
                                                    id="card-servico-{{ $s->id }}" style="display: none;">
                                                    <div class="card-header bg-light">
                                                        <h3 class="card-title">
                                                            <strong>{{ $s->nome }}</strong>
                                                        </h3>
                                                    </div>
                                                    <div class="card-body">
                                                        <p class="text-muted small">Selecione os dentes para este
                                                            procedimento:</p>

                                                        <div class="d-flex flex-wrap justify-content-center odontograma-grade"
                                                            data-servico-id="{{ $s->id }}" data-preco="{{ $s->preco }}"
                                                            data-nome="{{ $s->nome }}">
                                                            <!-- Dentes superiores -->
                                                            <div class="row w-100 justify-content-center mb-2">
                                                                @foreach([18,17,16,15,14,13,12,11,21,22,23,24,25,26,27,28]
                                                                as $num)
                                                                <div class="tooth-box"
                                                                    onclick="selecionarDente(this, {{ $s->id }}, {{ $num }})">
                                                                    {{ $num }}</div>
                                                                @endforeach
                                                            </div>
                                                            <!-- Dentes inferiores -->
                                                            <div class="row w-100 justify-content-center mb-3">
                                                                @foreach([48,47,46,45,44,43,42,41,31,32,33,34,35,36,37,38]
                                                                as $num)
                                                                <div class="tooth-box"
                                                                    onclick="selecionarDente(this, {{ $s->id }}, {{ $num }})">
                                                                    {{ $num }}</div>
                                                                @endforeach
                                                            </div>
                                                            <!-- Dentes decíduos -->
                                                            <div
                                                                class="row w-100 justify-content-center border-top pt-2">
                                                                @foreach([55,54,53,52,51,61,62,63,64,65] as $num)
                                                                <div class="tooth-box child-tooth"
                                                                    onclick="selecionarDente(this, {{ $s->id }}, {{ $num }})">
                                                                    {{ $num }}</div>
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="card-footer bg-white">
                                                        <span>Selecionados: <b
                                                                id="selecionados-{{ $s->id }}">Nenhum</b></span>
                                                        <span class="float-right text-primary">Subtotal: <b
                                                                id="subtotal-{{ $s->id }}">0,00</b> kz</span>
                                                    </div>
                                                </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>

                                    <div class="sticky-bottom bg-info text-white p-3 rounded shadow-lg mt-4">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <small class="d-block">TOTAL DOS NOVOS PROCEDIMENTOS:</small>
                                                <h2 id="valor-total-geral" class="mb-0">0,00 kz</h2>
                                            </div>
                                            <button type="button" class="btn btn-lg btn-light text-primary"
                                                onclick="adicionarProcedimentos()">
                                                <i class="fas fa-plus-circle"></i> Adicionar Procedimentos
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Aba Atendimento Hoje -->
                                <div class="tab-pane fade p-5" id="nav-Atendimento" role="tabpanel">
                                    <div class="form-row">
                                        <div class="col-12">
                                            <h5 class="mb-3">Procedimentos Planejados</h5>
                                            <table class="table table-bordered mt-3">
                                                <thead class="thead-light">
                                                    <tr>
                                                        <th>Procedimento</th>
                                                        <th>Dente</th>
                                                        <th>Status</th>
                                                        <th>Realizar Hoje</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($planejamento as $item)
                                                    <tr
                                                        class="{{ $item->status == 'realizado' ? 'table-success' : '' }}">
                                                        <td>{{ $item->nome_servico }}</td>
                                                        <td><strong>{{ $item->dente ?: '—' }}</strong></td>
                                                        <td>
                                                            @if($item->status == 'realizado')
                                                            <span class="badge badge-success">Realizado</span>
                                                            @else
                                                            <span class="badge badge-warning">Pendente</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if($item->status != 'realizado')
                                                            <input type="checkbox" name="realizados[]"
                                                                value="{{ $item->id }}" class="chk-realizar">
                                                            @else
                                                            <i class="fas fa-check-circle text-success fa-lg"></i>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>

                                            <!-- Container para novos procedimentos -->
                                            <div id="novos-procedimentos-container" style="display: none;">
                                                <h5 class="mb-3 mt-4">Novos Procedimentos a Serem Adicionados</h5>
                                                <table class="table table-bordered">
                                                    <thead class="thead-light">
                                                        <tr>
                                                            <th>Procedimento</th>
                                                            <th>Dente</th>
                                                            <th>Remover</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="tabela-novos-procedimentos">
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div><!-- /.card-body -->

                        <div class="card-footer">
                            <button type="submit" class="btn btn-success" onclick="return prepararEnvio()">
                                <i class="fas fa-save"></i> Finalizar
                            </button>
                            <a href="{{ url()->previous() }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Cancelar
                            </a>
                        </div>

                        <!-- Campos ocultos -->
                        <input type="hidden" name="finalizar" id="acao_finalizar" value="1">
                        <input type="hidden" name="novos_procedimentos_json" id="novos_procedimentos_json">
                    </form>
                </div><!-- /.card -->
            </div><!-- /.col -->
        </div><!-- /.row -->
    </div><!-- /.container-fluid -->
</section>

<style>
.tooth-box {
    width: 35px;
    height: 35px;
    border: 1px solid #dee2e6;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 2px;
    cursor: pointer;
    font-size: 12px;
    font-weight: bold;
    transition: all 0.2s;
    background: #fff;
}

.tooth-box:hover {
    background: #f0f0f0;
    border-color: #007bff;
}

.tooth-box.selected {
    background-color: #007bff !important;
    color: white;
    border-color: #0056b3;
}

.child-tooth {
    background-color: #fff9e6;
}

.odontograma-grade {
    user-select: none;
}

.table-success {
    background-color: #d4edda !important;
}

.badge {
    font-size: 85%;
    padding: 0.4em 0.8em;
}

.btn-remover {
    cursor: pointer;
    color: #dc3545;
    transition: all 0.2s;
}

.btn-remover:hover {
    color: #c82333;
    transform: scale(1.1);
}
</style>

<script>
// Variáveis globais
let planejamento = {}; // { servicoId: [dentes] }
let novosProcedimentos = []; // Array para armazenar os novos procedimentos

// ===============================
// FUNÇÕES PARA ALERGIA E DOENÇA
// ===============================
function descricaoDoenca() {
    let sim = document.getElementById('customRadioInline18').checked;
    document.getElementById('desc_doenca').style.display = sim ? "block" : "none";
}

function descricaoAlergia() {
    let sim = document.getElementById('customRadioInline11').checked;
    document.getElementById('desc_alergia').style.display = sim ? "block" : "none";
}

// ===============================
// FUNÇÕES DO ODONTOGRAMA
// ===============================
function alternarVisibilidadeServico(id) {
    document.querySelectorAll('.servico-card').forEach(card => card.style.display = 'none');

    if (id) {
        document.getElementById('card-servico-' + id).style.display = 'block';
        if (!planejamento[id]) {
            planejamento[id] = [];
        }
        calcularTotalGeral();
    }
}

function selecionarDente(elemento, servicoId, numDente) {
    elemento.classList.toggle('selected');

    if (!planejamento[servicoId]) {
        planejamento[servicoId] = [];
    }

    const index = planejamento[servicoId].indexOf(numDente);
    if (index > -1) {
        planejamento[servicoId].splice(index, 1);
    } else {
        planejamento[servicoId].push(numDente);
    }

    atualizarResumo(servicoId);
}

function atualizarResumo(servicoId) {
    const card = document.querySelector(`#card-servico-${servicoId} .odontograma-grade`);
    const preco = parseFloat(card?.dataset.preco) || 0;
    const dentes = planejamento[servicoId];
    const subtotal = dentes.length > 0 ? dentes.length * preco : preco;

    document.getElementById(`selecionados-${servicoId}`).innerText =
        dentes.length > 0 ? dentes.join(', ') : "Nenhum";

    const subtotalEl = document.getElementById(`subtotal-${servicoId}`);
    subtotalEl.innerText = subtotal.toLocaleString('pt-BR', {
        minimumFractionDigits: 2
    });

    calcularTotalGeral();
}

function calcularTotalGeral() {
    let total = 0;

    for (const servicoId in planejamento) {
        const card = document.querySelector(`#card-servico-${servicoId} .odontograma-grade`);
        const preco = parseFloat(card?.dataset.preco) || 0;
        const qtd = planejamento[servicoId].length;
        total += qtd > 0 ? preco * qtd : preco;
    }

    document.getElementById('valor-total-geral').innerText =
        total.toLocaleString('pt-BR', {
            minimumFractionDigits: 2
        }) + " kz";
}

// ===============================
// ADICIONAR PROCEDIMENTOS
// ===============================
function adicionarProcedimentos() {
    const select = document.getElementById('select-procedimento');
    const tbodyNovos = document.getElementById("tabela-novos-procedimentos");
    const containerNovos = document.getElementById("novos-procedimentos-container");

    let temProcedimento = false;
    let novosAdicionados = 0;

    for (const servicoId in planejamento) {
        const dentes = planejamento[servicoId];

        // Pega os dados do serviço
        const opcao = select.querySelector(`option[value="${servicoId}"]`);
        const nomeServico = opcao ? opcao.dataset.nome : `Serviço #${servicoId}`;

        if (dentes.length === 0) {
            // Procedimento sem dente específico
            temProcedimento = true;

            // Verifica se já não foi adicionado
            const existe = novosProcedimentos.some(p =>
                p.servico_id == servicoId && p.dente === null
            );

            if (!existe) {
                novosAdicionados++;
                const novoId = Date.now() + Math.random(); // ID temporário

                novosProcedimentos.push({
                    id_temp: novoId,
                    servico_id: servicoId,
                    nome: nomeServico,
                    dente: null
                });

                const tr = document.createElement("tr");
                tr.id = `novo-proc-${novoId}`;
                tr.innerHTML = `
                    <td>${nomeServico}</td>
                    <td>—</td>
                    <td class="text-center">
                        <i class="fas fa-trash-alt btn-remover" onclick="removerProcedimento('${novoId}')"></i>
                    </td>
                `;
                tbodyNovos.appendChild(tr);
            }
        } else {
            // Procedimentos com dentes específicos
            dentes.forEach(dente => {
                temProcedimento = true;

                // Verifica se já não foi adicionado
                const existe = novosProcedimentos.some(p =>
                    p.servico_id == servicoId && p.dente == dente
                );

                if (!existe) {
                    novosAdicionados++;
                    const novoId = Date.now() + Math.random(); // ID temporário

                    novosProcedimentos.push({
                        id_temp: novoId,
                        servico_id: servicoId,
                        nome: nomeServico,
                        dente: dente
                    });

                    const tr = document.createElement("tr");
                    tr.id = `novo-proc-${novoId}`;
                    tr.innerHTML = `
                        <td>${nomeServico}</td>
                        <td>${dente}</td>
                        <td class="text-center">
                            <i class="fas fa-trash-alt btn-remover" onclick="removerProcedimento('${novoId}')"></i>
                        </td>
                    `;
                    tbodyNovos.appendChild(tr);
                }
            });
        }
    }

    if (temProcedimento) {
        containerNovos.style.display = 'block';

        // Limpa o planejamento atual
        planejamento = {};
        document.querySelectorAll('.servico-card').forEach(card => {
            card.style.display = 'none';
        });
        document.querySelectorAll('.tooth-box').forEach(box => {
            box.classList.remove('selected');
        });
        document.getElementById('select-procedimento').value = '';
        calcularTotalGeral();

        if (novosAdicionados > 0) {
            alert(novosAdicionados + ' procedimento(s) adicionado(s) com sucesso!');
        }
    } else {
        alert('Selecione pelo menos um procedimento para adicionar.');
    }
}

// ===============================
// REMOVER PROCEDIMENTO
// ===============================
function removerProcedimento(idTemp) {
    // Remove do array
    novosProcedimentos = novosProcedimentos.filter(p => p.id_temp != idTemp);

    // Remove da tabela
    document.getElementById(`novo-proc-${idTemp}`).remove();

    // Esconde o container se não houver mais procedimentos
    if (novosProcedimentos.length === 0) {
        document.getElementById("novos-procedimentos-container").style.display = 'none';
    }
}
// ===============================
// PREPARAR ENVIO DO FORMULÁRIO
// ===============================
function prepararEnvio() {
    // Coleta os procedimentos existentes marcados
    const realizadosExistentes = [];
    document.querySelectorAll('input[name="realizados[]"]:checked').forEach(cb => {
        realizadosExistentes.push(cb.value);
    });

    // Prepara os novos procedimentos para envio
    const novosParaEnvio = novosProcedimentos.map(item => ({
        servico_id: parseInt(item.servico_id),
        dente: item.dente ? item.dente.toString() : null
    }));

    // Cria o objeto com todos os dados
    const dadosEnvio = {
        novos_procedimentos: novosParaEnvio,
        realizados_existentes: realizadosExistentes
    };

    document.getElementById('novos_procedimentos_json').value = JSON.stringify(dadosEnvio);

    // Log para debug (remover em produção)
    console.log('Enviando:', dadosEnvio);

    // Se não há procedimentos marcados nem novos, pergunta se quer continuar
    if (realizadosExistentes.length === 0 && novosParaEnvio.length === 0) {
        return confirm('Nenhum procedimento foi selecionado. Deseja continuar mesmo assim?');
    }

    return true;
}
</script>

@endsection