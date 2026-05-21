@extends('Master.layout')
@section('content')






<div class="d-flex justify-content-center align-items-center mt-5 mb-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="h222">Select Your itinerary</h2>
            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Quibusdam nostrum officia, illo, eligendi quam sed repudiandae numquam accusamus laboriosam aut, dicta quidem error voluptate! Hic ad culpa veniam ratione repellendus?</p>
                </div>
                <div class="div">
                    <form action="{{ route('index.book.update') }}" method="post">
                    @csrf
                                        <input class="form-control" type="hidden" name="id" value="{{ $clients_data->id }}">
                      <label for="fname">Name*</label>
                      <input type="text" id="name" name="name" placeholder="enter Your name.." value="{{ $clients_data->name }}">
                      <label for="lname">Email*</label>
                      <input type="email" id="email" name="email" placeholder="enter Your email.." value="{{ $clients_data->email }}">
                      <label for="lname">Phone*</label>
                      <input type="text" id="phone" name="phone" placeholder="enter Your mobile number.." value="{{ $clients_data->phone }}">

                      <label for="country">From*</label>
                      <select id="country" name="country">
                      <option value="{{ $clients_data->country }}">{{ $clients_data->country }}</option>
                        <option value="Australia">Australia</option>
                                                                <option value="Singapore">Singapore</option>
                                                                <option value="America">America</option>
                                                                <option value="London">London</option>
                                                                <option value="UK">UK</option>
                                                                <option value="Canada">Canada</option>
                                                                <option value="other">other</option>
                      </select>


<label for="cat">Tour Packages*</label>
    <select id="cat" name="Packages" required onchange="updateCatPrice()">
                      <option value="{{ $clients_data->Packages }}">{{ $clients_data->Packages }}</option>
        @foreach ($packages as $p)
            <option value="{{ $p->name }}" data-price="{{ $p->price }}$">{{ $p->name }}</option>
        @endforeach
    </select>
    <label for="fname">Price*</label>
    <input type="text" id="cat_price" name="cat_price" readonly value="{{$clients_data->cat_price  }}">

                      <div class="gender">
                        <div class="row">
                            <div class="col-sm">
                            <label for="country" class="mt-3">Adults*</label>
   <input type="text" id="Adults" name="Adults"  value="{{ $clients_data->Adults }}">
                            </div>
                            <div class="col-sm">

                    <label for="country" class="mt-3">Children*</label>
   <input type="text" id="child" name="child"  value="{{ $clients_data->child }}">

                            </div>
                        </div>
                      </div>

                      <div class="Date">
                        <div class="row">
                            <div class="col-sm">
                       <label for="country" class="mt-3">Arrival date*</label>
                                <input type="date" name="Arrival" value="{{ $clients_data->Arrival }}">
                            </div>
                            <div class="col-sm">
<label for="country" class="mt-3">Departure date*</label>
                                <input type="date" name="Departure" value="{{ $clients_data->Departure }}">
                            </div>
                        </div>
                      </div>
                      <div class="text-center bb mt-3"><button  class="button button-contactForm btn_1 fw-bold">Book Now</button></div>
                    </form>

                  </div>
    </div>

</div>
<script>
function updateCatPrice() {
    var catSelect = document.getElementById('cat');
    var selectedOption = catSelect.options[catSelect.selectedIndex];
    var price = selectedOption.getAttribute('data-price');

    document.getElementById('cat_price').value = price;
}
</script>
@endsection
