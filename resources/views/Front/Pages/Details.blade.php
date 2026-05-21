@extends('Master.layout')

@section('content')

<div id="c_1"></div>
<div class="mt-5 mb-3"><h2 class="h2"><i class="fa-brands fa-telegram fa-lg me-2 ms-2" style="color: #081b3f;"></i>View Your Details</h2>
</div>
<div class="container">


    <div class="col">
<table class="table table-striped table-hover">

@foreach ($details as $d)

  <tr>
    <td style="font-size:20px;">Duration</td>
    <td>{{ $d->Duration }}</td>
  </tr>
  <tr>
    <td style="font-size:20px;">Tour Location</td>
    <td>{{ $d->Location }}</td>
  </tr>
  <tr>
    <td style="font-size:20px;">Pickup & Drop Off</td>
    <td>{{ $d->Pickup }}</td>
  </tr>
  <tr>
    <td style="font-size:20px;">Tour Type</td>
    <td>{{ $d->Type }}</td>

  </tr>
@endforeach
</table>

    </div>
</div>

<div class="container mt-5 mb-5">
    <div class="accordion" id="accordionPanelsStayOpenExample">
  <div class="accordion-item">
    <h2 class="accordion-header" id="panelsStayOpen-headingOne">
   <h3 style="background: #e9ecef;padding:0.95rem">Day Tour with Egypt Guiders</h3>
    </h2>
    <div id="panelsStayOpen-collapseOne" class="accordion-collapse collapse show" aria-labelledby="panelsStayOpen-headingOne">
      <div class="accordion-body">
      <span>{{ $d->description }}</span>
      </div>
    </div>
  </div>
  <div class="accordion-item">
    <h2 class="accordion-header" id="panelsStayOpen-headingTwo">
           <h3 style="background: #e9ecef;padding:0.95rem">Inclusion&Exclusion</h3>
             

    </h2>
    
      <div class="accordion-body">
<div class="row">
    <div class="col-sm">
<ul class="list-unstyled">
    <li><i class="fa-solid fa-check fa-lg" style="color: #0ce430;"></i>{{ $d->inc_1 }}</li>
    <li><i class="fa-solid fa-check fa-lg" style="color: #0ce430;"></i>{{ $d->inc_2 }}</li>
    <li><i class="fa-solid fa-check fa-lg" style="color: #0ce430;"></i>{{ $d->inc_3 }}</li>
    <li><i class="fa-solid fa-check fa-lg" style="color: #0ce430;"></i>{{ $d->inc_4 }}</li>
    <li><i class="fa-solid fa-check fa-lg" style="color: #0ce430;"></i>{{ $d->inc_5 }}</li>
    <li><i class="fa-solid fa-check fa-lg" style="color: #0ce430;"></i>{{ $d->inc_6 }}</li>
    <li><i class="fa-solid fa-check fa-lg" style="color: #0ce430;"></i>{{ $d->inc_7 }}</li>
    <li><i class="fa-solid fa-check fa-lg" style="color: #0ce430;"></i>{{ $d->inc_8 }}</li>
    <li><i class="fa-solid fa-check fa-lg" style="color: #0ce430;"></i>{{ $d->inc_9 }}</li>

</ul>
</div>
<div class="col-sm">
<ul class="list-unstyled">
    <li><i class="fa-solid fa-xmark fa-lg" style="color: red;"></i>{{ $d->exc_1 }}</li>
    <li><i class="fa-solid fa-xmark fa-lg" style="color: red;"></i>{{ $d->exc_2 }}</li>
    <li><i class="fa-solid fa-xmark fa-lg" style="color: red;"></i>{{ $d->exc_3 }}</li>
    <li><i class="fa-solid fa-xmark fa-lg" style="color: red;"></i>{{ $d->exc_4 }}</li>
    <li><i class="fa-solid fa-xmark fa-lg" style="color: red;"></i>{{ $d->exc_5 }}</li>


</ul>
</div>
</div>


            </div>
    </div>
  </div>
  

</div>
</div>

<div class="bt mb-5">
<div class="container d-flex justify-content-center ">
    <div class="row">
        <div class="box">
        <a href="{{ route('client-us') }}#3"><button class="glow-on-hover" type="button">Book Now</button></a>
        </div>
    </div>
</div>


</div>

@stop


