@extends('Layout.homeLayout')
@section('content_principal')

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">💳 Pagamento</h1>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">

        <div class="card">
            <div class="card-header bg-primary text-white">
                <h3 class="card-title">Formulário de Pagamento</h3>
            </div>

            <form id="pagamentoForm" action="{{ route('facturacao.update', $dados->id) }}" method="post"
                onsubmit="return submeter(event)">
                @csrf
                @method('put')

                <div class="card-body">
                    <input type="hidden" name="id" value="{{ $dados->id }}">

                    <div class="form-group">
                        <label>Nome do Paciente</label>
                        <input type="text" class="form-control" value="{{ $dados->nome }}" disabled>
                    </div>

                    <div class="form-group">
                        <label>Total a pagar (Kz)</label>
                        <input type="text" id="InputTotal" class="form-control"
                            value="{{ number_format($total, 2, ',', '.') }}" valor="{{ $total ?? 0 }}" disabled>
                        <input type="hidden" name="total" value="{{ $total }}">
                    </div>

                    {{-- Escolha do tipo de pagamento (Completo ou Prestação) --}}
                    <div class="form-group">
                        <label>Como deseja pagar?</label><br>
                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" id="pagCompleto" name="formas_pagamentos" class="custom-control-input"
                                value="Completo" onchange="mostrarOpcaoPagamento()" checked>
                            <label class="custom-control-label" for="pagCompleto">Completo</label>
                        </div>
                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" id="pagPrestacao" name="formas_pagamentos" class="custom-control-input"
                                value="Prestacao" onchange="mostrarOpcaoPagamento()">
                            <label class="custom-control-label" for="pagPrestacao">Por Prestação</label>
                        </div>
                    </div>

                    {{-- Campos de prestação --}}
                    <div id="areaPrestacao" style="display: none;">
                        <div class="form-group">
                            <label>Valor a Adiantar (Inserir Valor)</label>
                            <input type="number" name="primeira_prestacao" id="primeira_prestacao" class="form-control"
                                step="0.01">
                        </div>

                        <!-- <div class="form-group">
                            <label>Última Prestação (Restante)</label>
                            <input type="text" id="ultima_prestacao" name="ultima_prestacao"
                                class="form-control text-danger" readonly>
                        </div> -->
                    </div>

                    <script>
                    // Cálculo automático do restante
                    document.getElementById('primeira_prestacao').addEventListener('input', function() {
                        // Pega o valor total (ajuste o ID 'total' se for diferente no seu formulário)
                        const totalGeral = parseFloat(document.getElementById('total').value) || 0;
                        const valorInserido = parseFloat(this.value) || 0;

                        const restante = totalGeral - valorInserido;

                        document.getElementById('ultima_prestacao').value = restante.toFixed(2);
                    });
                    </script>
                    {{-- Tipos de pagamento (Dinheiro, TPA, Ambos) --}}
                    <div class="form-group" id="tipoPagamentoArea">
                        <label>Tipo de Pagamento</label><br>

                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" id="tipoDinheiro" name="tipo_pagamento" class="custom-control-input"
                                value="Dinheiro" onchange="mostrarCamposPagamento()" checked>
                            <label class="custom-control-label" for="tipoDinheiro">Dinheiro</label>
                        </div>

                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" id="tipoTPA" name="tipo_pagamento" class="custom-control-input"
                                value="TPA" onchange="mostrarCamposPagamento()">
                            <label class="custom-control-label" for="tipoTPA">TPA</label>
                        </div>

                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" id="tipoAmbos" name="tipo_pagamento" class="custom-control-input"
                                value="Ambos" onchange="mostrarCamposPagamento()">
                            <label class="custom-control-label" for="tipoAmbos">Ambos</label>
                        </div>
                    </div>

                    <div id="camp_dinheiro" class="form-group" style="display:none;">
                        <label>Valor em Dinheiro</label>
                        <input type="number" id="camp_dinheiro_input" name="dinheiro" class="form-control">
                    </div>

                    <div id="camp_tpa" class="form-group" style="display:none;">
                        <label>Valor em TPA</label>
                        <input type="number" id="camp_tpa_input" name="tpa" class="form-control">
                    </div>

                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-success">Guardar</button>
                    <button type="reset" class="btn btn-secondary">Cancelar</button>
                </div>
            </form>
        </div>

    </div>
</section>

@endsection

<script>
function mostrarOpcaoPagamento() {
    const modo = document.querySelector('input[name="formas_pagamentos"]:checked').value;
    const total = parseFloat(document.getElementById('InputTotal').getAttribute('valor'));

    if (modo === 'Prestacao') {
        document.getElementById('areaPrestacao').style.display = 'block';
        const metade = (total / 2).toFixed(2);
        document.getElementById('primeira_prestacao').value = metade;
        document.getElementById('ultima_prestacao').value = '-' + metade + ' Kz (restante)';
    } else {
        document.getElementById('areaPrestacao').style.display = 'none';
        document.getElementById('primeira_prestacao').value = '';
        document.getElementById('ultima_prestacao').value = '';
    }
}

function mostrarOpcaoPagamento() {
    const modo = document.querySelector('input[name="formas_pagamentos"]:checked').value;
    const totalConsulta = parseFloat(document.getElementById('InputTotal').getAttribute('valor'));
    const areaPrestacao = document.getElementById('areaPrestacao');
    const inputPrestacao = document.getElementById('primeira_prestacao');

    if (modo === 'Prestacao') {
        areaPrestacao.style.display = 'block';
        // Sugere metade, mas permite editar
        if (inputPrestacao.value === "") {
            inputPrestacao.value = (totalConsulta / 2).toFixed(2);
        }
    } else {
        areaPrestacao.style.display = 'none';
        inputPrestacao.value = totalConsulta; // Se completo, o valor pago é o total
    }
    atualizarValoresFinanceiros();
}

// Função para garantir que o valor pago (seja prestação ou total) vá para os campos de Dinheiro/TPA
function atualizarValoresFinanceiros() {
    const modo = document.querySelector('input[name="formas_pagamentos"]:checked').value;
    const tipo = document.querySelector('input[name="tipo_pagamento"]:checked').value;
    const totalConsulta = parseFloat(document.getElementById('InputTotal').getAttribute('valor'));
    const valorPrestacao = parseFloat(document.getElementById('primeira_prestacao').value) || 0;

    // O valor que DEVE ser pago agora
    const valorASerPagoAgora = (modo === 'Prestacao') ? valorPrestacao : totalConsulta;

    const inputDinheiro = document.getElementById('camp_dinheiro_input');
    const inputTpa = document.getElementById('camp_tpa_input');

    if (tipo === 'Dinheiro') {
        inputDinheiro.value = valorASerPagoAgora;
        inputTpa.value = '';
    } else if (tipo === 'TPA') {
        inputTpa.value = valorASerPagoAgora;
        inputDinheiro.value = '';
    }
}

// Ouvir mudanças no valor da prestação para atualizar os campos de dinheiro/tpa automaticamente
document.getElementById('primeira_prestacao').addEventListener('input', atualizarValoresFinanceiros);

// Ajustar a validação de submissão
function submeter(event) {
    const modo = document.querySelector('input[name="formas_pagamentos"]:checked').value;
    const tipo = document.querySelector('input[name="tipo_pagamento"]:checked').value;
    const totalConsulta = parseFloat(document.getElementById('InputTotal').getAttribute('valor'));
    const valorPrestacao = parseFloat(document.getElementById('primeira_prestacao').value) || 0;

    // Valor que o sistema espera receber nesta transação
    const valorEsperado = (modo === 'Prestacao') ? valorPrestacao : totalConsulta;

    const vDinheiro = parseFloat(document.getElementById('camp_dinheiro_input').value || 0);
    const vTpa = parseFloat(document.getElementById('camp_tpa_input').value || 0);
    const somaPaga = vDinheiro + vTpa;

    if (Math.abs(somaPaga - valorEsperado) > 0.01) {
        alert('⚠️ O valor total nos campos de Dinheiro/TPA (' + somaPaga.toFixed(2) +
            ') não coincide com o valor a pagar agora (' + valorEsperado.toFixed(2) + ').');
        event.preventDefault();
        return false;
    }
    return true;
}
</script>