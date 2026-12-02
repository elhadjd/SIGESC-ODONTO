@extends('layout.homeLayout')
@section('content_principal')

<div class="content-header">
    <div class="container-fluid">
        <h1 class="m-0 text-primary"><i class="fas fa-user-md"></i> Médicos</h1>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        @if($medicos->isEmpty())
        <div class="alert alert-info text-center">
            Nenhum médico cadastrado.
        </div>
        @else
        <table class="table table-hover table-bordered">
            <thead class="table-primary">
                <tr>
                    <th>Nome</th>
                    <th class="text-center">Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($medicos as $medico)
                <tr>
                    <td>{{ $medico->nome }}</td>
                    <td>
                        <a href="{{ route('medicos.agenda', $medico->id) }}" class="btn btn-sm btn-info">
                            Ver Agenda
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <br>
        {!! $medicos->links() !!}
        @endif
    </div>
</section>

@endsection