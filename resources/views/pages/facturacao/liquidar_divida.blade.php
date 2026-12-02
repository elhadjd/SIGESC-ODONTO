@extends('Layout.homeLayout')
@section('content_principal')

<div class="content-header">
    <h1>💰 Liquidar Dívida</h1>
</div>

<section class="content">
    <div class="card shadow-lg">
        <form action="{{ route('facturacao.update', $dados->id) }}" method="POST" onsubmit="return validarSomaFinal()">
            @csrf
            @method('PUT')

            <div class="card-body">
                <div class="form-group">
                    <label class="text-muted small text-uppercase">Paciente</label>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                        </div>
                        <input type="text" class="form-control bg-white" value="{{ $dados->nome }}" disabled>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="small-box bg-light border">
                            <div class="inner">
                                <p class="text-muted mb-0">Total em Dívida</p>
                                <h3 class="text-danger">Kz {{ number_format($total, 2, ',', '.') }}</h3>
                            </div>
                            <div class="icon">
                                <i class="fas fa-money-bill-wave text-secondary"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="small-box bg-gradient-success">
                            <div class="inner">
                                <p class="mb-0 text-white">Valor a Liquidar Agora</p>
                                <h3 class="text-white">Kz {{ number_format($total, 2, ',', '.') }}</h3>
                            </div>
                            <div class="icon">
                                <i class="fas fa-check-circle"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <input type="hidden" name="formas_pagamentos" value="Prestacao">
                <input type="hidden" name="total" value="{{ $total }}"> {{-- Valor que falta pagar --}}
                <input type="hidden" id="valor_alvo" value="{{ $total }}">

                <hr>

                <div class="form-group">
                    <label class="text-uppercase text-muted small font-weight-bold">Método de Recebimento</label>
                    <div class="d-flex justify-content-start align-items-center">
                        <div class="custom-control custom-radio custom-control-inline mr-4">
                            <input type="radio" id="radioDinheiro" name="tipo_pagamento" class="custom-control-input"
                                value="Dinheiro" checked onclick="atualizarInterface()">
                            <label class="custom-control-label" for="radioDinheiro"><i
                                    class="fas fa-coins text-warning"></i> Dinheiro</label>
                        </div>
                        <div class="custom-control custom-radio custom-control-inline mr-4">
                            <input type="radio" id="radioTPA" name="tipo_pagamento" class="custom-control-input"
                                value="TPA" onclick="atualizarInterface()">
                            <label class="custom-control-label" for="radioTPA"><i
                                    class="fas fa-credit-card text-primary"></i> TPA</label>
                        </div>
                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" id="radioAmbos" name="tipo_pagamento" class="custom-control-input"
                                value="Ambos" onclick="atualizarInterface()">
                            <label class="custom-control-label" for="radioAmbos"><i
                                    class="fas fa-layer-group text-info"></i> Ambos (Misto)</label>
                        </div>
                    </div>
                </div>

                <div class="row mt-4">
                    <div id="campo_dinheiro_container" class="col-md-12">
                        <div class="form-group">
                            <label for="dinheiro">Valor em Dinheiro (Kz)</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-success text-white"><i
                                            class="fas fa-wallet"></i></span>
                                </div>
                                <input type="number" name="dinheiro" id="dinheiro_input"
                                    class="form-control form-control-lg text-bold" step="0.01" value="{{ $total }}">
                            </div>
                        </div>
                    </div>

                    <div id="campo_tpa_container" class="col-md-6" style="display:none;">
                        <div class="form-group">
                            <label for="tpa">Valor em TPA (Kz)</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-primary text-white"><i
                                            class="fas fa-credit-card"></i></span>
                                </div>
                                <input type="number" name="tpa" id="tpa_input"
                                    class="form-control form-control-lg text-bold" step="0.01">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-footer bg-white border-top text-right">
                <a href="{{ route('pacientesdividas.index') }}"
                    class="btn btn-outline-secondary btn-lg px-4 mr-2">Cancelar</a>
                <button type="submit" class="btn btn-success btn-lg px-5 shadow-sm">
                    <i class="fas fa-check-double mr-2"></i> Confirmar Liquidação
                </button>
            </div>
        </form>
    </div>
</section>

<script>
function atualizarInterface() {
    const tipo = document.querySelector('input[name="tipo_pagamento"]:checked').value;
    const total = parseFloat(document.getElementById('valor_alvo').value);

    const divDinheiro = document.getElementById('campo_dinheiro_container');
    const divTPA = document.getElementById('campo_tpa_container');
    const inputDinheiro = document.getElementById('dinheiro_input');
    const inputTPA = document.getElementById('tpa_input');

    if (tipo === "Dinheiro") {
        divDinheiro.style.display = "block";
        divDinheiro.className = "col-md-12";
        divTPA.style.display = "none";
        inputDinheiro.value = total.toFixed(2);
        inputTPA.value = "";
    } else if (tipo === "TPA") {
        divDinheiro.style.display = "none";
        divTPA.style.display = "block";
        divTPA.className = "col-md-12";
        inputTPA.value = total.toFixed(2);
        inputDinheiro.value = "";
    } else if (tipo === "Ambos") {
        divDinheiro.style.display = "block";
        divDinheiro.className = "col-md-6";
        divTPA.style.display = "block";
        divTPA.className = "col-md-6";
        // Sugere metade em cada, mas permite editar
        inputDinheiro.value = (total / 2).toFixed(2);
        inputTPA.value = (total / 2).toFixed(2);
    }
}

function validarSomaFinal() {
    const alvo = parseFloat(document.getElementById('valor_alvo').value);
    const d = parseFloat(document.getElementById('dinheiro_input').value || 0);
    const t = parseFloat(document.getElementById('tpa_input').value || 0);

    // Usamos Math.abs para evitar problemas de precisão decimal do JS
    if (Math.abs((d + t) - alvo) > 0.01) {
        Swal.fire({ // Se tiver SweetAlert2 instalado, senão use alert()
            icon: 'error',
            title: 'Valor Incorrecto',
            text: 'A soma do Dinheiro e TPA deve ser exactamente ' + alvo.toLocaleString('pt-BR') + ' Kz'
        });
        return false;
    }
    return true;
}

// Inicializa a tela
window.onload = atualizarInterface;
</script>
@endsection