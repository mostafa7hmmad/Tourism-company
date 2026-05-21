
@extends('Master.layout')

@section('content')




<div class="d-flex justify-content-center align-items-center mt-5 mb-5">
    <div class="container">
        <div id="3"></div>
        <div class="text-center mb-5">
            <h2 class="h222" id="2">Select Your itinerary</h2>
            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Quibusdam nostrum officia, illo, eligendi quam sed repudiandae numquam accusamus laboriosam aut, dicta quidem error voluptate! Hic ad culpa veniam ratione repellendus?</p>
                </div>
                <div id="1"></div>

                <div class="div">
 <!--                   <form action="{{ route('Booking-us') }}" method="post">-->
 <!--                   @csrf-->
 <!--                     <label for="fname">Name*</label>-->
 <!--                     <input type="text" id="name" name="name" placeholder="enter Your name.." required>-->
 <!--                     <label for="lname">Email*</label>-->
 <!--                     <input type="email" id="email" name="email" placeholder="enter Your email.." required>-->
 <!--                     <label for="lname">Phone*</label>-->
 <!--                     <input type="text" id="phone" name="phone" placeholder="enter Your mobile number.." required>-->
 <!-- Other form fields -->

 <!--   <label for="cat">Tour Packages*</label>-->
 <!--   <select id="cat" name="Packages" required onchange="updateCatPrice()">-->
 <!--       @foreach ($packages as $cat)-->
 <!--           <option value="{{ $cat->name }}" data-price="{{ $cat->price }}$">{{ $cat->name }}</option>-->
 <!--       @endforeach-->
 <!--   </select>-->
 <!--   <label for="fname">Price*</label>-->
 <!--   <input type="text" id="cat_price" name="cat_price" readonly>-->
 <!--                     <label for="country">From*</label>-->
 <!--                     <select id="country" name="country" required>-->
 <!--                       <option value="Australia">Australia</option>-->
 <!--                                                               <option value="Singapore">Singapore</option>-->
 <!--                                                               <option value="America">America</option>-->
 <!--                                                               <option value="London">London</option>-->
 <!--                                                               <option value="UK">UK</option>-->
 <!--                                                               <option value="Canada">Canada</option>-->
 <!--                                                               <option value="other">other</option>-->
 <!--                     </select>-->


 <!--                     <div class="gender">-->
 <!--                       <div class="row">-->
 <!--                           <div class="col-sm">-->
 <!--                               <label for="">Adults*</label>-->
 <!--                               <select id="country" name="Adults" required>-->
 <!--                                   <option value="01">01</option>-->
 <!--                                                               <option value="02">02</option>-->
 <!--                                                               <option value="03">03</option>-->
 <!--                                                               <option value="04">04</option>-->
 <!--                                                               <option value="05">05</option>-->
 <!--                                                               <option value="06">06</option>-->
 <!--                                                               <option value="07">07</option>-->
 <!--                                                               <option value="08">08</option>-->
 <!--                                                               <option value="09">09</option>-->
 <!--                                                               <option value="10">10</option>-->
 <!--                                 </select>-->
 <!--                           </div>-->
 <!--                           <div class="col-sm">-->
 <!--                               <label for="">Children*</label>-->
 <!--                               <select id="country" name="child" required>-->
 <!--                                                                <option value="0">0</option>-->
 <!--                                                                <option value="01">01</option>-->
 <!--                                                               <option value="02">02</option>-->
 <!--                                                               <option value="03">03</option>-->
 <!--                                                               <option value="04">04</option>-->
 <!--                                                               <option value="05">05</option>-->
 <!--                                                               <option value="06">06</option>-->

 <!--                                 </select>-->
 <!--                           </div>-->
 <!--                       </div>-->
 <!--                     </div>-->
 <!--                     <div class="Date">-->
 <!--                       <div class="row">-->
 <!--                           <div class="col-sm">-->
 <!--                               <label for="">Arrival date*</label>-->
 <!--                               <input type="date" name="Arrival" required>-->
 <!--                           </div>-->
 <!--                           <div class="col-sm">-->
 <!--                               <label for="">Departure date*</label>-->
 <!--                               <input type="date" name="Departure" required>-->
 <!--                           </div>-->
 <!--                       </div>-->
 <!--                     </div>-->
 <!--                     <div class="text-center bb mt-3"><button  class="button button-contactForm btn_1 fw-bold">Book Now</button></div>-->
 <!--                   </form>-->
<form action="{{ route('Booking-us') }}" method="post">
    @csrf
    <label for="fname">Name*</label>
    <input type="text" id="name" name="name" placeholder="Enter your name..." required>

    <label for="lname">Email*</label>
    <input type="email" id="email" name="email" placeholder="Enter your email..." required>

    <label for="lname">Phone*</label>
    <input type="text" id="phone" name="phone" placeholder="Enter your mobile number..." required>

    <!-- Other form fields -->

    <label for="cat">Tour Packages*</label>
    <select id="cat" name="Packages" required onchange="updateCatPrice()">
        @foreach ($packages as $cat)
            <option value="{{ $cat->name }}" data-price="{{ $cat->price }}">{{ $cat->name }}</option>
        @endforeach
    </select>

    <label for="adults">Adults*</label>
    <select id="adults" name="Adults" required onchange="updateCatPrice()">
        <option value="01">01</option>
        <option value="02">02</option>
        <option value="03">03</option>
        <option value="04">04</option>
        <option value="05">05</option>
        <option value="06">06</option>
        <option value="07">07</option>
        <option value="08">08</option>
        <option value="09">09</option>
        <option value="10">10</option>
    </select>

    <label for="fname">Price*</label>
    <input type="text" id="cat_price" name="cat_price" readonly>

    <label for="country">From*</label>
    <select id="country" name="country" required>
        <option value="Australia">Australia</option>
        <option value="Singapore">Singapore</option>
        <option value="America">America</option>
        <option value="London">London</option>
        <option value="UK">UK</option>
        <option value="Canada">Canada</option>
        <option value="other">Other</option>
    </select>

    <div class="gender">
        <div class="row">
            <div class="col-sm">
                <label for="">Children*</label>
                <select id="children" name="child" required>
                    <option value="0">0</option>
                    <option value="01">01</option>
                    <option value="02">02</option>
                    <option value="03">03</option>
                    <option value="04">04</option>
                    <option value="05">05</option>
                    <option value="06">06</option>
                </select>
            </div>
        </div>
    </div>

    <div class="Date">
        <div class="row">
            <div class="col-sm">
                <label for="">Arrival date*</label>
                <input type="date" name="Arrival" required>
            </div>
            <div class="col-sm">
                <label for="">Departure date*</label>
                <input type="date" name="Departure" required>
            </div>
        </div>
    </div>

    <div class="text-center bb mt-3">
        <button class="button button-contactForm btn_1 fw-bold">Book Now</button>
    </div>
</form>

<script>
    function updateCatPrice() {
        var catSelect = document.getElementById("cat");
        var selectedOption = catSelect.options[catSelect.selectedIndex];
        var price = parseFloat(selectedOption.getAttribute("data-price"));
        
        var adultsSelect = document.getElementById("adults");
        var adults = parseInt(adultsSelect.value);

        if (!isNaN(price) && !isNaN(adults)) {
            var totalPrice = (price * adults).toFixed(2); // Multiply price by the number of adults
            var partialPrice = (totalPrice * 0.25).toFixed(2); // Calculate 25%
            var message = "Pay 25% Now and Pay the rest Later!";
            document.getElementById("cat_price").value = "Total price $" + totalPrice + " / $" + partialPrice + " - " + message;
        } else {
            document.getElementById("cat_price").value = ""; // Clear if no valid price or adults selected
        }
    }
</script>


                  </div>
    </div>

</div>




@stop
