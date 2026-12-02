<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="utf-8">
    <title>Fatura Proforma</title>
    <style>
    body {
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
        overflow: hidden;
    }

    /* Marca d'água PROFORMA */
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
        margin-bottom: 10px;
    }

    .header .empresa {
        text-transform: uppercase;
        font-size: 16px;
        font-weight: bold;
        display: block;
    }

    .doc-type {
        font-size: 13px;
        font-weight: bold;
        margin-top: 4px;
        border: 1px solid #333;
        display: inline-block;
        padding: 2px 8px;
    }

    .header .info {
        font-size: 11px;
        line-height: 1.4;
        color: #555;
        margin-top: 5px;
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
        margin: 12px 0;
    }

    th {
        font-size: 10px;
        text-transform: uppercase;
        border-bottom: 1px solid #333;
        padding-bottom: 5px;
        text-align: left;
    }

    td {
        padding: 6px 0;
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

    .total-box {
        margin-top: 10px;
        padding: 10px;
        border: 1px solid #333;
        text-align: center;
    }

    .total-box span {
        display: block;
        font-size: 10px;
        text-transform: uppercase;
        font-weight: bold;
    }

    .total-box strong {
        font-size: 20px;
    }

    .note-box {
        margin-top: 10px;
        font-size: 10px;
        background: #fafafa;
        padding: 8px;
        border: 1px dashed #ccc;
    }

    .footer {
        margin-top: 15px;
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
    }
    </style>
</head>

<body>
    <div id="factura">
        <div class="watermark">Proforma</div>

        <div class="content-wrapper">

            <div class="header">
                <span class="empresa">{{$sobre->nome}}</span>
                <div class="doc-type">FATURA PROFORMA</div>
                <div class="info">
                    {{$sobre->endereco}}<br>
                    NIF: {{$sobre->nif}} | Tel: {{$sobre->telefone}}
                </div>
            </div>

            <div class="divider"></div>

            <div class="section-info">
                <div class="info-row">
                    <span class="label">Proforma nº:</span>
                    <span>PF-{{$dados->id}}</span>
                </div>
                <div class="info-row">
                    <span class="label">Data:</span>
                    <span>{{date("d/m/Y H:i")}}</span>
                </div>
                <div class="info-row">
                    <span class="label">Validade:</span>
                    <span>{{date("d/m/Y", strtotime("+7 days"))}}</span>
                </div>
                <div class="info-row">
                    <span class="label">Paciente:</span>
                    <span>{{$dados->nome}}</span>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Procedimento</th>
                        <th style="text-align:right;">Total</th>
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
                        <td class="price-col">{{number_format($subtotal, 2, ',', '.')}} Kz</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="total-box">
                <span>Total Estimado</span>
                <strong>{{number_format($totalCalculado, 2, ',', '.')}} Kz</strong>
            </div>

            <div class="note-box">
                ⚠️ Este documento é uma **Fatura Proforma**.<br>
                Não serve como recibo de pagamento.<br>
                Os valores apresentados são estimativas e podem sofrer alterações após confirmação.
            </div>

            <div class="footer">
                <div class="divider"></div>
                Documento provisório • Uso informativo
            </div>

        </div>
    </div>
</body>

</html>