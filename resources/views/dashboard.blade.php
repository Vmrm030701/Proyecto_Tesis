@extends('layouts.app')

@section('content')
    <body class="hold-transition sidebar-mini layout-fixed">
        <div class="wrapper">

        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand navbar-white navbar-light">
            <!-- Left navbar links -->
            <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
                <a href={{route('dashboard')}} class="nav-link">INICIO</a>
            </li>
            </ul>

            <!-- Right navbar links -->
            <ul class="navbar-nav ml-auto">
            <li class="nav-item">
                <form method="POST" action="{{route('logout')}}">
                    @csrf
                    <button style="background: none; border:none; outline:none;"><i class="fa fa-power-off nav-link" style="font-size: 30px;"></i></button>
                </form>
            </li>
            </ul>
        </nav>
        <!-- /.navbar -->

        <!-- Main Sidebar Container -->
        <aside class="main-sidebar sidebar-dark-primary elevation-4">
            <!-- Brand Logo -->
            <a href="/" class="brand-link" style="background-color: white;">
            <img src="/img/OrionLogotipo.png" alt="AdminLTE Logo" style="width:230px;">
            </a>

            <!-- Sidebar -->
            <div class="sidebar">
            <!-- Sidebar user panel (optional) -->
            <div class="user-panel mt-3 pb-3 mb-3 d-flex">

                <div class="image">
                    <div id="inicial_name" class="img-circle" style="background-color:<?php echo("rgb(".rand(85,186).",".rand(85,186).",".rand(85,186).")") ?>;">
                        {{substr(strtoupper(auth()->user()->name),0,1)}}
                    </div>
                </div>
                <div class="info">
                    <span style="color:#fff;" id="name_dashboard">{{auth()->user()->name}}</span>
                    <div style="color:#fff; font-size:12px;" id="rol_dashboard">ROL</div>
                </div>
            </div>

            <!-- Sidebar Menu -->
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <!-- Add icons to the links using the .nav-icon class
                    with font-awesome or any other icon font library -->
                    @if(Gate::check('DIRECTOR') || Gate::check('SECRETARIA'))
                        <li class="nav-header">CONTROL</li>
                        <li class="nav-item has-treeview">
                            <a href="{{route('grado.index')}}" class="nav-link">
                            <i class="nav-icon fas fa-graduation-cap"></i>
                            <p>
                                GRADOS
                            </p>
                            </a>
                        </li>
                    @endif
                    @if(Gate::check('DIRECTOR') || Gate::check('SECRETARIA'))
                        <li class="nav-item has-treeview">
                            <a href="{{route('seccion.index')}}" class="nav-link">
                            <i class="nav-icon fas fa-puzzle-piece"></i>
                            <p>
                                SECCIONES
                            </p>
                            </a>
                        </li>
                    @endif
                    @if(Gate::check('DIRECTOR') || Gate::check('SECRETARIA'))
                        <li class="nav-item has-treeview">
                            <a href="{{route('curso.index')}}" class="nav-link">
                            <i class="nav-icon fas fa-book"></i>
                            <p>
                                CURSOS
                            </p>
                            </a>
                        </li>
                    @endif
                    @if(Gate::check('DIRECTOR') || Gate::check('SECRETARIA'))
                        <li class="nav-item has-treeview">
                            <a href="{{route('capacidad.index')}}" class="nav-link">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>
                                CAPACIDADES
                            </p>
                            </a>
                        </li>
                    @endif
                    @if(Gate::check('DIRECTOR') || Gate::check('SECRETARIA'))
                        <li class="nav-item has-treeview">
                            <a href="{{route('docente.index')}}" class="nav-link">
                            <i class="nav-icon fas fa-chalkboard-teacher"></i>
                            <p>
                                DOCENTES
                            </p>
                            </a>
                        </li>
                    @endif
                    @if(Gate::check('DIRECTOR') || Gate::check('SECRETARIA'))
                        <li class="nav-item has-treeview">
                            <a href="{{route('alumno.index')}}" class="nav-link">
                            <i class="nav-icon fas fa-user-graduate"></i>
                            <p>
                                ALUMNOS
                            </p>
                            </a>
                        </li>
                    @endif
                    @if(Gate::check('SECRETARIA'))
                        <li class="nav-header">ASIGNACIONES</li>
                        <li class="nav-item">
                            <a href="{{route('docente_curso_grado.index')}}" class="nav-link">
                            <i class="far fa-hand-point-right nav-icon"></i>
                            <p>DOCENTES Y CURSOS</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{route('capacidad_curso.index')}}" class="nav-link">
                            <i class="far fa-hand-point-right nav-icon"></i>
                            <p>CAPACIDADES</p>
                            </a>
                        </li>
                    @endif
                    @if(Gate::check('SECRETARIA') || Gate::check('DOCENTE'))
                        <li class="nav-header">PROCESOS</li>
                        @if(Gate::check('SECRETARIA'))
                            <li class="nav-item">
                                <a href="{{route('matricula.index')}}" class="nav-link">
                                <i class="far fa-hand-point-right nav-icon"></i>
                                <p>
                                    MATRÍCULAS
                                </p>
                                </a>
                            </li>
                        @endif
                        @if(Gate::check('DOCENTE'))
                            <li class="nav-item">
                                <a href="{{route('registro_de_notas.index')}}" class="nav-link">
                                <i class="far fa-hand-point-right nav-icon"></i>
                                <p>
                                    NOTAS
                                </p>
                                </a>
                            </li>
                        @endif
                    @endif
                    @if(Gate::check('DIRECTOR'))
                        <li class="nav-header">REPORTES</li>
                        <li class="nav-item has-treeview">
                            <a href="{{route('graficos.AlumnoPorGrado')}}" class="nav-link">
                            <i class="nav-icon fa fa-bar-chart"></i>
                            <p>GRÁFICOS</p>
                            </a>
                        </li>
                    @endif
                    @if(Gate::check('ADMINISTRADOR'))
                        <li class="nav-header">SEGURIDAD </li>
                        <li class="nav-item has-treeview">
                            <a href="{{route('usuario.index')}}" class="nav-link">
                            <i class="nav-icon fas fa-user"></i>
                            <p>USUARIOS</p>
                            </a>
                        </li>
                        <li class="nav-item has-treeview">
                            <a href="{{route('rol.index')}}" class="nav-link">
                            <i class="nav-icon fas fa-lock"></i>
                            <p>ROLES</p>
                            </a>
                        </li>
                    @endif
                </ul>
            </nav>
            <!-- /.sidebar-menu -->
            </div>
            <!-- /.sidebar -->
        </aside>

        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <!-- /.content-header -->

            <!-- Main content -->
            <section class="content" style="padding: 0px;">
                <div class="container-fluid" style="padding: 40px;">
                    @yield('section')
                </div>
            </section>
            <!-- /.content -->
        </div>
        <!-- /.content-wrapper -->
        <footer class="main-footer">
            <strong>SISTEMA DE GESTION ACADEMICA</strong>
            <div class="float-right d-none d-sm-inline-block">
            <b>ORION BEN CARSON</b>
            </div>
        </footer>
        </div>
    </body>
    <script>
    $.ajax({
        type : 'GET',
        url : "/datos",
        success : function(data){
            var name_dashboard='{{auth()->user()->name}}';
            for (let z = 0; z < data[2].length; z++)
            {
                for (let i = 0; i < data[0].length; i++)
                {
                    if(data[2][z].role_id==3 && data[2][z].name==name_dashboard && data[2][z].name==data[0][i].dni)
                    {
                        $('#name_dashboard').text(data[0][i].apellidos);
                        $('#inicial_name').text(data[0][i].apellidos.charAt(0));
                    }
                }
                if(data[2][z].name==name_dashboard)
                {
                    $('#rol_dashboard').text(data[2][z].name_rol);
                }
            }
        },
    });
    </script>
@endsection
