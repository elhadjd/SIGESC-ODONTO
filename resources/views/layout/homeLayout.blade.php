<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Djenda</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{asset('plugins/fontawesome-free/css/all.min.css')}}">
    <!-- Ionicons -->
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <!-- Tempusdominus Bootstrap 4 -->
    <link rel="stylesheet" href="{{asset('plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css')}}">
    <!-- iCheck -->
    <link rel="stylesheet" href="{{asset('plugins/icheck-bootstrap/icheck-bootstrap.min.css')}}">
    <!-- JQVMap -->
    <link rel="stylesheet" href="{{asset('plugins/jqvmap/jqvmap.min.css')}}">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{asset('dist/css/adminlte.min.css')}}">
    <!-- overlayScrollbars -->
    <link rel="stylesheet" href="{{asset('plugins/overlayScrollbars/css/OverlayScrollbars.min.css')}}">
    <!-- Daterange picker -->
    <link rel="stylesheet" href="{{asset('plugins/daterangepicker/daterangepicker.css')}}">
    <!-- summernote -->
    <link rel="stylesheet" href="{{asset('plugins/summernote/summernote-bs4.min.css')}}">
</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">

        <!-- Preloader -->
        <div class="preloader flex-column justify-content-center align-items-center">
            <!-- <img class="animation__shake" src="{{asset('dist/img/logo.png')}}" alt="Logo" height="60" width="60"> -->
        </div>

        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand navbar-white navbar-light">
            <!-- Left navbar links -->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
                </li>
                <li class="nav-item d-none d-sm-inline-block">
                    <a href="{{ route('sistema.home') }}" class="nav-link">Home</a>
                </li>
            </ul>

            <!-- Right navbar links -->
            <ul class="navbar-nav ml-auto">

                <li class="nav-item">
                    <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                        <i class="fas fa-expand-arrows-alt"></i>
                    </a>
                </li>
                <li>
                    <form action="{{ route('logout') }}" method="post">
                        @csrf
                        <button class="btn btn-danger" type="submit">
                            <span class="">Sair</span>
                        </button>
                    </form>
                </li>
            </ul>
        </nav>
        <!-- /.navbar -->

        <!-- Main Sidebar Container -->
        <aside class="main-sidebar sidebar-dark-primary elevation-4">
            <!-- Brand Logo -->
            <a href="{{ route('sistema.home') }}" class="brand-link " style="background: #ffffffff;">
                <!-- Logo opcional -->
                <img src="{{ asset('dist/img/logo.png') }}" alt="Logo Djenda" class="brand-image">
                <span class=" brand-text font-weight-bold text-uppercase"
                    style="font-size: 1.3rem; letter-spacing: 1px; color: #1e1e2d;">
                    Djenda
                </span>
            </a>


            <!-- Sidebar -->
            <div class="sidebar mt-2">

                <!-- Sidebar user (optional) -->
                <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                    <div class="image">

                    </div>
                    <div class="info">
                        <a href="#" class="d-block">
                            <i class="fas fa-user-circle pr-2"></i>
                            <strong>{{ Session::get('nome_funcionario') }}</strong>
                            <span class="text-muted"> - {{ Session::get('permition_user') }}</span>
                        </a>
                    </div>


                </div>

                <!-- Sidebar Menu -->
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                        data-accordion="false">
                        <!-- Painel principal -->
                        <li class="nav-item">
                            <a href="{{ route('sistema.home') }}"
                                class="nav-link {{ (Route::current()->getName() === 'sistema.home' ? 'active' :'') }}">
                                <i class="nav-icon fas fa-home"></i>
                                <p>Painel</p>
                            </a>
                        </li>

                        <!-- Pacientes: Admin e Recepção -->
                        <li class="nav-item"
                            style="{{ (in_array(Session::get('permition_user'), ['Admin', 'Recepcao']) ? '' : 'display:none;') }}">
                            <a href="{{ route('paciente.index') }}"
                                class="nav-link {{ (Route::current()->getName() === 'paciente.index' ? 'active' :'') }}">
                                <i class="nav-icon fas fa-users"></i>
                                <p>Pacientes</p>
                            </a>
                        </li>

                        <!-- Marcações: todos -->
                        <li class="nav-item">
                            <a href="{{ route('marcacao.index') }}"
                                class="nav-link {{ (Route::current()->getName() === 'marcacao.index' ? 'active' :'') }}">
                                <i class="nav-icon fas fa-edit"></i>
                                <p>Marcações</p>
                            </a>
                        </li>

                        <!-- Área Médica: Admin e Médico -->
                        @php
                        $areaMedicaAtiva = in_array(Route::currentRouteName(), ['consulta.index', 'estatistica.index']);
                        @endphp

                        <li class="nav-item {{ $areaMedicaAtiva ? 'menu-open' : '' }}"
                            style="{{ (in_array(Session::get('permition_user'), ['Admin', 'Medico']) ? '' : 'display:none;') }}">
                            <a href="#" class="nav-link {{ $areaMedicaAtiva ? 'active' : '' }}">
                                <i class="nav-icon fas fa-stethoscope"></i>
                                <p>
                                    Área Médica
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>

                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ route('consulta.index') }}"
                                        class="nav-link {{ Route::currentRouteName() === 'consulta.index' ? 'active' : '' }}">
                                        <i class="fas fa-stethoscope nav-icon"></i>
                                        <p>Consultas</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('medicos.index') }}"
                                        class="nav-link {{ Route::currentRouteName() === 'medicos.index' ? 'active' : '' }}">
                                        <i class="fas fa-stethoscope nav-icon"></i>
                                        <p>Medicos</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('receita.index') }}"
                                        class="nav-link {{ Route::currentRouteName() === 'receita.index' ? 'active' : '' }}">
                                        <i class="fas fa-stethoscope nav-icon"></i>
                                        <p>Receita Médica</p>
                                    </a>
                                </li>
                                <li class="nav-item"
                                    style="{{ (in_array(Session::get('permition_user'), ['Medico']) ? '' : 'display:none;') }}">

                                    <a href="{{ route('estatistica.index') }}"
                                        class="nav-link {{ Route::currentRouteName() === 'estatistica.index' ? 'active' : '' }}">
                                        <i class="fas fa-chart-bar nav-icon"></i>
                                        <p>Estatísticas</p>
                                    </a>
                                </li>
                            </ul>
                        </li>


                        <!-- Gestão Administrativa: apenas Admin -->
                        @php
                        // Define as rotas que pertencem à Gestão Administrativa
                        $gestaoAtiva = in_array(Route::currentRouteName(), [
                        'contabilidade.index',
                        'produtividade.index',
                        'pacientesdividas.index'
                        ]);
                        @endphp

                        <li class="nav-item {{ $gestaoAtiva ? 'menu-open' : '' }}"
                            style="{{ (Session::get('permition_user') === 'Admin' ? '' : 'display:none;') }}">
                            <a href="#" class="nav-link {{ $gestaoAtiva ? 'active' : '' }}">
                                <i class="nav-icon fas fa-cogs"></i>
                                <p>
                                    Gestão Administrativa
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>

                            <ul class="nav nav-treeview">
                                <!-- Contabilidade: apenas Admin -->
                                <li class="nav-item">
                                    <a href="{{ route('contabilidade.index') }}"
                                        class="nav-link {{ Route::currentRouteName() === 'contabilidade.index' ? 'active' : '' }}">
                                        <i class="fas fa-calculator nav-icon"></i>
                                        <p>Contabilidade</p>
                                    </a>
                                </li>

                                <!-- Produtividade Médica: Admin e Médico -->
                                <li class="nav-item"
                                    style="{{ (in_array(Session::get('permition_user'), ['Admin', 'Medico']) ? '' : 'display:none;') }}">
                                    <a href="{{ route('produtividade.index') }}"
                                        class="nav-link {{ Route::currentRouteName() === 'produtividade.index' ? 'active' : '' }}">
                                        <i class="fas fa-user-md nav-icon"></i>
                                        <p>Produtividade Médica</p>
                                    </a>
                                </li>
                                <!-- Lista de Pacientes com dividas -->
                                <li class="nav-item"
                                    style="{{ (in_array(Session::get('permition_user'), ['Admin', 'Medico']) ? '' : 'display:none;') }}">
                                    <a href="{{ route('pacientesdividas.index') }}"
                                        class="nav-link {{ Route::currentRouteName() === 'pacientesdividas.index' ? 'active' : '' }}">
                                        <i class="fas fa-user-md nav-icon"></i>
                                        <p>Pacientes com dividas</p>
                                    </a>
                                </li>

                                <!-- Pacientes com Dívidas: Admin e Recepção -->
                            </ul>
                        </li>

                        <!-- Tesouraria: Admin e Recepção -->
                        <li class="nav-item"
                            style="{{ (in_array(Session::get('permition_user'), ['Admin', 'Recepcao']) ? '' : 'display:none;') }}">
                            <a href="{{ route('facturacao.index') }}"
                                class="nav-link {{ (Route::current()->getName() === 'facturacao.index' ? 'active' :'') }}">
                                <i class="nav-icon fas fa-cash-register"></i>
                                <p>Tesouraria</p>
                            </a>
                        </li>
                        <!-- <li class="nav-item"
                            style="{{ (in_array(Session::get('permition_user'), ['Admin', 'Recepcao']) ? '' : 'display:none;') }}">
                            <a href="{{ route('estatisticafin.index') }}"
                                class="nav-link {{ (Route::current()->getName() === 'estatisticafin.index' ? 'active' :'') }}">
                                <i class="nav-icon fas fa-chart-line"></i>
                                <p>Estatística Financeira</p>
                            </a>
                        </li> -->

                        <!-- Funcionários: todos que têm acesso ao painel -->
                        <li class="nav-item"
                            style="{{ (in_array(Session::get('permition_user'), ['Admin', 'Recepcao']) ? '' : 'display:none;') }}">
                            <a href="{{ route('funcionario.index') }}"
                                class="nav-link {{ (Route::current()->getName() === 'funcionario.index' ? 'active' :'') }}">
                                <i class="nav-icon fas fa-user"></i>
                                <p>Funcionários</p>
                            </a>
                        </li>

                        <!-- Administração e Sobre: apenas Admin -->
                        <li class="nav-item"
                            style="{{ (Session::get('permition_user') === 'Admin' ? '' : 'display:none;') }}">
                            <a href="{{ route('user.index') }}"
                                class="nav-link {{ (Route::current()->getName() === 'user.index' ? 'active' :'') }}">
                                <i class="nav-icon fas fa-users-cog"></i>
                                <p>Administração</p>
                            </a>
                        </li>

                        <li class="nav-item"
                            style="{{ (Session::get('permition_user') === 'Admin' ? '' : 'display:none;') }}">
                            <a href="{{ route('sobre.index') }}"
                                class="nav-link {{ (Route::current()->getName() === 'sobre.index' ? 'active' :'') }}">
                                <i class="nav-icon fas fa-info"></i>
                                <p>Sobre</p>
                            </a>
                        </li>
                    </ul>
                </nav>

                <!-- /.sidebar-menu -->
            </div>
            <!-- /.sidebar -->
        </aside>

        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">


            @yield('content_principal')


        </div>
        <!-- /.content-wrapper -->
        <footer class="main-footer d-flex justify-content-between align-items-center px-3"
            style="background: #1e1e2d; color: #ffffff; font-size: 0.9rem; border-top: 2px solid #00bcd4;">
            <div>
                <strong>&copy; {{ date('Y') }} <a href="https://adminlte.io"
                        style="color: #00bcd4; text-decoration: none;">Tecno Excelência</a>.</strong>
                Todos os direitos reservados.
            </div>

            <div>
                <span id="datetime"></span>
                <span class="ml-3"><b>Versão</b> 1.1</span>
            </div>
        </footer>

        <script>
        function atualizarDataHora() {
            const agora = new Date();

            // Pega os componentes da data e hora
            const dia = String(agora.getDate()).padStart(2, '0');
            const mes = String(agora.getMonth() + 1).padStart(2, '0');
            const ano = agora.getFullYear();

            const horas = String(agora.getHours()).padStart(2, '0');
            const minutos = String(agora.getMinutes()).padStart(2, '0');

            // Formato: 10/10/2025 • 14:35
            const dataHoraFormatada = `${dia}/${mes}/${ano} • ${horas}:${minutos}`;

            document.getElementById('datetime').textContent = dataHoraFormatada;
        }

        // Atualiza ao carregar e a cada minuto (não precisa ser a cada segundo)
        atualizarDataHora();
        setInterval(atualizarDataHora, 60000);
        </script>



        <!-- Control Sidebar -->
        <aside class="control-sidebar control-sidebar-dark">
            <!-- Control sidebar content goes here -->
        </aside>
        <!-- /.control-sidebar -->
    </div>
    <!-- ./wrapper -->

    <!-- jQuery -->
    <script src="{{asset('plugins/jquery/jquery.min.js')}}"></script>
    <!-- jQuery UI 1.11.4 -->
    <script src="{{asset('plugins/jquery-ui/jquery-ui.min.js')}}"></script>
    <!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
    <script>
    $.widget.bridge('uibutton', $.ui.button)
    </script>
    <!-- Bootstrap 4 -->
    <script src="{{asset('plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
    <!-- ChartJS -->
    <script src="{{asset('plugins/chart.js/Chart.min.js')}}"></script>
    <!-- Sparkline -->
    <script src="{{asset('plugins/sparklines/sparkline.js')}}"></script>
    <!-- JQVMap -->
    <script src="{{asset('plugins/jqvmap/jquery.vmap.min.js')}}"></script>
    <script src="{{asset('plugins/jqvmap/maps/jquery.vmap.usa.js')}}"></script>
    <!-- jQuery Knob Chart -->
    <script src="{{asset('plugins/jquery-knob/jquery.knob.min.js')}}"></script>
    <!-- daterangepicker -->
    <script src="{{asset('plugins/moment/moment.min.js')}}"></script>
    <script src="{{asset('plugins/daterangepicker/daterangepicker.js')}}"></script>
    <!-- Tempusdominus Bootstrap 4 -->
    <script src="{{asset('plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js')}}"></script>
    <!-- Summernote -->
    <script src="{{asset('plugins/summernote/summernote-bs4.min.js')}}"></script>
    <!-- overlayScrollbars -->
    <script src="{{asset('plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js')}}"></script>
    <!-- AdminLTE App -->
    <script src="{{asset('dist/js/adminlte.js')}}"></script>
    <!-- AdminLTE for demo purposes -->
    <script src="{{asset('dist/js/demo.js')}}"></script>
    <!-- AdminLTE dashboard demo (This is only for demo purposes) -->
    <script src="{{asset('dist/js/pages/dashboard.js')}}"></script>
</body>

</html>