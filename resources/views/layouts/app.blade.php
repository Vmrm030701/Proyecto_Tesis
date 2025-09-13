<!DOCTYPE html>
<html lang="en">
	<head>
		<title>SISTEMA DE MATRÍCULAS</title>
		<meta charset="UTF-8">
		{{--Font Awesome--}}
		<link rel="stylesheet" href="{{asset('plugins/fontawesome-free/css/all.min.css')}}">
		{{--Bootstrap--}}
		<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
		<link rel="stylesheet" href="{{asset('plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css')}}">
		{{--Overlay Scrollbars--}}
		<link rel="stylesheet" href="{{asset('plugins/overlayScrollbars/css/OverlayScrollbars.min.css')}}">
		{{--AdminLTE--}}
		<link rel="stylesheet" href="{{asset('css/adminlte.min.css')}}">
		{{--Data Tables--}}
		<link rel="stylesheet" href="/plugins/datatables-bs4/css/dataTables.bootstrap4.css">
		{{--Date Picker--}}
		<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/css/bootstrap-datepicker.css" rel="stylesheet"/>
		{{--Responsive Data Tables--}}
		<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.2.5/css/responsive.dataTables.css"/>
		{{--Bootstrap Select--}}
		<link rel="stylesheet" href="{{asset('css/bootstrap-select.min.css')}}">
		{{--Estilo Personalizado--}}
		<link rel="stylesheet" href="{{asset('css/estilos.css')}}">
		{{--Google Fonts--}}
		<link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
		{{--Jquery--}}
		<script src="{{asset('plugins/jquery/jquery.min.js')}}"></script>
	</head>
	<body style="z-index: 0;">
		@yield('content')
		{{--Font Awesome--}}
		<script src="https://kit.fontawesome.com/8aa296ee95.js" crossorigin="anonymous"></script>
		{{--Bootstrap--}}
		<script src="{{asset('plugins/bootstrap/js/bootstrap.min.js')}}"></script>
		{{--AdminLTE--}}
		<script src="{{asset('js/adminlte.js')}}"></script>
		{{--Data Tables--}}
		<script src="/plugins/datatables/jquery.dataTables.js"></script>
		<script src="/plugins/datatables-bs4/js/dataTables.bootstrap4.js"></script>
		{{--Date Picker--}}
		<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/js/bootstrap-datepicker.js"></script>
		{{--Responsive Data Tables--}}
		<script type="text/javascript" src="https://cdn.datatables.net/responsive/2.2.5/js/dataTables.responsive.js"></script>
		{{--Script Personalizado--}}
		<script src="{{asset('js/demo.js')}}"></script>
		{{--Bootstrap Select--}}
		<script src="{{asset('js/bootstrap-select.min.js')}}"></script>
	</body>
</html>
