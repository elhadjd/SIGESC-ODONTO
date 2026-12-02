@extends('layout.homeLayout')
@section('content_principal')

<div class="content-header">
    <div class="container-fluid">
        <h1 class="m-0 text-primary">
            <i class="fas fa-calendar-check"></i> Agenda do Médico: {{ $medico->nome }}
        </h1>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        @if($agenda->isEmpty())
        <div class="alert alert-info text-center">
            Nenhuma consulta marcada.
        </div>
        @else
        <table class="table table-hover table-bordered">
            <thead class="table-primary">
                <tr>
                    <th>Data</th>
                    <th>Hora</th>
                    <th>Paciente</th>
                    <th>Telefone</th>
                </tr>
            </thead>
            <tbody>
                @foreach($agenda as $item)
                <tr>
                    <td>{{ date('d/m/Y', strtotime($item->data)) }}</td>
                    <td>{{ $item->hora }}</td>
                    <td>{{ $item->paciente_nome }}</td>
                    <td>{{ $item->telefone }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>
</section>

@endsection