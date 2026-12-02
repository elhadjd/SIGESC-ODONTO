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
                            Planejamento Clínico de Atendimento
                        </h3>
                    </div>
                    <!-- /.card-header -->
                    <!-- form start -->
                    <form id="quickForm" action="{{route('consulta.store')}}" method="post">
                        @csrf
                        <div class="card-body p-0"> @if($errors->any())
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
                                        <i class="fas fa-tooth mr-1"></i> Plano de Tratamento
                                    </a>
                                    <a class="nav-item nav-link py-3" id="nav-Atendimento-tab" data-toggle="tab"
                                        href="#nav-Atendimento">
                                        <i class="fas fa-calendar-check mr-1"></i> Atendimento Hoje
                                    </a>
                                </div>
                            </nav>
                            <div class="tab-content p-4" id="nav-tabContent">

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
                                <div class="tab-pane fade p-5" id="nav-perguntas" role="tabpanel"
                                    aria-labelledby="nav-perguntas-tab">

                                    <div class="form-row">

                                        <div class="form-group col-md-6">
                                            <label for="inputAddress1">Já Fez Consulta Dentária Alguma Vez?</label><br>
                                            <div class="custom-control custom-radio custom-control-inline">
                                                <input type="radio" id="customRadioInline13" name="consulta_status"
                                                    class="custom-control-input" value="1">
                                                <label class="custom-control-label"
                                                    for="customRadioInline13">Sim</label>
                                            </div>
                                            <div class="custom-control custom-radio custom-control-inline">
                                                <input type="radio" id="customRadioInline14" name="consulta_status"
                                                    class="custom-control-input" value="0" checked>
                                                <label class="custom-control-label"
                                                    for="customRadioInline14">Não</label>
                                            </div>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label for="inputAddress1">Fumante?</label><br>
                                            <div class="custom-control custom-radio custom-control-inline">
                                                <input type="radio" id="customRadioInline3" name="fumante_status"
                                                    class="custom-control-input" value="1">
                                                <label class="custom-control-label" for="customRadioInline3">Sim</label>
                                            </div>
                                            <div class="custom-control custom-radio custom-control-inline">
                                                <input type="radio" id="customRadioInline4" name="fumante_status"
                                                    class="custom-control-input" value="0" checked>
                                                <label class="custom-control-label" for="customRadioInline4">Não</label>
                                            </div>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label for="inputAddress2">Consumo de Bebidas Álcoolicas?</label><br>
                                            <div class="custom-control custom-radio custom-control-inline">
                                                <input type="radio" id="customRadioInline5" name="alcoolico_status"
                                                    class="custom-control-input" value="1">
                                                <label class="custom-control-label" for="customRadioInline5">Sim</label>
                                            </div>
                                            <div class="custom-control custom-radio custom-control-inline">
                                                <input type="radio" id="customRadioInline6" name="alcoolico_status"
                                                    class="custom-control-input" value="0" checked>
                                                <label class="custom-control-label" for="customRadioInline6">Não</label>
                                            </div>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label for="inputAddress2">Diabético?</label><br>
                                            <div class="custom-control custom-radio custom-control-inline">
                                                <input type="radio" id="customRadioInline15" name="diabetico_status"
                                                    class="custom-control-input" value="1">
                                                <label class="custom-control-label"
                                                    for="customRadioInline15">Sim</label>
                                            </div>
                                            <div class="custom-control custom-radio custom-control-inline">
                                                <input type="radio" id="customRadioInline16" name="diabetico_status"
                                                    class="custom-control-input" value="0" checked>
                                                <label class="custom-control-label"
                                                    for="customRadioInline16">Não</label>
                                            </div>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label for="inputAddress2">Hipertenso?</label><br>
                                            <div class="custom-control custom-radio custom-control-inline">
                                                <input type="radio" id="customRadioInline9" name="hipertenso_status"
                                                    class="custom-control-input" value="1">
                                                <label class="custom-control-label" for="customRadioInline9">Sim</label>
                                            </div>
                                            <div class="custom-control custom-radio custom-control-inline">
                                                <input type="radio" id="customRadioInline10" name="hipertenso_status"
                                                    class="custom-control-input" value="0" checked>
                                                <label class="custom-control-label"
                                                    for="customRadioInline10">Não</label>
                                            </div>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label for="inputAddress2">Está Gravida?</label><br>
                                            <div class="custom-control custom-radio custom-control-inline">
                                                <input type="radio" id="customRadioInline7" name="gravida_status"
                                                    class="custom-control-input" value="1">
                                                <label class="custom-control-label" for="customRadioInline7">Sim</label>
                                            </div>
                                            <div class="custom-control custom-radio custom-control-inline">
                                                <input type="radio" id="customRadioInline8" name="gravida_status"
                                                    class="custom-control-input" value="0" checked>
                                                <label class="custom-control-label" for="customRadioInline8">Não</label>
                                            </div>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label for="inputAddress2">Alergico?</label><br>
                                            <div class="custom-control custom-radio custom-control-inline">
                                                <input type="radio" id="customRadioInline11"
                                                    onchange="descricaoAlergia()" select="false" name="alergico_status"
                                                    class="custom-control-input" value="1">
                                                <label class="custom-control-label"
                                                    for="customRadioInline11">Sim</label>
                                            </div>
                                            <div class="custom-control custom-radio custom-control-inline">
                                                <input type="radio" id="customRadioInline12"
                                                    onchange="descricaoAlergia()" name="alergico_status"
                                                    class="custom-control-input" value="0" checked>
                                                <label class="custom-control-label"
                                                    for="customRadioInline12">Não</label>
                                            </div>
                                            <div class="col-md-6 mt-2" id="desc_alergia" style="display: none;">
                                                <textarea class="form-control" cols="30" id="desc_alergia_input"
                                                    rows="3" placeholder="Descrição acerca da alergia..."
                                                    name="desc_alergia"
                                                    value="{{old('desc_alergia')}}">{{old('desc_alergia')}}</textarea>
                                            </div>
                                        </div>


                                        <div class="form-group col-md-6">
                                            <label for="inputAddress2">Sofre ou é portador de uma doença como HIV,
                                                HEPATITE, TUBERCULOSE, etc?</label><br>
                                            <div class="custom-control custom-radio custom-control-inline">
                                                <input type="radio" id="customRadioInline18"
                                                    onchange="descricaoDoenca()" select="false" name="doenca_status"
                                                    class="custom-control-input" value="1">
                                                <label class="custom-control-label"
                                                    for="customRadioInline18">Sim</label>
                                            </div>
                                            <div class="custom-control custom-radio custom-control-inline">
                                                <input type="radio" id="customRadioInline17"
                                                    onchange="descricaoDoenca()" name="doenca_status"
                                                    class="custom-control-input" value="0" checked>
                                                <label class="custom-control-label"
                                                    for="customRadioInline17">Não</label>
                                            </div>
                                            <div class="col-md-6 mt-2" id="desc_doenca" style="display: none;">
                                                <textarea class="form-control" cols="30" id="desc_doenca_input" rows="3"
                                                    placeholder="Descrição acerca da doença..." name="desc_doenca"
                                                    value="{{old('desc_doenca')}}">{{old('desc_doenca')}}</textarea>
                                            </div>
                                        </div>

                                    </div>

                                </div>
                                <div class="tab-pane fade p-5" id="nav-perguntas2" role="tabpanel"
                                    aria-labelledby="nav-perguntas2-tab">


                                    <div class="form-row">
                                        <div class="form-group col-md-6">
                                            <label for="inputEmail4">QUEIXA PRINCIPAL</label>
                                            <textarea class="form-control" id="" cols="30" rows="4"
                                                placeholder="Escreva aqui a queixa do paciente" name="queija_principal"
                                                value="{{old('queija_principal')}}">{{old('queija_principal')}}</textarea>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="inputEmail4">EXAME FÍSICO</label>
                                            <textarea class="form-control" id="" cols="30" rows="4"
                                                placeholder="Escreva aqui os deatlhes do exame físico..."
                                                name="exame_fisico"
                                                value="{{old('exame_fisico')}}">{{old('exame_fisico')}}</textarea>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="inputEmail4">Observação</label>
                                            <textarea class="form-control" id="" cols="30" rows="4"
                                                placeholder="Escreva aqui os deatlhes do planejamento..."
                                                name="planejamento"
                                                value="{{old('planejamento')}}">{{old('planejamento')}}</textarea>
                                        </div>
                                    </div>


                                </div>
                                <div class="tab-pane fade p-5" id="nav-Atendimento" role="tabpanel"
                                    aria-labelledby="nav-Atendimento-tab">


                                    <div class="form-row">
                                        <table class="table table-bordered mt-3">
                                            <thead>
                                                <tr>
                                                    <th>Procedimento</th>
                                                    <th>Dente</th>
                                                    <th>Realizar hoje?</th>
                                                </tr>
                                            </thead>
                                            <tbody id="tabela-atendimento-body">
                                                <!-- Linhas serão inseridas aqui via JS -->
                                            </tbody>
                                            </tbody>
                                        </table>

                                    </div>


                                </div>
                                <div class="tab-pane fade p-4" id="nav-planejamento" role="tabpanel">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <h4 class="mb-4"><i class="fas fa-tooth text-primary"></i> Planejamento de
                                                Tratamento</h4>

                                            <div class="form-group mb-4">
                                                <label for="select-procedimento"><strong>Selecione o
                                                        Procedimento:</strong></label>
                                                <select id="select-procedimento" class="form-control form-control-lg"
                                                    onchange="alternarVisibilidadeServico(this.value)" name="nome">
                                                    <option value="">-- Escolha um serviço para marcar os
                                                        dentes
                                                        --
                                                    </option>
                                                    @foreach($servico as $s)
                                                    <option value="{{ $s->id }}" name="preco">{{ $s->nome }}
                                                        ({{ number_format($s->preco, 2, ',', '.') }} kz)</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <input type="hidden" name="planejamento_final" id="planejamento_final">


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
                                                        <!-- <input type="hidden" name="dente" id="input-dentes-final"> -->
                                                        <input type="hidden" name="dente" id="denteSelecionado">

                                                        <div class="d-flex flex-wrap justify-content-center odontograma-grade"
                                                            data-servico-id="{{ $s->id }}" data-preco="{{ $s->preco }}">

                                                            <div class="row w-100 justify-content-center mb-2">
                                                                @foreach([18,17,16,15,14,13,12,11,21,22,23,24,25,26,27,28]
                                                                as $num)
                                                                <div class="tooth-box"
                                                                    onclick="selecionarDente(this, {{ $s->id }}, {{ $num }})">
                                                                    {{ $num }}</div>
                                                                @endforeach
                                                            </div>
                                                            <div class="row w-100 justify-content-center mb-3">
                                                                @foreach([48,47,46,45,44,43,42,41,31,32,33,34,35,36,37,38]
                                                                as $num)
                                                                <div class="tooth-box"
                                                                    onclick="selecionarDente(this, {{ $s->id }}, {{ $num }})">
                                                                    {{ $num }}</div>
                                                                @endforeach
                                                            </div>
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

                                    <div class="sticky-bottom bg-dark text-white p-3 rounded shadow-lg mt-4">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <small class="d-block">TOTAL DO ORÇAMENTO:</small>
                                                <h2 id="valor-total-geral" name="valor" class="mb-0">0,00 kz</h2>
                                            </div>
                                            <button type="button" class="btn btn-lg btn-success"
                                                onclick="gerarOrcamento()">
                                                Gerar Contrato/Orçamento
                                            </button>
                                        </div>
                                    </div>
                                </div><!-- /.card-body -->
                                <div class="card-footer">
                                    <button type="submit" class="btn btn-success" onclick="salvarPlanejamento()">
                                        Finalizar
                                    </button>

                                    <button type="reset" id="cancelar" class="btn btn-secondary">Cancelar</button>
                                </div>
                                <input type="hidden" name="acao_finalizar" id="acao_finalizar" value="0">
                                <input type="hidden" name="total_servicos" id="total_servicos" value="0">
                    </form>
                </div>
                <!-- /.card -->

            </div>
            <!-- /.col -->
        </div>
    </div>
    <!-- /.row -->

    </div><!-- /.container-fluid -->
</section>
<!-- /.content -->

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

/* Cor levemente diferente para dentes de leite */
.odontograma-grade {
    user-select: none;
}
</style>
<script>
var servico;

function selecionar(id) {

    var selecionou = document.getElementById("servico-" + id);
    if (selecionou.getAttribute("select") === "false") {
        adicionarQtd(id);
        selecionou.setAttribute("select", "true");
    } else {
        selecionou.setAttribute("select", "false");
        servico.setAttribute("value", servico.getAttribute("value").split("-")[0]);
        document.getElementById("qtd-" + id).innerHTML = 0;
    }

}

function adicionarQtd(id) {
    var d = prompt('Quantidade');
    document.getElementById("qtd-" + id).innerHTML = d;
    servico = document.getElementById("servico-" + id);

    servico.setAttribute("value", servico.getAttribute("value") + "-" + d);
}

function descricaoDoenca() {
    var c = document.getElementById('customRadioInline18');
    var select = c.getAttribute("select");
    document.getElementById('desc_doenca_input').value = "";

    if (select == "true") {
        c.setAttribute("select", "false");
        document.getElementById('desc_doenca').style.display = "none";

    } else if (select == "false") {
        c.setAttribute("select", "true");

        document.getElementById('desc_doenca').style.display = "block";

    }
}

function descricaoAlergia() {
    var c = document.getElementById('customRadioInline11');
    var select = c.getAttribute("select");
    document.getElementById('desc_alergia_input').value = "";

    if (select == "true") {
        c.setAttribute("select", "false");
        document.getElementById('desc_alergia').style.display = "none";

    } else if (select == "false") {
        c.setAttribute("select", "true");

        document.getElementById('desc_alergia').style.display = "block";

    }
}

let planejamento = {}; // { servicoId: [dentes] }

// ===============================
// MOSTRAR CARD DO SERVIÇO
// ===============================
function alternarVisibilidadeServico(id) {

    document.querySelectorAll('.servico-card')
        .forEach(card => card.style.display = 'none');

    if (id) {

        document.getElementById('card-servico-' + id).style.display = 'block';

        // cria mesmo sem dente
        if (!planejamento[id]) {
            planejamento[id] = [];
        }

        calcularTotalGeral();
    }
}

// ===============================
// SELECIONAR DENTE
// ===============================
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

// ===============================
// ATUALIZAR RESUMO
// ===============================
function atualizarResumo(servicoId) {

    const card = document.querySelector(`#card-servico-${servicoId} .odontograma-grade`);
    const preco = parseFloat(card?.dataset.preco) || 0;

    const dentes = planejamento[servicoId];
    const subtotal = dentes.length > 0 ?
        dentes.length * preco :
        preco;

    document.getElementById(`selecionados-${servicoId}`).innerText =
        dentes.length > 0 ? dentes.join(', ') : "Nenhum";

    const subtotalEl = document.getElementById(`subtotal-${servicoId}`);

    subtotalEl.innerText = subtotal.toLocaleString('pt-BR', {
        minimumFractionDigits: 2
    });

    subtotalEl.dataset.valor = subtotal;

    calcularTotalGeral();
}

// ===============================
// TOTAL GERAL
// ===============================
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

function salvarPlanejamento() {

    document.getElementById("acao_finalizar").value = "1";

    const dados = [];

    for (const servicoId in planejamento) {

        dados.push({
            id_servico: servicoId,
            dente: planejamento[servicoId] || [],
        });

    }

    document.getElementById("planejamento_final").value = JSON.stringify(dados);

    console.log("Planejamento enviado:", dados);

    document.querySelector("form").submit();
}

document.querySelector("form").addEventListener("submit", function() {
    const dados = [];

    for (const servicoId in planejamento) {

        dados.push({
            id_servico: servicoId,
            dente: planejamento[servicoId] || [],
        });

    }

    document.getElementById("planejamento_final").value = JSON.stringify(dados);
});

// ===============================
// ENVIAR FORMULÁRIO
// ===============================
function enviarFormulario(finalizar = 0) {

    document.getElementById("acao_finalizar").value = finalizar;

    const dados = [];

    for (const servicoId in planejamento) {

        const card = document.querySelector(`#card-servico-${servicoId} .odontograma-grade`);
        const preco = parseFloat(card?.dataset.preco) || 0;

        dados.push({
            id_servico: servicoId,
            dente: planejamento[servicoId],
            preco: preco
        });
    }

    document.getElementById("planejamento_final").value = JSON.stringify(dados);

    console.log("Planejamento enviado:", dados);

    document.querySelector("form").submit();
}
// BOTÕES
function salvarPlanejamento() {
    enviarFormulario(1);
}

// GARANTE ENVIO MESMO NO SUBMIT NORMAL

function gerarOrcamento() {

    const dados = [];
    const select = document.getElementById('select-procedimento');

    for (const servicoId in planejamento) {

        // 1️⃣ pega o nome do serviço
        const opcao = select.querySelector(`option[value="${servicoId}"]`);
        let nomeServico = opcao ?
            opcao.text.split('(')[0].trim() :
            `Serviço #${servicoId}`;

        dados.push({
            id_servico: servicoId,
            nome: nomeServico,
            dentes: planejamento[servicoId] || []
        });
    }

    const tbody = document.getElementById("tabela-atendimento-body");
    tbody.innerHTML = "";

    let totalAtendimento = 0;

    let totalEl = document.getElementById('total-atendimento');
    const tabela = tbody.closest('table');

    if (!totalEl) {
        totalEl = document.createElement('div');
        totalEl.id = 'total-atendimento';
        totalEl.className = 'mt-2 font-weight-bold';
        tabela.parentNode.appendChild(totalEl);
    }

    function atualizarTotalDisplay() {
        totalEl.innerText =
            'Total selecionado: ' +
            totalAtendimento.toLocaleString('pt-BR', {
                minimumFractionDigits: 2
            }) + ' kz';

        document.getElementById('total_servicos').value =
            totalAtendimento.toFixed(2);
    }

    atualizarTotalDisplay();

    // 🔥 montar linhas
    dados.forEach(item => {

        const odontograma = document.querySelector(
            `#card-servico-${item.id_servico} .odontograma-grade`
        );

        const precoUnitario =
            odontograma ? parseFloat(odontograma.dataset.preco) || 0 : 0;

        // ✅ SEM DENTE
        if (item.dentes.length === 0) {

            const tr = document.createElement("tr");

            tr.innerHTML = `
                <td>${item.nome}</td>
                <td>—</td>
                <td>
                    <input type="checkbox"
                           class="chk-atendimento"
                           name="realizados[]"
                           value="servico-${item.id_servico}"
                           data-valor="${precoUnitario}">
                </td>
            `;

            tbody.appendChild(tr);

            tr.querySelector('.chk-atendimento')
                .addEventListener('change', function() {

                    const v = parseFloat(this.dataset.valor) || 0;

                    if (this.checked) totalAtendimento += v;
                    else totalAtendimento -= v;

                    if (Math.abs(totalAtendimento) < 1e-9)
                        totalAtendimento = 0;

                    atualizarTotalDisplay();
                });

        } else {

            // ✅ COM DENTE
            item.dentes.forEach(dente => {

                const tr = document.createElement("tr");

                tr.innerHTML = `
                    <td>${item.nome}</td>
                    <td>${dente}</td>
                    <td>
                        <input type="checkbox"
                               class="chk-atendimento"
                               name="realizados[]"
                               value="${dente}-${item.id_servico}"
                               data-valor="${precoUnitario}">
                    </td>
                `;

                tbody.appendChild(tr);

                tr.querySelector('.chk-atendimento')
                    .addEventListener('change', function() {

                        const v = parseFloat(this.dataset.valor) || 0;

                        if (this.checked) totalAtendimento += v;
                        else totalAtendimento -= v;

                        if (Math.abs(totalAtendimento) < 1e-9)
                            totalAtendimento = 0;

                        atualizarTotalDisplay();
                    });
            });
        }
    });
}
</script>


@endsection