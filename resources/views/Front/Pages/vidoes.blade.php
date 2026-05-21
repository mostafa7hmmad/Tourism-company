@extends('Master.layout')
@section('content')


<div class="cardes_p m-0 p-0">
  <div class="container-fluid" id="3">

          <div class="row justify-content-center align-items-center  pt-5">

         @foreach ($vidoes as $g)
                 <div class="col-sm-6 col-md-4 col-lg-3 mb-3">

                  <div class="card">
                   <video width="360" height="240" controls controlsList="nodownload">
  <source src="{{ asset('uploades/videos/'.$g->vidoe) }}" type="video/mp4">
</video></div>
</div>
         @endforeach

          </div>
        </div>


</div>
@stop

