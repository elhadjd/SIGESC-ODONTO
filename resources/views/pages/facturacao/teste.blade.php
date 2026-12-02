<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
  	<meta name="viewport" content="width=device-width, initial-scale=1">
  	<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>

	<title></title>
	<style type="">

		body {
			padding: 0;
			margin: 0;
			box-sizing: border-box;
		}

		#factura {

			margin-top: -20px;
			margin-left: -20px;
		}


		p {
			font-size: 13px;
			padding: 0;
			margin: 0;
			margin-bottom: 6px;
			font-family: sans-serif;
		}
		strong {
			margin-left: 5px;
		}

		.sobre {
			margin-top: 12px;
			margin-bottom: 0;
			text-align: center;
		}

		.sobre > p{
			font-size: 10px;
		}

		table#example1, th, td {
			width: 110px;
			border:  1px solid #000;
			border-collapse: collapse;
			margin-top: 10px ;
			margin-bottom: 10px;
			margin:  0 auto;
		}

		table#example1{
			margin-top:10px;
			margin-bottom: 15px;
		}

		table#example1 th {
			font-size: 15px;
		}

		table#example1 td {
			font-size: 15px;
			text-align: center;
		}

		.line {
			text-align: center;

		}

	</style>
	
</head>
<body>
		

				<div class="mx-5" id="factura" style="font-family: Times New Roman; font-size: 20px;">
					  <p class="mb-0">{{$sobre->nome}}</p>
					  <p class="mb-0">{{$sobre->endereco}}</p>
                      <p class="mb-0">NIF: {{$sobre->nif}}</p>
                      <p class="mb-0">Contacto: {{$sobre->telefone}}</p>
                      <p class="line">-----------------------------------------------------</p>
                      <p class="mb-0">DATA: <strong class="ml-1"> {{date("d/m/Y h:i:s a")}}</strong></p>
                      <p class="line">-----------------------------------------------------</p>
                      <p class="mb-0">FACTURA Nº: <strong class="ml-1">{{$dados->id }}</strong></p>
                      <p class="mb-0">PACIENTE: <strong class="ml-1">{{$dados->nome}}</strong></p>
						
                      <table id="example1" class="table table-bordered table-sm my-3">
                        <thead >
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
                      
                      <p class="mb-0">TOTAL PAGO: <strong class="ml-3">{{number_format($total, 2, ',', '.')}} kz</strong></p>
                     
                     <div class="sobre">
	                      <p class="">SOFTWARE EM PRODUÇÃO</p>
	                      <p class="">DESENVOLVIDO PELA TECNO EXCELÊNCIA</p>
                     </div>

                 </div>
                

</body>
</html>