<script>

    var janela = window.open('','','width-800, height-600');
    window.onload = function(){
      var factura = document.getElementById('ficha').innerHTML;
      janela.document.write(factura);
      janela.print();

    }

</script>


@extends('Layout.homeLayout')
@section('content_principal')


    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Ficha Médica</h1>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <!-- Small boxes (Stat box) -->
        <div class="row">
          <!-- ./col -->
          <div class="col-12">

            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Ficha Clínica</h3>

              </div>
              <!-- /.card-header -->
              <div class="card-body p-5">

                  <div class="mx-5" id="ficha" style="font-family: Times New Roman; font-size: 20px;">
                          <img src="/dist/img/Floridente.jpg" class="mb-3 text-center mx-0" width="100px">
                          <br>
                          <p class="mb-0">Dados Pessoais</p>
                          <p class="mb-0 ml-5">Nome do Paciente: <strong class="ml-1">{{$dados->nome}}</strong></p> 
                          <p class="mb-0 ml-5">Data de Nascimento: <strong class="ml-1">{{date("d/m/Y", strtotime($dados->nascimento))}}</strong></p> 
                          <p class="mb-0 ml-5">Sexo: <strong class="ml-1">{{$dados->sexo}}</strong></p>
                          <p class="mb-0 ml-5">Telefone: <strong class="ml-1">{{$dados->telefone}}</strong></p>
                          <br>
                          <p class="mb-0">Já Fez Consulta Dentária Alguma Vez? <strong class="ml-1">{{$dados->consulta_status ? 'Sim' : 'Não' }}</strong></p>
                          <p class="mb-0">Fumante? <strong class="ml-1">{{$dados->fumante_status ? 'Sim' : 'Não'}}</strong></p>
                          <p class="mb-0">Consumo de Bebidas Álcoolicas? <strong class="ml-1">{{$dados->alcoolico_status ? 'Sim' : 'Não'}}</strong></p>
                          <p class="mb-0">Diabético? <strong class="ml-1">{{$dados->diabetico_status ? 'Sim' : 'Não'}}</strong></p>
                          <p class="mb-0">Hipertenso? <strong class="ml-1">{{$dados->hipertenso_status ? 'Sim' : 'Não'}}</strong></p>
                          <p class="mb-0">Está Gravida? <strong class="ml-1">{{$dados->gravida_status ? 'Sim' : 'Não'}}</strong></p>
                          <p class="mb-0">Alergico? <strong class="ml-1">{{$dados->alergico_status ? 'Sim' : 'Não'}}</strong></p>
                          <p class="mb-0">Sofre ou é portador de uma doença como HIV, HEPATITE, TUBERCULOSE? <strong class="ml-1">{{$dados->doenca_status ? 'Sim' : 'Não'}}</strong></p>
                          <br>
                          <p class="mb-0">Queija Principal <br>
                            <strong class="ml-3">{{$dados->queija_principal }}</strong>
                          </p>
                          <p class="mb-0">Exame Físico <br>
                            <strong class="ml-3">{{$dados->exame_fisico }}</strong>
                          </p>
                          <p class="mb-0">Planejamento <br>
                            <strong class="ml-3">{{$dados->planejamento }}</strong>
                          </p>

                          <h5 class="mt-5 mb-4 text-center">TRATAMENTO REALIZADO</h5>

                          <table id="example1" class="table table-bordered text-center table-sm" border="1">
                            <thead style="font-size: 15px;">
                              <tr>  
                                <th>MEDICO</th>
                                <th>PACIENTE</th>
                                <th>PROCEDIMENTO</th>
                                <th>PREÇO</th>
                                <th>TOTAL</th>
                                <th>DATA</th>
                              </tr>
                            </thead>
                            <tbody>
                                      
                                @foreach($servicos as $value)
                                  <tr>
                                      <td>{{$value->medico}}</td>
                                      <td>{{$value->nome_paciente}}</td>
                                      <td>{{$value->nome}} ({{$value->quantidade}}x)</td>
                                      <td>{{number_format($value->preco, 2, ',', '.')}} Kz</td>
                                      <td>{{number_format($value->preco*$value->quantidade, 2, ',', '.')}} Kz</td>
                                      <td>{{date("d/m/Y", strtotime($value->data))}}</td>
                                  </tr>
                                @endforeach

                            </tbody>
                          </table>

                  </div>
                
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card --> 

          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
       
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  

@endsection