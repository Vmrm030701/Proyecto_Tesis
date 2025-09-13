<?php

use App\Http\Controllers\GradoController;
use App\Http\Controllers\UserController;
use GuzzleHttp\Middleware;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\App;

Route::get('/','UserController@showLogin');

Route::post('login','UserController@login')->name('login');

Route::post('logout','UserController@logout')->name('logout');

Route::get('dashboard','DashboardController@index')->name('dashboard');

Route::get('/dashboard/{idgrado}','DashboardController@grado');

Route::resource('grado','GradoController');

Route::resource('seccion','SeccionController');

Route::resource('alumno','AlumnoController');

Route::resource('curso','CursoController');

Route::resource('capacidad','CapacidadController');

Route::resource('docente','DocenteController');

Route::resource('matricula','MatriculaController');

Route::resource('registro_de_notas','NotaController');

Route::resource('seguridad/usuario','UserController');

Route::resource('seguridad/rol','RoleController');

Route::get('datos','UserController@datos')->name('datos');



Route::post('notas','NotaController@datos')->name('notas.datos');

Route::resource('docente_curso_grado','DocenteCursoGradoController');

Route::resource('capacidad_curso','CapacidadCursoController');

Route::get('/pdf/grados','PdfController@PDFGrados')->name('descargarPdfGrados');

Route::get('/pdf/secciones','PdfController@PDFSecciones')->name('descargarPdfSecciones');

Route::get('/pdf/cursos','PdfController@PDFCursos')->name('descargarPdfCursos');

Route::get('/pdf/capacidades','PdfController@PDFCapacidades')->name('descargarPdfCapacidades');

Route::get('/pdf/docentes','PdfController@PDFDocentes')->name('descargarPdfDocentes');

Route::get('/pdf/alumnos','PdfController@PDFAlumnos')->name('descargarPdfAlumnos');

Route::get('/pdf/asignaciondocentescursosgrado','PdfController@PDFAsignacionDocentesCursosGrado')->name('descargarPdfAsignacionDocentesCursosGrado');

Route::get('/pdf/asignacioncapacidadescursos','PdfController@PDFAsignacionCapacidadesCursos')->name('descargarPdfAsignacionCapacidadesCursos');

Route::get('/pdf/matriculas','PdfController@PdfMatriculas')->name('descargarPdfMatriculas');

Route::get('/pdf/seccionesgrado/{idgrado}','PdfController@PDFSeccionesGrado');

Route::get('/pdf/docentescursosgrado/{idgrado}','PdfController@PDFDocentesCursosGrado');

Route::get('/pdf/listaalumnosgrado/{idgrado}','PdfController@PDFListaAlumnosGrado');

Route::get('/pdf/libretasgrado/{idgrado}','PdfController@PDFLibretasGrado');

Route::get('cancelar_roles', function () {return redirect()->route('rol.index')->with('datos','Acción Cancelada');})->name('cancelar_roles');

Route::get('cancelar_usuarios', function () {return redirect()->route('usuario.index')->with('datos','Acción Cancelada');})->name('cancelar_usuarios');

Route::get('graficas.alumnosporgrado','GraficoController@AlumnoPorGrado')->name('graficos.AlumnoPorGrado');