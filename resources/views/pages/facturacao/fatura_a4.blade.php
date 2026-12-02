<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Fatura</title>
    <style>
    @page {
        size: A4;
        margin: 12mm;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'DejaVu Sans', Arial, sans-serif;
        font-size: 9pt;
        background: #fff;
        color: #111;
        line-height: 1.4;
    }

    .invoice {
        width: 95%;
        margin: 0 auto;
        padding: 1mm;
        background: #fff;
        position: relative;
    }

    /* Header */
    .header {
        width: 100%;
        margin-bottom: 5mm;
        clear: both;
    }

    .header-left {
        float: left;
        width: 55%;
    }

    .header-right {
        float: right;
        width: 40%;
        text-align: right;
    }

    .logo-text {
        font-size: 24pt;
        font-weight: 300;
        color: #00a8cc;
    }

    .company-info {
        font-size: 8pt;
        line-height: 1.5;
    }

    .company-name {
        font-weight: 700;
        color: #000;
    }

    .client-section {
        text-align: right;
        font-size: 8pt;
        line-height: 1.5;
    }

    .client-label {
        font-weight: 600;
        margin-bottom: 2px;
        color: #333;
    }

    .client-name {
        font-size: 9pt;
        font-weight: 700;
        color: #000;
    }

    /* Invoice title */
    .invoice-title {
        text-align: right;
        margin: 2mm 0;
        clear: both;
    }

    .invoice-title h1 {
        font-size: 11pt;
        font-weight: 700;
        margin-bottom: 2px;
        text-transform: uppercase;
    }

    .invoice-title .doc-number {
        font-size: 10pt;
        color: #333;
        margin-bottom: 2px;
    }

    .invoice-title .original {
        font-size: 8pt;
        color: #555;
    }

    /* Proforma Box */
    .proforma-box {
        width: 100%;
        background-color: #d9edf7;
        border: 1px solid #bce8f1;
        color: #31708f;
        padding: 8px 10px;
        margin-bottom: 5mm;
        font-size: 8pt;
        text-align: center;
        border-radius: 4px;
        font-weight: 600;
    }

    /* Metadados do Documento */
    .document-metadata {
        width: 100%;
        overflow: hidden;
        margin-bottom: 5mm;
        font-size: 8pt;
        border-top: 1px solid #e0e0e0;
        padding-top: 3mm;
    }

    .metadata-left {
        float: left;
        width: 50%;
    }

    .metadata-right {
        float: right;
        width: 50%;
        text-align: right;
    }

    .metadata-line {
        margin-bottom: 2px;
    }

    .metadata-line strong {
        color: #333;
    }

    /* Items Table */
    .items-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 5mm;
        min-height: 480px;
        font-size: 8pt;
        border-top: 2px solid #333;
        border-bottom: 1px solid #333;
    }

    .items-table th {
        background: #f3f4f6;
        text-transform: uppercase;
        font-size: 7pt;
        font-weight: 700;
        text-align: left;
        padding: 6px;
        color: #333;
    }

    .items-table td {
        padding: 8px 6px;
        border-bottom: 1px solid #eaeaea;
        vertical-align: top;
    }

    .text-right {
        text-align: right;
    }

    .text-center {
        text-align: center;
    }

    /* Summary */
    .summary-section {
        margin-top: 5mm;
        border-top: 1px solid #e0e0e0;
        padding-top: 5mm;
    }

    .summary-table {
        width: 100%;
        border-collapse: collapse;
    }

    .summary-table td {
        vertical-align: top;
        padding: 0;
    }

    .summary-left {
        width: 55%;
        padding-right: 10px;
    }

    .summary-right {
        width: 45%;
        padding-left: 10px;
    }

    /* Tax Table */
    .tax-summary h3 {
        font-size: 9pt;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .tax-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 7.5pt;
    }

    .tax-table th,
    .tax-table td {
        border: 1px solid #ddd;
        padding: 6px 8px;
    }

    .tax-table th {
        background: #f3f4f6;
        font-weight: 600;
    }

    /* Observações */
    .observacoes-box {
        margin-top: 5mm;
        background: #f9f9f9;
        border-left: 3px solid #00a8cc;
        padding: 8px 12px;
        font-size: 8pt;
    }

    .observacoes-box strong {
        display: block;
        margin-bottom: 3px;
        color: #333;
    }

    /* Totals */
    .totals-box {
        background: #f8f9fa;
        border: 1px solid #e0e0e0;
        padding: 12px;
    }

    .total-line {
        width: 100%;
        overflow: hidden;
        padding: 4px 0;
        font-size: 9pt;
    }

    .total-line .label {
        float: left;
        width: 60%;
    }

    .total-line .value {
        float: right;
        text-align: right;
        width: 40%;
    }

    .total-line.grand-total {
        font-weight: 700;
        font-size: 11pt;
        border-top: 2px solid #333;
        margin-top: 6px;
        padding-top: 6px;
    }

    /* Assinaturas */
    .signatures {
        margin-top: 15mm;
        width: 100%;
        overflow: hidden;
    }

    .sig-box {
        float: left;
        width: 45%;
        text-align: center;
    }

    .sig-box.right {
        float: right;
    }

    .sig-line {
        border-top: 1px solid #333;
        margin-bottom: 5px;
        width: 80%;
        margin-left: auto;
        margin-right: auto;
    }

    .sig-label {
        font-size: 8pt;
        color: #555;
    }

    /* Footer */
    .footer {
        margin-top: 3mm;
        padding-top: 3mm;
        border-top: 1px solid #e0e0e0;
        font-size: 6.5pt;
        color: #777;
        text-align: center;
    }

    .bank-info {
        margin-top: 5mm;
        background: #f8f9fa;
        border-left: 3px solid #00a8cc;
        padding: 8px 12px;
        font-size: 8pt;
    }

    .clearfix::after {
        content: "";
        display: table;
        clear: both;
    }
    </style>
</head>

<body>
    <div class="invoice">

        <div class="header clearfix">
            <div class="header-left">
                <div class="logo-text">{{ $sobre->nome }}</div>
                <div class="company-info">
                    <div>NIF: {{ $sobre->nif }}</div>
                    <div>Endereço: {{ $sobre->endereco }}</div>
                    <div>Tel: {{ $sobre->telefone }}</div>
                </div>
            </div>

            <div class="header-right client-section">
                <div class="client-label">Paciente:</div>
                <div class="client-name">{{ $dados->nome }}</div>
                {{-- Dados Padrão (Caso não venham do banco) --}}
                <div>Data da Consulta: {{ date('d/m/Y', strtotime($dados->data)) }}</div>
                <div class="client-name">NIF: {{{$sobre->nif}}}</div>

            </div>
        </div>

        <div class="invoice-title">
            <h1>Fatura Recibo</h1>
            <div class="doc-number">FR - {{ date('Y') }}/{{ $dados->id }}</div>
            <div style="font-size: 8pt;">Emitido em: {{ date('d/m/Y H:i') }}</div>
        </div>

        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 50%;">Descrição do Serviço/Procedimento</th>
                    <th style="width: 20%; text-align: right;">Preço Unit.</th>
                    <th style="width: 10%; text-align: center;">Qtd.</th>
                    <th style="width: 20%; text-align: right;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @php $totalCalculado = 0; @endphp
                @foreach($servicos as $value)
                @php
                $sub = $value->preco * $value->quantidade;
                $totalCalculado += $sub;
                @endphp
                <tr>
                    <td>{{ $value->nome }}</td>
                    <td class="text-right">{{ number_format($value->preco, 2, ',', '.') }} Kz</td>

                    <td class="text-center">{{ number_format($value->quantidade, 0) }}</td>
                    <td class="text-right">{{ number_format($sub, 2, ',', '.') }} Kz</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="summary-section">
            <table class="summary-table" style="width: 100%;">
                <tr>
                    <td class="summary-left" style="width: 55%; vertical-align: top; padding-right: 15px;">
                        <div class="tax-summary">
                            <h3 style="font-size: 9pt; margin-bottom: 5px;">Resumo de Impostos</h3>
                            <table class="tax-table" style="width: 100%; border-collapse: collapse; font-size: 7.5pt;">
                                <thead>
                                    <tr style="background: #f3f4f6;">
                                        <th style="border: 1px solid #ddd; padding: 5px;">Taxa / Descrição</th>
                                        <th style="border: 1px solid #ddd; padding: 5px; text-align: right;">Incidência
                                        </th>
                                        <th style="border: 1px solid #ddd; padding: 5px; text-align: right;">Valor</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="border: 1px solid #ddd; padding: 5px;">
                                            Isento (Artigo 12.º do CIVA)
                                            <br><small style="color: #666;">Isenção em serviços de saúde</small>
                                        </td>
                                        <td style="border: 1px solid #ddd; padding: 5px; text-align: right;">
                                            {{ number_format($totalCalculado, 2, ',', '.') }}</td>
                                        <td style="border: 1px solid #ddd; padding: 5px; text-align: right;">0,00</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        @if(isset($dados->observacoes) && !empty($dados->observacoes))
                        <div class="observacoes-box"
                            style="margin-top: 10px; background: #f9f9f9; padding: 8px; border-left: 3px solid #00a8cc;">
                            <strong>Observações:</strong>
                            <p style="font-size: 8pt;">{{ $dados->observacoes }}</p>
                        </div>
                        @endif
                    </td>

                    <td class="summary-right" style="width: 45%; vertical-align: top;">
                        <div class="totals-box" style="background: #f8f9fa; border: 1px solid #e0e0e0; padding: 12px;">
                            <div class="total-line clearfix" style="margin-bottom: 5px;">
                                <span style="float: left;">Total Serviços</span>
                                <span style="float: right;">{{ number_format($totalCalculado, 2, ',', '.') }} Kz</span>
                                <div style="clear: both;"></div>
                            </div>

                            <div class="total-line clearfix" style="margin-bottom: 5px;">
                                <span style="float: left;">Total Imposto</span>
                                <span style="float: right;">0,00 Kz</span>
                                <div style="clear: both;"></div>
                            </div>

                            @if($dados->formas_pagamentos == 'Prestacao')
                            <div class="total-line clearfix" style="color: #28a745; margin-bottom: 5px;">
                                <span style="float: left;">Valor Pago (Entrada)</span>
                                <span style="float: right;">
                                    {{ number_format($dados->primeira_prestacao, 2, ',', '.') }} Kz</span>
                                <div style="clear: both;"></div>
                            </div>
                            <div class="total-line grand-total clearfix"
                                style="border-top: 2px solid #333; padding-top: 8px; margin-top: 8px; font-weight: bold; font-size: 11pt; color: #dc3545;">
                                <span style="float: left;">EM DÍVIDA</span>
                                <span style="float: right;">{{ number_format($dados->ultima_prestacao, 2, ',', '.') }}
                                    Kz</span>
                                <div style="clear: both;"></div>
                            </div>
                            @else
                            <div class="total-line grand-total clearfix"
                                style="border-top: 2px solid #333; padding-top: 8px; margin-top: 8px; font-weight: bold; font-size: 11pt;">
                                <span style="float: left;">TOTAL PAGO</span>
                                <span style="float: right;">{{ number_format($totalCalculado, 2, ',', '.') }} Kz</span>
                                <div style="clear: both;"></div>
                            </div>
                            @endif
                        </div>
                    </td>
                </tr>
            </table>
        </div>
        <div class="footer">
            <p>Processado Por Programa Validado nº 359 /AGT/2022</p>
            <p style="margin-top: 5px;">Obrigado, Volte Sempre!</p>
            <p style="margin-top: 5px; font-weight: bold;">Original</p>
        </div>
    </div>
</body>

</html>