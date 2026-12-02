

@extends('Layout.homeLayout')
@section('content_principal')


    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Contabilidade</h1>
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
                <h3 class="card-title">Relatório</h3>

              </div>
              <!-- /.card-header -->
              <div class="card-body p-5">

                  <div class="ml-5" id="relatorio" style="font-family: Times New Roman; font-size: 20px;">
                      <img src="/dist/img/Floridente.jpg" class="mb-0 text-center mx-0" width="100px">
                      <h3 class="mt-0 mb-0 text-center">RELATÓRIO DE CONSULTAS</h3>
                      <h5 class="mt-2 mb-4 text-center">De: {{date("d/m/Y", strtotime($data_i))}} à {{date("d/m/Y", strtotime($data_f))}}</h5>
                      <p class="mb-0">Total das consultas efectuadas: <strong class="ml-1">{{isset($quantidade) ? $quantidade : ''}}</strong></p>
                      <p class="mb-0">Valor total das consultas: <strong class="ml-1">{{isset($total) ? number_format($total, 2, ',', '.') : ''}} kz</strong></p>

                      <br>

                      <table id="example1" class="table table-bordered table-sm" border="1">
                        <thead style="font-size: 15px;">
                          <tr>
                              <th scope="col">PACIENTE</th>
                              <th scope="col">DATA</th>
                              <th scope="col">HORA</th>
                              <th scope="col">DINHEIRO</th>
                              <th scope="col">TPA</th>
                              <th scope="col">VALOR/TOTAL</th>
                          </tr>
                        </thead>
                        <tbody>

                            @if(isset($dados))
                                @for($i = 0; $i < count($dados); $i++)
                                  <tr>
                                      <td>{{$dados[$i]->nome}}</td>
                                      <td>{{date("d/m/Y", strtotime($dados[$i]->data))}}</td>
                                      <td>{{$dados[$i]->hora}}</td>
                                      <td>{{number_format($dados[$i]->dinheiro, 2, ',', '.')}}</td>
                                      <td>{{number_format($dados[$i]->tpa, 2, ',', '.')}}</td>
                                      <td>{{number_format($valor[$i], 2, ',', '.')}}</td>
                                  </tr>
                                @endfor
                            @endif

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
