<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="utf-8">
    <title>Relatório de Consultas</title>
    <style>
    body {
        font-family: 'Helvetica', 'Arial', sans-serif;
        color: #333;
        margin: 0;
        padding: 0;
        line-height: 1.4;
    }

    #relatorio {
        padding: 30px;
    }

    /* Cabeçalho Principal */
    .header-report {
        text-align: center;
        border-bottom: 2px solid #2c3e50;
        margin-bottom: 25px;
        padding-bottom: 10px;
    }

    .header-report h3 {
        margin: 0;
        text-transform: uppercase;
        color: #2c3e50;
        font-size: 22px;
    }

    .header-report h5 {
        margin: 5px 0 0 0;
        color: #7f8c8d;
        font-size: 14px;
    }

    /* Bloco de Resumo Financeiro */
    .resumo-container {
        width: 100%;
        margin-bottom: 30px;
        border-collapse: collapse;
    }

    .resumo-card {
        background: #f8f9fa;
        border: 1px solid #dee2e6;
        padding: 15px;
        border-radius: 5px;
    }

    .resumo-item {
        font-size: 14px;
        margin-bottom: 5px;
        display: block;
    }

    .resumo-item strong {
        color: #2c3e50;
        float: right;
    }

    /* Tabela de Dados */
    table#example1 {
        width: 100%;
        border-collapse: collapse;
        font-size: 11px;
        /* Fonte levemente menor para caber todas as colunas */
    }

    table#example1 thead th {
        background-color: #2c3e50;
        color: #ffffff;
        padding: 10px 5px;
        text-align: center;
        border: 1px solid #2c3e50;
        text-transform: uppercase;
    }

    table#example1 tbody td {
        padding: 8px 5px;
        border: 1px solid #dee2e6;
        text-align: center;
    }

    /* Efeito Zebra e Hover */
    table#example1 tbody tr:nth-child(even) {
        background-color: #f2f2f2;
    }

    .text-left {
        text-align: left !important;
        padding-left: 10px !important;
    }

    .text-right {
        text-align: right !important;
        padding-right: 10px !important;
    }

    .bold {
        font-weight: bold;
    }
    </style>
</head>

<body>

    <div id="relatorio">
        <div class="header-report">
            <h3>Relatório de Consultas</h3>
            <h5>Período: {{date("d/m/Y", strtotime($data_i))}} à {{date("d/m/Y", strtotime($data_f))}}</h5>
        </div>

        <div class="resumo-card">
            <div style="width: 48%; display: inline-block; vertical-align: top;">
                <span class="resumo-item">Filtro aplicado: <strong>{{$filtro ?? 'Todos'}}</strong></span>
                <span class="resumo-item">Total de consultas: <strong>{{$quantidade ?? '0'}}</strong></span>
                <span class="resumo-item"
                    style="font-size: 16px; margin-top: 10px; border-top: 1px solid #ddd; padding-top: 5px;">
                    Valor Total: <strong>{{isset($total) ? number_format($total, 2, ',', '.') : '0,00'}} Kz</strong>
                </span>
            </div>
            <div style="width: 48%; display: inline-block; float: right;">
                <span class="resumo-item">Entradas via Dinheiro: <strong>{{$quantidadeDinheiro ?? '0'}}</strong></span>
                <span class="resumo-item">Entradas via TPA: <strong>{{$quantidadeTPA ?? '0'}}</strong></span>
                <span class="resumo-item">Entradas via Ambos: <strong>{{$quantidadeAmbos ?? '0'}}</strong></span>
            </div>
            <div style="clear: both;"></div>
        </div>

        <table id="example1">
            <thead>
                <tr>
                    <th style="width: 25%;">Paciente</th>
                    <th>Data</th>
                    <th>Hora</th>
                    <th>Tipo Pag.</th>
                    <th>Dinheiro (Kz)</th>
                    <th>TPA (Kz)</th>
                    <th>Total (Kz)</th>
                </tr>
            </thead>
            <tbody>
                @if(isset($dados))
                @for($i = 0; $i < count($dados); $i++) <tr>
                    <td class="text-left">{{$dados[$i]->nome}}</td>
                    <td>{{date("d/m/Y", strtotime($dados[$i]->data))}}</td>
                    <td>{{$dados[$i]->hora}}</td>
                    <td>{{$dados[$i]->tipo_pagamento}}</td>
                    <td class="text-right">{{number_format($dados[$i]->dinheiro, 2, ',', '.')}}</td>
                    <td class="text-right">{{number_format($dados[$i]->tpa, 2, ',', '.')}}</td>
                    <td class="text-right bold">{{number_format($valor[$i], 2, ',', '.')}}</td>
                    </tr>
                    @endfor
                    @else
                    <tr>
                        <td colspan="7">Nenhum registro encontrado para este período.</td>
                    </tr>
                    @endif
            </tbody>
        </table>

        <div style="margin-top: 30px; text-align: right; font-size: 10px; color: #7f8c8d;">
            Impresso em: {{ date('d/m/Y H:i:s') }}
        </div>
    </div>

</body>

</html>