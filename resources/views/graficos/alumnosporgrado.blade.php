@extends('dashboard')
@section('section')
  <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>

    <div class="container-fluid">

          <div class="row border">
            <div id="piechart_3d" class="col-6 d-flex border" style="height:50vh" ></div>
            <div id="columnchart_values" class="col-6 d-flex border" style="height:50vh"></div>
            <div id="curve_chart" class="col-6 d-flex border" style="height:50vh"></div>
            <div id="piechart_3d_1" class="col-6 d-flex border" style="height:50vh"></div>
            <div id="columnchart_values3" class="col-6 d-flex border" style="height:50vh"></div>
            <div id="columnchart_values4" class="col-6 d-flex border" style="height:50vh"></div>
            <div id="columnchart_values5" class="col-6 d-flex border" style="height:50vh"></div>
            <div id="barchart_values1" class="col-6 d-flex border" style="height:50vh"></div>
            <div id="barchart_values2" class="col-6 d-flex border" style="height:50vh"></div>
            <div id="barchart_values3" class="col-6 d-flex border" style="height:50vh"></div>
            <div id="columnchart_values7" class="col-6 d-flex border" style="height:50vh"></div>
          </div>


    </div>

            <script type="text/javascript">
                  google.charts.load("current", {packages:['corechart']});
                  google.charts.setOnLoadCallback(drawChart);
                  function drawChart() {
                  var data = google.visualization.arrayToDataTable([['GRADO','ALUMNOS POR GRADO'],
                    @foreach($alumno as $a)
                      ['{{$a->grado}}',{{$a->CANTIDAD}}],
                    @endforeach
                  ]);

                  var view = new google.visualization.DataView(data);
                  view.setColumns([0, 1,
                                  { calc: "stringify",
                                    sourceColumn: 1,
                                    type: "string",
                                    role: "annotation" }
                                ]);

                  var options = {
                    title: "ALUMNOS POR GRADO - BARRAS",
                    width: 600,
                    height: 400,
                    bar: {groupWidth: "95%"},
                    legend: { position: "none" },
                  };
                  var chart = new google.visualization.ColumnChart(document.getElementById("columnchart_values"));
                  chart.draw(view, options);
                }
            </script>

            <script type="text/javascript">


              google.charts.load('current', {'packages':['corechart']});
              google.charts.setOnLoadCallback(drawChart);

              function drawChart() {
                var data = google.visualization.arrayToDataTable([['GRADO','ALUMNOS POR GRADO'],
                      @foreach($alumno as $a)
                        ['{{$a->grado}}',{{$a->CANTIDAD}}],
                      @endforeach
                  ]);
                var options = {
                  title: 'ALUMNOS POR GRADO - CIRCULAR',
                  is3D: true,
                };
                var chart = new google.visualization.PieChart(document.getElementById('piechart_3d'));
                chart.draw(data, options);
              }
            </script>

            <script type="text/javascript">

              google.charts.load('current', {'packages':['corechart']});
              google.charts.setOnLoadCallback(drawChart);

              function drawChart() {
                var data = google.visualization.arrayToDataTable([['AÑO','ALUMNOS POR AÑO'],
                      @foreach($alumnoAño as $año)
                        ['{{$año->AÑO}}',{{$año->CANTIDAD}}],
                      @endforeach
                  ]);
                var options = {
                  title: 'ALUMNOS MATRICULADAS POR AÑO - CIRCULAR',
                  is3D: true,
                };
                var chart = new google.visualization.PieChart(document.getElementById('piechart_3d_1'));
                chart.draw(data, options);
              }
            </script>

            <script type="text/javascript">
              google.charts.load('current', {'packages':['corechart']});
              google.charts.setOnLoadCallback(drawChart);

              function drawChart() {
                var data = google.visualization.arrayToDataTable([
                  ['AÑO', 'ALUMNOS'],
                  @foreach($alumnoAño as $año)
                    ['{{$año->AÑO}}',{{$año->CANTIDAD}}],
                  @endforeach
                ]);

                var options = {
                  title: 'ALUMNOS MATRICULADAS POR AÑO - LINEAL',
                  curveType: 'function',
                  legend: { position: 'bottom' }
                };

                var chart = new google.visualization.LineChart(document.getElementById('curve_chart'));

                chart.draw(data, options);
              }
            </script>



            <script type="text/javascript">
                  google.charts.load("current", {packages:['corechart']});
                  google.charts.setOnLoadCallback(drawChart);
                  function drawChart() {
                  var data = google.visualization.arrayToDataTable([['DOCENTE','DOCENTE POR CURSO'],
                    @foreach($DocenteCurso as $a)
                      ['{{$a->APELLIDOS}}',{{$a->CANTIDAD}}],
                    @endforeach
                  ]);

                  var view = new google.visualization.DataView(data);
                  view.setColumns([0, 1,
                                  { calc: "stringify",
                                    sourceColumn: 1,
                                    type: "string",
                                    role: "annotation" }
                                ]);

                  var options = {
                    title: "DOCENTE POR CURSO - GRADO",
                    width: 600,
                    height: 400,
                    bar: {groupWidth: "95%"},
                    legend: { position: "none" },
                  };
                  var chart = new google.visualization.ColumnChart(document.getElementById("columnchart_values7"));
                  chart.draw(view, options);
                }
            </script>

            <script type="text/javascript">
                    google.charts.load("current", {packages:['corechart']});
                    google.charts.setOnLoadCallback(drawChart);
                    function drawChart() {
                    var data = google.visualization.arrayToDataTable([['DEPARTAMENTO','ALUMNOS POR DEPARTAMENTO'],
                      @foreach($alumnoDepartamentoV as $a)
                        ['{{$a->DEPARTAMENTO}}',{{$a->CANTIDAD}}],
                      @endforeach
                    ]);

                    var view = new google.visualization.DataView(data);
                    view.setColumns([0, 1,
                                    { calc: "stringify",
                                      sourceColumn: 1,
                                      type: "string",
                                      role: "annotation" }
                                  ]);

                    var options = {
                      title: "ALUMNOS POR DEPARTAMENTO DE VIVIENDA",
                      width: 600,
                      height: 400,
                      bar: {groupWidth: "95%"},
                      legend: { position: "none" },
                    };
                    var chart = new google.visualization.BarChart(document.getElementById("barchart_values1"));
                    chart.draw(view, options);
                  }
            </script>

            <script type="text/javascript">
                    google.charts.load("current", {packages:['corechart']});
                    google.charts.setOnLoadCallback(drawChart);
                    function drawChart() {
                    var data = google.visualization.arrayToDataTable([['PROVINCIA','ALUMNOS POR PROVINCIA'],
                      @foreach($alumnoProvinciaV as $a)
                        ['{{$a->PROVINCIA}}',{{$a->CANTIDAD}}],
                      @endforeach
                    ]);

                    var view = new google.visualization.DataView(data);
                    view.setColumns([0, 1,
                                    { calc: "stringify",
                                      sourceColumn: 1,
                                      type: "string",
                                      role: "annotation" }
                                  ]);

                    var options = {
                      title: "ALUMNOS POR PROVINCIA DE VIVIENDA",
                      width: 600,
                      height: 400,
                      bar: {groupWidth: "95%"},
                      legend: { position: "none" },
                    };
                    var chart = new google.visualization.BarChart(document.getElementById("barchart_values2"));
                    chart.draw(view, options);
                  }
            </script>

            <script type="text/javascript">
                    google.charts.load("current", {packages:['corechart']});
                    google.charts.setOnLoadCallback(drawChart);
                    function drawChart() {
                    var data = google.visualization.arrayToDataTable([['DISTRITO','ALUMNOS POR DISTRITO'],
                      @foreach($alumnoDistritoV as $a)
                        ['{{$a->DISTRITO}}',{{$a->CANTIDAD}}],
                      @endforeach
                    ]);

                    var view = new google.visualization.DataView(data);
                    view.setColumns([0, 1,
                                    { calc: "stringify",
                                      sourceColumn: 1,
                                      type: "string",
                                      role: "annotation" }
                                  ]);

                    var options = {
                      title: "ALUMNOS POR DISTRITO DE VIVIENDA",
                      width: 600,
                      height: 400,
                      bar: {groupWidth: "95%"},
                      legend: { position: "none" },
                    };
                    var chart = new google.visualization.BarChart(document.getElementById("barchart_values3"));
                    chart.draw(view, options);
                  }
            </script>

            <script type="text/javascript">
                    google.charts.load("current", {packages:['corechart']});
                    google.charts.setOnLoadCallback(drawChart);
                    function drawChart() {
                    var data = google.visualization.arrayToDataTable([['PAIS','ALUMNOS POR PAIS'],
                      @foreach($alumnoPais as $a)
                        ['{{$a->PAIS}}',{{$a->CANTIDAD}}],
                      @endforeach
                    ]);

                    var view = new google.visualization.DataView(data);
                    view.setColumns([0, 1,
                                    { calc: "stringify",
                                      sourceColumn: 1,
                                      type: "string",
                                      role: "annotation" }
                                  ]);

                    var options = {
                      title: "ALUMNOS POR PAÍS DE PROCEDENCIA",
                      width: 600,
                      height: 400,
                      bar: {groupWidth: "95%"},
                      legend: { position: "none" },
                    };
                    var chart = new google.visualization.ColumnChart(document.getElementById("columnchart_values3"));
                    chart.draw(view, options);
                  }
            </script>

            <script type="text/javascript">
                    google.charts.load("current", {packages:['corechart']});
                    google.charts.setOnLoadCallback(drawChart);
                    function drawChart() {
                    var data = google.visualization.arrayToDataTable([['ESTADO','ALUMNOS POR ESTADO'],
                      @foreach($alumnoEstado as $a)
                        ['{{$a->ESTADO}}',{{$a->CANTIDAD}}],
                      @endforeach
                    ]);

                    var view = new google.visualization.DataView(data);
                    view.setColumns([0, 1,
                                    { calc: "stringify",
                                      sourceColumn: 1,
                                      type: "string",
                                      role: "annotation" }
                                  ]);

                    var options = {
                      title: ALUMNOS POR ESTADO DE PROCEDENCIA",
                      width: 600,
                      height: 400,
                      bar: {groupWidth: "95%"},
                      legend: { position: "none" },
                    };
                    var chart = new google.visualization.ColumnChart(document.getElementById("columnchart_values4"));
                    chart.draw(view, options);
                  }
            </script>

            <script type="text/javascript">
                    google.charts.load("current", {packages:['corechart']});
                    google.charts.setOnLoadCallback(drawChart);
                    function drawChart() {
                    var data = google.visualization.arrayToDataTable([['CIUDAD','ALUMNOS POR CIUDAD'],
                      @foreach($alumnoCiudad as $a)
                        ['{{$a->CIUDAD}}',{{$a->CANTIDAD}}],
                      @endforeach
                    ]);

                    var view = new google.visualization.DataView(data);
                    view.setColumns([0, 1,
                                    { calc: "stringify",
                                      sourceColumn: 1,
                                      type: "string",
                                      role: "annotation" }
                                  ]);

                    var options = {
                      title: "ALUMNOS POR CIUDAD DE PROCEDENCIA",
                      width: 600,
                      height: 400,
                      bar: {groupWidth: "95%"},
                      legend: { position: "none" },
                    };
                    var chart = new google.visualization.ColumnChart(document.getElementById("columnchart_values5"));
                    chart.draw(view, options);
                  }
            </script>

@endsection
