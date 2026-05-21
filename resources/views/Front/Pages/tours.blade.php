
@extends('Master.layout')

@section('content')

<div class="mt-5 mb-3" id="6"><h2 class="h2"><i class="fa-brands fa-telegram fa-lg me-2 ms-2" style="color: #081b3f;"></i>Select Your Tour</h2>
</div>




<div class="container">


    <div class="col">
<table class="table table-striped table-hover">
<thead>
<tr>
<td>Tour Name</td>
<td>Price</td>
<td>Day</td>
<td></td>
</tr>
</thead>
<tbody>
@foreach ($tours as $t)


  <tr>

    <td>{{ $t->name }}</td>
    <td>{{ $t->price }}$</td>
    <td>{{ $t->day }}</td>

       <td class="text-end"><a href="{{ route('details-us',$t->id) }}#c_1"><button class="btn btn btn-sm ">View Tour</button></a></td>
  </tr>
@endforeach
</tbody>


</table>

</div>
</div>

@stop

