
@extends('Master.layout')

@section('content')

<div class="mt-5 mb-3"><h2 class="h2"><i class="fa-brands fa-telegram fa-lg me-2 ms-2" style="color: #081b3f;"></i>View Your Details</h2>
</div>
<div class="container">


    <div class="col">
<table class="table table-striped table-hover">

  <tr>
    <td style="font-size:20px;">Your name</td>
    <td>{{ $client_data->name }}</td>
       <td class="text-end"><a href="{{ route('index.book.edit',$client_data->id) }}"><button class="btn btn-danger btn-sm ">Edit</button></a></td>
  </tr>
  <tr>
    <td style="font-size:20px;">Your price</td>
    <td>{{ $client_data->cat_price }}</td>
       <td class="text-end"><a href="{{ route('index.book.edit',$client_data->id) }}"><button class="btn btn-danger btn-sm ">Edit</button></a></td>
  </tr>
  <tr>
        <td style="font-size:20px;">Your Email</td>
    <td>{{ $client_data->email }}</td>
 <td class="text-end"><a href="{{ route('index.book.edit',$client_data->id) }}"><button class="btn btn-danger btn-sm ">Edit</button></a></td>

  </tr>
  <tr>

    <td style="font-size:20px;">Your Packages</td>
    <td>{{ $client_data->Packages }}</td>
 <td class="text-end"><a href="{{ route('index.book.edit',$client_data->id) }}"><button class="btn btn-danger btn-sm ">Edit</button></a></td>
  </tr>
  <tr>
    <td style="font-size:20px;">Your mobile number</td>
    <td>{{ $client_data->phone }}</td>
   <td class="text-end"><a href="{{ route('index.book.edit',$client_data->id) }}"><button class="btn btn-danger btn-sm ">Edit</button></a></td>

  </tr>
  <tr>
        <td style="font-size:20px;">Arrival</td>
    <td>{{ $client_data->Arrival }}</td>
    <td class="text-end"><a href="{{ route('index.book.edit',$client_data->id) }}"><button class="btn btn-danger btn-sm ">Edit</button></a></td>

  </tr>
  <tr>
           <td style="font-size:20px;">Departure</td>
    <td>{{ $client_data->Departure }}</td>
    <td class="text-end"><a href="{{ route('index.book.edit',$client_data->id) }}"><button class="btn btn-danger btn-sm ">Edit</button></a></td>

  </tr>
  <tr>

    <td style="font-size:20px;">Adults</td>
    <td>{{ $client_data->Adults }}</td>
  <td class="text-end"><a href="{{ route('index.book.edit',$client_data->id) }}"><button class="btn btn-danger btn-sm ">Edit</button></a></td>
  </tr>
  <tr>

    <td style="font-size:20px;">Child</td>
    <td>{{ $client_data->child }}</td>
    <td class="text-end"><a href="{{ route('index.book.edit',$client_data->id) }}"><button class="btn btn-danger btn-sm ">Edit</button></a></td>


  </tr>
  <tr>
    <td style="font-size:20px;">Your Country</td>
    <td>{{ $client_data->country }}</td>
   <td class="text-end"><a href="{{ route('index.book.edit',$client_data->id) }}"><button class="btn btn-danger btn-sm ">Edit</button></a></td>
  </tr>

</table>
                      <div class="text-center bb mt-5 mb-5"><a href="https://wa.me/201552243952"><button  class="button button-contactForm btn_1 fw-bold">Pay</button></a></div>
    </div>
</div>



@endsection

