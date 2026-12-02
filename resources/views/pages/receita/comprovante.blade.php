<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Receituário Médico - CLÍNICA DJENDA</title>

    <style>
    @page {
        size: A4;
        margin: 20mm;
    }

    body {
        font-family: Arial, sans-serif;
        color: #000;
        font-size: 14px;
        line-height: 1.6;
    }

    .container {
        width: 100%;
        max-width: 800px;
        margin: 0 auto;
    }

    .header {
        text-align: center;
        border-bottom: 2px solid #000;
        padding-bottom: 10px;
        margin-bottom: 25px;
    }

    .clinic-name {
        font-size: 28px;
        font-weight: bold;
        letter-spacing: 2px;
    }

    .doc-type {
        font-size: 14px;
        text-transform: uppercase;
        margin-top: 5px;
    }

    .section {
        margin-bottom: 20px;
    }

    .label {
        font-weight: bold;
        text-transform: uppercase;
        font-size: 12px;
    }

    .info-box {
        border-bottom: 1px solid #ccc;
        padding-bottom: 5px;
        margin-bottom: 15px;
    }

    .prescricao-box {
        border: 1.5px solid #000;
        padding: 15px;
        min-height: 200px;
        font-size: 15px;
        white-space: pre-wrap;
    }

    .observacoes {
        margin-top: 15px;
        font-style: italic;
    }

    .assinatura-area {
        margin-top: 70px;
        text-align: center;
    }

    .linha-assinatura {
        margin: 0 auto;
        width: 300px;
        border-top: 1px solid #000;
        margin-top: 60px;
    }

    .assinatura-label {
        font-size: 12px;
        margin-top: 5px;
    }

    .footer {
        margin-top: 40px;
        font-size: 11px;
        text-align: center;
        color: #444;
    }

    @media print {
        body {
            margin: 0;
        }
    }
    </style>
</head>

<body>

    <div class="container">

        <div class="header">
            <div class="clinic-name">CLÍNICA DJENDA</div>
            <div class="doc-type">Receituário Médico</div>
        </div>

        <div class="section info-box">
            <span class="label">Paciente:</span>
            <strong> {{ $receita->paciente_nome }} </strong>
        </div>

        <div class="section info-box">
            <span class="label">Data de Emissão:</span>
            {{ $receita->created_at->format('d/m/Y H:i') }}
        </div>

        <div class="section">
            <span class="label">Prescrição e Orientações Médicas:</span>
            <div class="prescricao-box">
                {!! nl2br(e($receita->prescricao)) !!}
            </div>
        </div>

        @if($receita->observacoes)
        <div class="observacoes">
            <span class="label">Observações Adicionais:</span>
            <p>{{ $receita->observacoes }}</p>
        </div>
        @endif

        <div class="assinatura-area">
            <div class="linha-assinatura"></div>
            <p><strong>Médico Responsável:</strong> {{ $receita->medico_nome }}</p>
            <div class="assinatura-label">Assinatura e Carimbo do Médico</div>
        </div>

        <div class="footer">
            Código de Autenticidade: {{ $receita->codigo_verificacao }} <br>
            Clínica Djenda &copy; {{ date('Y') }}
        </div>

    </div>

</body>

</html>