<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="utf-8">
    <title>Ficha Clínica - {{$dados->nome}}</title>
    <style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        margin: 0;
        padding: 0;
        color: #333;
        line-height: 1.5;
    }

    #ficha {
        padding: 40px;
        max-width: 900px;
        margin: auto;
    }

    /* Cabeçalho de Identificação */
    .header-ficha {
        text-align: center;
        border-bottom: 2px solid #0056b3;
        margin-bottom: 30px;
        padding-bottom: 10px;
    }

    .header-ficha h2 {
        margin: 0;
        color: #0056b3;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    /* Seções */
    .secao-titulo {
        background-color: #f1f4f9;
        padding: 8px 15px;
        font-weight: bold;
        color: #0056b3;
        border-left: 4px solid #0056b3;
        margin: 20px 0 10px 0;
        font-size: 16px;
        text-transform: uppercase;
    }

    .grid-info {
        display: table;
        width: 100%;
        margin-bottom: 10px;
    }

    .item-info {
        display: table-cell;
        padding: 5px 0;
        font-size: 14px;
    }

    .label {
        font-weight: bold;
        color: #555;
    }

    /* Questionário (Sim/Não) */
    .questionario {
        font-size: 13px;
        width: 100%;
        border-collapse: collapse;
    }

    .questionario td {
        padding: 6px 10px;
        border-bottom: 1px solid #eee;
    }

    .status-box {
        font-weight: bold;
        color: #0056b3;
    }

    /* Observações e Queixas */
    .bloco-texto {
        background: #fafafa;
        border: 1px solid #eee;
        padding: 15px;
        font-size: 14px;
        margin-top: 5px;
        min-height: 40px;
        border-radius: 4px;
    }

    /* Tabela de Tratamentos */
    table.tratamentos {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
        font-size: 13px;
    }

    table.tratamentos th {
        background-color: #0056b3;
        color: white;
        padding: 10px;
        text-align: left;
    }

    table.tratamentos td {
        padding: 10px;
        border-bottom: 1px solid #ddd;
    }

    /* Assinatura */
    .assinatura-container {
        margin-top: 50px;
        text-align: center;
    }

    .assinatura-linha {
        width: 300px;
        border-top: 1px solid #333;
        margin: 10px auto;
    }

    .footer-info {
        font-size: 12px;
        color: #777;
    }

    @media print {
        body {
            margin: 0;
        }

        .header-ficha h2 {
            color: #000;
        }

        .secao-titulo {
            background-color: #eee !important;
            color: #000;
            border-left-color: #000;
        }
    }
    </style>
</head>

<body>

    <div id="ficha">
        <div class="header-ficha">
            <h2>Ficha Clínica Djenda</h2>
            <p style="font-size: 12px; color: #666;">Documento Interno Confidencial</p>
        </div>

        <div class="secao-titulo">1. Dados Pessoais do Paciente</div>
        <div class="grid-info">
            <div class="item-info"><span class="label">Nome:</span> {{$dados->nome}}</div>
            <div class="item-info"><span class="label">Nascimento:</span>
                {{date("d/m/Y", strtotime($dados->nascimento))}}</div>
        </div>
        <div class="grid-info">
            <div class="item-info"><span class="label">Sexo:</span> {{$dados->sexo}}</div>
            <div class="item-info"><span class="label">Telefone:</span> {{$dados->telefone}}</div>
        </div>

        <div class="secao-titulo">2. Histórico de Saúde (Anamnese)</div>
        <table class="questionario">
            <tr>
                <td>Já fez consulta dentária anterior? <span
                        class="status-box">{{$dados->consulta_status ? 'SIM' : 'NÃO'}}</span></td>
                <td>Diabético? <span class="status-box">{{$dados->diabetico_status ? 'SIM' : 'NÃO'}}</span></td>
            </tr>
            <tr>
                <td>Fumante? <span class="status-box">{{$dados->fumante_status ? 'SIM' : 'NÃO'}}</span></td>
                <td>Hipertenso? <span class="status-box">{{$dados->hipertenso_status ? 'SIM' : 'NÃO'}}</span></td>
            </tr>
            <tr>
                <td>Consumo de Álcool? <span class="status-box">{{$dados->alcoolico_status ? 'SIM' : 'NÃO'}}</span></td>
                <td>Gestante? <span class="status-box">{{$dados->gravida_status ? 'SIM' : 'NÃO'}}</span></td>
            </tr>
            <tr>
                <td colspan="2">Alergias: <span class="status-box">{{$dados->alergico_status ? 'SIM' : 'NÃO'}}</span>
                    @if($dados->desc_alergia) <small>({{$dados->desc_alergia}})</small> @endif
                </td>
            </tr>
            <tr>
                <td colspan="2">Doenças Crônicas (HIV, Hep, TB): <span
                        class="status-box">{{$dados->doenca_status ? 'SIM' : 'NÃO'}}</span>
                    @if($dados->desc_doenca) <small>({{$dados->desc_doenca}})</small> @endif
                </td>
            </tr>
        </table>

        <div class="secao-titulo">3. Avaliação e Planejamento</div>

        <p class="label">Queixa Principal:</p>
        <div class="bloco-texto">{{$dados->queija_principal}}</div>

        <p class="label" style="margin-top:10px;">Exame Físico:</p>
        <div class="bloco-texto">{{$dados->exame_fisico}}</div>

        <p class="label" style="margin-top:10px;">Observação:</p>
        <div class="bloco-texto">{{$dados->planejamento}}</div>
        <div class="secao-titulo" style="border-left-color: #d9534f; color: #d9534f; background-color: #fdf7f7;">5.
            Planejamento </div>
        <table class="tratamentos">
            <thead style="background-color: #d9534f;">
                <tr>
                    <th>Médico</th>
                    <th>Procedimento</th>
                    <th>Dente</th>
                    <th>Custo (Kz)</th>
                </tr>
            </thead>
            <tbody>
                @php $temPendente = false; @endphp
                @foreach($servicos as $value)
                {{-- Verificamos se o status é pendente ou está vazio --}}
                @if(($value->status ?? 'pendente') == 'pendente' || ($value->status ?? '') == '')
                @php $temPendente = true; @endphp
                <tr>
                    <td>{{ $value->medico }}</td>
                    <td><strong>{{ $value->nome }}</strong></td>
                    <td>{{ $value->dente }}</td>
                    <td>{{ number_format($value->total ?? ($value->preco * $value->quantidade), 2, ',', '.') }}</td>
                </tr>
                @endif
                @endforeach
                @if(!$temPendente)
                <tr>
                    <td colspan="5" style="text-align:center;">Não há procedimentos pendentes.</td>
                </tr>
                @endif
            </tbody>
        </table>
        <br>


        <div class="secao-titulo">4. Procedimentos Realizados</div>
        <table class="tratamentos">
            <thead>
                <tr>
                    <th>Médico Responsável</th>
                    <th>Procedimento</th>
                    <th>Dente</th>
                    <th>Custo (Kz)</th>
                    <th>Data</th>
                </tr>
            </thead>
            <tbody>
                @php $temRealizado = false; @endphp
                @foreach($servicos as $value)
                {{-- Verificamos se o status é concluído ou realizado --}}
                @if(($value->status ?? '') == 'concluido' || ($value->status ?? '') == 'realizado')
                @php $temRealizado = true; @endphp
                <tr>
                    <td>{{ $value->medico }}</td>
                    <td><strong>{{ $value->nome }}</strong></td>
                    <td>{{ $value->dente }}</td>
                    <td>{{ number_format($value->total ?? ($value->preco * $value->quantidade), 2, ',', '.') }}</td>
                    <td>{{ date("d/m/Y", strtotime($value->data)) }}</td>
                </tr>
                @endif
                @endforeach
                @if(!$temRealizado)
                <tr>
                    <td colspan="5" style="text-align:center;">Nenhum procedimento realizado.</td>
                </tr>
                @endif
            </tbody>
        </table>


        <div class="assinatura-container" style="text-align: center; margin-top: 50px;">
            <p class="footer-info">Luanda, {{ date("d") }} de {{ date("M") }} de {{ date("Y") }}</p>

            <div style="margin-top: 40px;">
                <div class="assinatura-linha" style="border-top: 1px solid #000; width: 250px; margin: 0 auto;"></div>

                {{-- 🔹 Buscamos direto da variável $dados que veio do Controller --}}
                <p class="label" style="margin: 5px 0 0 0; font-weight: bold;">
                    Dr(a). {{ $dados->nome_medico ?? '__________________________' }}
                </p>

                <p class="footer-info" style="margin: 0;">
                    Nº de Ordem: {{ $dados->n_ordem ?? 'S/N' }}
                </p>
            </div>
        </div>
</body>

</html>