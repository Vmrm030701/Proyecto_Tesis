@extends('dashboard')
@section('section')
  @if(Gate::check('DIRECTOR') || Gate::check('SECRETARIA'))
  <div class="row">
    @if($grados->count())
      @foreach($grados as $grado)
        <div class="col-xl-4 col-md-6 col-12">
          @if($grado->idestado==2)
            <div class="small-box bg-gradient-secondary">
              <div class="inner">
                <p>{{Str::upper($grado->nivel)}}</p>
                <h4 style="font-weight: bold">{{Str::upper($grado->grado)}}</h4>
              </div>
              <div class="icon">
                <i class="fas fa-graduation-cap"></i>
              </div>
              <a href="#" class="small-box-footer">{{Str::upper($grado->estado)}} <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          @endif
          @if($grado->idestado==1)
            <div class="small-box bg-gradient-info">
              <div class="inner">
                <p>{{Str::upper($grado->nivel)}}</p>
                <h4 style="font-weight: bold">{{Str::upper($grado->grado)}}</h4>
              </div>
              <div class="icon">
                <i class="fas fa-graduation-cap"></i>
              </div>
              <a href="/dashboard/{{$grado->idgrado}}" class="small-box-footer">{{Str::upper($grado->estado)}} <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          @endif
        </div>
      @endforeach    
    @endif
  </div>
  @endif
@endsection