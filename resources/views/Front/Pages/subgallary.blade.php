@extends('Master.layout')
@section('content')


<div class="cardes_p m-0 p-0">
  <div class="container-fluid" id="3">

          <div class="row justify-content-center align-items-center  pt-5">

         @foreach ($subgallary as $g)
                 <div class="col-sm-6 col-md-4 col-lg-3 mb-3">

                  <div class="card">
                   <img src="{{ asset('uploades/gallarey/photo/'.$g->img) }}" alt="" class="">
                                <h3 class="card-title fw-bolder text-center mt-3">{{ $g->name }}</h3>

                  </div>
</div>
         @endforeach

          </div>
        </div>
  <div class="container-fluid" id="3">

          <div class="row justify-content-center align-items-center  pt-5">

         @foreach ($subgvideo as $g)
                 <div class="col-sm-6 col-md-4 col-lg-3 mb-3">

                  <div class="card">
                   <td><video width="320" height="240" controls>
  <source src="{{ asset('uploades/gallarey/photo/'.$g->vid)}}" type="video/mp4">
</video></td><h3 class="card-title fw-bolder text-center mt-3">{{ $g->name }}</h3>

                  </div>
</div>
         @endforeach

          </div>
        </div>


</div>
@stop

