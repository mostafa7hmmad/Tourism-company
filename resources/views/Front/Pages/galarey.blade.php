@extends('Master.layout')
@section('content')


<div class="cardes_p m-0 p-0">
  <div class="container-fluid" id="3">

          <div class="row justify-content-center align-items-center  pt-5">

         @foreach ($gallarey as $g)
                 <div class="col-sm-6 col-md-4 col-lg-3 mb-3">

                  <div class="card">
                   <a href="{{ route('subgallary',$g->id) }}"><img src="{{ asset('uploades/gallarey/'.$g->img) }}" alt="" class="w-100"></a>
                                <h3 class="card-title fw-bolder text-center mt-3">{{ $g->name }}</h3>

                  </div>
</div>
         @endforeach

          </div>
        </div>


</div>
@stop

