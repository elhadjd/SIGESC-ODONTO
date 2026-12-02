<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="utf-8">
    <title>Fatura Proforma</title>
    <style>
    @page {
        size: A4;
        margin: 12mm;
    }

    body {
        font-family: DejaVu Sans, Arial, sans-serif;
        font-size: 10pt;
        color: #111;
    }

    .invoice {
        width: 100%;
    }

    /* HEADER */
    .header {
        width: 100%;
        margin-bottom: 15px;
        overflow: hidden;
    }

    .header-left {
        float: left;
        width: 60%;
    }

    .header-right {
        float: right;
        width: 40%;
        text-align: right;
    }

    .company-name {
        font-size: 18pt;
        font-weight: bold;
        color: #000;
    }

    .meta {
        font-size: 9pt;
        color: #555;
    }

    /* TITLE */
    .title {
        text-align: right;
        margin: 10px 0;
    }

    .title h1 {
        font-size: 14pt;
        margin-bottom: 2px;
    }

    .original {
        font-size: 8pt;
        color: #777;
    }

    /* INFO GRID */
    .info-grid {
        width: 100%;
        border-top: 1px solid #ccc;
        border-bottom: 1px solid #ccc;
        padding: 8px 0;
        margin-bottom: 10px;
        font-size: 9pt;
    }

    .info-row {
        overflow: hidden;
        margin-bottom: 3px;
    }

    .info-label {
        float: left;
        width: 50%;
        color: #555;
    }

    .info-value {
        float: right;
        width: 50%;
        text-align: right;
        font-weight: bold;
    }

    /* TABLE */
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }

    th {
        background: #f2f2f2;
        border-bottom: 2px solid #333;
        padding: 6px;
        font-size: 8pt;
        text-transform: uppercase;
    }

    td {
        padding: 8px 6px;
        border-bottom: 1px solid #eee;
    }

    .text-right {
        text-align: right;
    }

    /* PAYMENT BOX */
    .payment-box {
        margin-top: 15px;
        border: 1px solid #ddd;
        background: #f9f9f9;
        padding: 10px;
        font-size: 9pt;
    }

    .pay-row {
        overflow: hidden;
        padding: 3px 0;
    }

    .pay-row span:first-child {
        float: left;
    }

    .pay-row span:last-child {
        float: right;
        font-weight: bold;
    }

    .total-final {
        margin-top: 8px;
        border-top: 2px solid #000;
        padding-top: 6px;
        font-size: 12pt;
        font-weight: bold;
        text-align: right;
    }

    /* FOOTER */
    .footer {
        margin-top: 25px;
        text-align: center;
        font-size: 8pt;
        color: #777;
    }

    .clearfix::after {
        content: "";
        display: block;
        clear: both;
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