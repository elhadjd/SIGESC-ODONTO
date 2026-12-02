<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="utf-8">
    <title>Fatura Dental</title>
    <style>
    body {
        width: 80mm;
        margin: 0;
        padding: 0;
        background: #f5f5f5;
        font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
        -webkit-print-color-adjust: exact;
    }

    #factura {
        width: 80mm;
        background: #fff;
        margin: 0 auto;
        padding: 15px;
        color: #333;
        position: relative;
        /* Necessário para o fundo original */
        overflow: hidden;
    }

    /* Marca d'água "Original" */
    .watermark {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%) rotate(-45deg);
        font-size: 80px;
        color: rgba(200, 200, 200, 0.15);
        font-weight: bold;
        z-index: 0;
        pointer-events: none;
        text-transform: uppercase;
    }

    .content-wrapper {
        position: relative;
        z-index: 1;
    }

    .header {
        text-align: center;
        margin-bottom: 15px;
    }

    .header .empresa {
        text-transform: uppercase;
        font-size: 16px;
        font-weight: bold;
        display: block;
        margin-bottom: 5px;
    }

    .header .info {
        font-size: 11px;
        line-height: 1.4;
        color: #555;
    }

    .divider {
        border-top: 1px dashed #bbb;
        margin: 10px 0;
    }

    .section-info {
        font-size: 12px;
        margin-bottom: 10px;
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 2px;
    }

    .label {
        font-weight: bold;
        color: #666;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin: 15px 0;
    }

    th {
        font-size: 10px;
        text-transform: uppercase;
        border-bottom: 1px solid #333;
        padding-bottom: 5px;
        text-align: left;
    }

    td {
        padding: 8px 0;
        font-size: 12px;
        border-bottom: 1px solid #eee;
        vertical-align: top;
    }

    .item-desc {
        font-weight: bold;
        display: block;
    }

    .item-sub {
        font-size: 10px;
        color: #777;
    }

    .price-col {
        text-align: right;
        font-weight: bold;
    }

    /* Ajustes de Pagamento */
    .pagamento-container {
        font-size: 12px;
        background: #f9f9f9;
        padding: 10px;
        border-radius: 4px;
        border: 1px solid #eee;
    }

    .metodos-pagamento {
        margin-bottom: 10px;
        border-bottom: 1px solid #ddd;
        padding-bottom: 5px;
    }

    .total-row {
        display: flex;
        justify-content: space-between;
        padding: 3px 0;
    }

    .total-central {
        text-align: center;
        margin-top: 10px;
        padding: 10px;
        background: #fff;
        border: 1px solid #333;
    }

    .total-central span {
        display: block;
        font-size: 10px;
        font-weight: bold;
        text-transform: uppercase;
    }

    .total-central strong {
        font-size: 20px;
        display: block;
    }

    .footer {
        margin-top: 20px;
        text-align: center;
        font-size: 9px;
        color: #666;
        text-transform: uppercase;
    }

    @media print {
        body {
            background: none;
        }

        #factura {
            width: 100%;
            padding: 0;
        }

        .watermark {
            color: rgba(200, 200, 200, 0.1) !important;
        }
    }
    </style>
</head>

<body>
    <div id="factura">
        <div class="watermark">Original</div>

        <div class="content-wrapper">
            <div class="header">
                <span class="empresa">{{$sobre->nome}}</span>
                <div class="info">
                    {{$sobre->endereco}}<br>
                    NIF: {{$sobre->nif}} | Tel: {{$sobre->telefone}}
                </div>
            </div>

            <div class="divider"></div>

            <div class="section-info">
                <div class="info-row">
                    <span class="label">FR - {{ date('Y') }} /</span>
                    <span>{{$dados->id}}</span>
                </div>
                <div class="info-row">
                    <span class="label">Data :</span>
                    <span>{{date("d/m/Y H:i")}}</span>
                </div>
                <div class="info-row">
                    <span class="label">Paciente :</span>
                    <span>{{$dados->nome}}</span>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Procedimento</th>
                        <th style="text-align: right;">Preço</th>
                    </tr>
                </thead>
                <tbody>
                    @php $totalCalculado = 0; @endphp
                    @foreach($servicos as $value)
                    @php
                    $subtotal = $value->preco * $value->quantidade;
                    $totalCalculado += $subtotal;
                    @endphp
                    <tr>
                        <td>
                            <span class="item-desc">{{$value->nome}}</span>
                            <span class="item-sub">{{$value->quantidade}} un x
                                {{number_format($value->preco, 2, ',', '.')}}</span>
                        </td>
                        <td class="price-col">
                            {{number_format($subtotal, 2, ',', '.')}}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="pagamento-container">
                <div class="metodos-pagamento">
                    <div class="total-row">
                        <span>Dinheiro :</span>
                        <span>{{number_format($dados->dinheiro?? 0, 2, ',', '.')}} Kz</span>
                    </div>
                    <div class="total-row">
                        <span>Tpa:</span>
                        <span>{{number_format($dados->tpa ?? 0, 2, ',', '.')}} Kz</span>
                    </div>
                </div>

                @if($dados->formas_pagamentos == 'Prestacao')
                <div class="total-row">
                    <span>Pago hoje:</span>
                    <strong>{{number_format($dados->primeira_prestacao, 2, ',', '.')}} Kz</strong>
                </div>
                <div class="total-row" style="color: #d9534f;">
                    <span>Em falta:</span>
                    <strong>{{number_format($dados->ultima_prestacao, 2, ',', '.')}} Kz</strong>
                </div>
                @endif

                <div class="total-central">
                    <span>Total Pago</span>
                    <strong>
                        @if(isset($dados->primeira_prestacao) && $dados->formas_pagamentos === 'Prestacao')
                        {{-- Mostra apenas o valor que entrou nesta prestação --}}
                        {{ number_format($dados->primeira_prestacao, 2, ',', '.') }} Kz
                        @else
                        {{-- Se for completo, mostra o total calculado normal --}}
                        {{ number_format($totalCalculado, 2, ',', '.') }} Kz
                        @endif
                    </strong>
                </div>

                <div class="footer">
                    <div class="divider"></div>
                    <p>Processado Por Programa Validado nº 359 /AGT/2022</p>
                    <p style="margin-top: 5px;">Obrigado, Volte Sempre!</p>
                    <p style="margin-top: 5px; font-weight: bold;">Original</p>
                </div>
            </div>
        </div>
</body>

</html>