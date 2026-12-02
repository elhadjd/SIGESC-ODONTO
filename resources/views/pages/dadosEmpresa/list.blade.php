@extends('Layout.homeLayout')
@section('content_principal')



    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Dados da Empresa</h1>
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
                <h3 class="card-title">Dados da Empresa</h3>
              </div>
              <!-- /.card-header -->
              
                <div class="card-body">

                  <table id="example1" class="table table-hover table-bordered">
                    <thead>
                      <tr>
                        <th scope="col">#</th>  
                        <th scope="col">Nome da Empresa</th>
                        <th scope="col">Telefone</th>
                        <th scope="col">NIF</th>
                        <th scope="col">E-mail</th>
                        <th scope="col">Endereço</th>
                        <th scope="col" style="width: 50px;">Logo</th>
                        <th scope="col"></th>
                      </tr>
                    </thead>
                    <tbody>
                    
                      <tr>
                        <th scope="row">1</th>
                        <td>Misc</td>
                        <td>NetFront 3.1</td>
                        <td>Embedded devices</td>
                        <td>-</td>
                        <td>C</td>
                        <td>
                          <img src="../dist/img/Floridente.jpg" width="100%" alt="">
                        </td>
                        <td class="text-center">
                          <button type="button" class="btn btn-info btn-sm" data-toggle="modal" data-target="#modal-xl">
                            <i class="fa fa-pen fa-fw" aria-hidden="true"></i></button>
                        </td>
                      </tr>
                    
                    </tbody>
                  </table>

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
  

  <!-- Modal -->
  <div class="modal fade" id="modal-xl">
    <div class="modal-dialog modal-md">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">Alterar Dados da Empresa</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form id="quickForm">
          <div class="card-body">

            <div class="form-group">
              <label for="exampleInputEmail1">Nome da Empresa</label>
              <input type="text" name="email" class="form-control" id="exampleInputEmail1" placeholder="Nome da Empresa">
            </div>
            <div class="form-group">
              <label for="exampleInputEmail1">Número de Telefone</label>
              <input type="number" name="password" class="form-control" id="exampleInputPassword1" placeholder="Número de Telefone">
            </div>
            <div class="form-group">
              <label for="exampleInputEmail1">Número de Identificação Fiscal</label>
              <input type="number" name="number" class="form-control" id="exampleInputPassword1" placeholder="Número de Identificação Fiscal">
            </div>
            <div class="form-group">
              <label for="exampleInputEmail1">E-mail</label>
              <input type="number" name="password" class="form-control" id="exampleInputPassword1" placeholder="E-mail">
            </div>
            <div class="form-group">
              <label for="exampleInputEmail1">Endereço</label>
              <textarea name="" class="form-control" id="" cols="30" rows="3"></textarea>
            </div>
            <div class="custom-file">
              <input type="file" class="custom-file-input" id="customFile">
              <label class="custom-file-label" for="customFile">Choose file</label>
            </div>
            

          </div>
          <!-- /.card-body -->
          <div class="card-footer">
            <button type="submit" class="btn btn-info">Alterar</button>
            <button type="submit" class="btn btn-secondary">Cancelar</button>
          </div>
        </form>
      </div>
      <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
  </div>
  <!-- /.modal -->

@endsection