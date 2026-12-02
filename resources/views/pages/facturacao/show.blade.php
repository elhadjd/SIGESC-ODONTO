<script>

    var janela = window.open('','','width-700, height-300');
    window.onload = function(){

      var factura = document.getElementById('factura').innerHTML;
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
            <h1 class="m-0">Facturação</h1>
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
                <h3 class="card-title">Factura</h3>

              </div>
              <!-- /.card-header -->
              <div class="card-body ">

                  <div class="mx-5" id="factura" style="font-family: Times New Roman; font-size: 20px;">
                      <img src="/dist/img/Floridente.jpg" class="mb-3 text-center mx-0" width="100px">
                      <br>
                      <p class="mb-0">{{$sobre->endereco}}</p>
                      <p class="mb-0">{{$sobre->nif}}</p>
                      <p class="mb-0">Contacto: {{$sobre->telefone}}</p>
                      <hr>
                      <p class="mb-0"><strong class="ml-1">DATA: {{date("d/m/Y h:i:s a")}}</strong></p>
                      <hr>
                      <p class="mb-0">FACTURA Nº: <strong class="ml-1">{{$dados->id }}</strong></p>
                      <p class="mb-0">PACIENTE: <strong class="ml-1">{{$dados->nome}}</strong></p>

                      <table id="example1" class="table table-bordered table-sm my-3" border="1">
                        <thead style="font-size: 15px;">
                          <tr>  
                            <th>PROCEDIMENTO</th>
                            <th>VALOR</th>
                          </tr>
                        </thead>
                        <tbody>
                                  <?php 
                                      $total = 0;
                                  ?>
                            @foreach($servicos as $value)
                              <tr>
                                  <td>{{$value->nome}} ({{$value->quantidade}}x)</td>
                                  <td>{{number_format($value->preco * $value->quantidade, 2, ',', '.')}} Kz</td>
                                  <?php 
                                      $total = $total + ($value->preco*$value->quantidade);
                                  ?>
                              </tr>
                            @endforeach

                        </tbody>
                      </table>

                      <p class="mb-0">TOTAL PAGO <strong class="ml-3">{{number_format($total, 2, ',', '.')}} kz</strong></p>
                      <br>
                      <p class="mb-0 text-center" style="font-size: 15px;">SOFTWARE DESENVOLVIDO PELA TECHNO EXCELLENCE</p>
                      <p class="mb-0 text-center">OBRIGADO E VOLTE SEMPRE</p>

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
