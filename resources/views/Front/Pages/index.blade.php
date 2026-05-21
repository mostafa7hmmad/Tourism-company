
@extends('Master.layout')

@section('content')

    <div class="overviwe  text-center">
        <div class="container">
<div class="row">

            <div class="box">
                <h1 class="fw-bold mb-5 ">Welcome To <span class="fw-normal">Egypt Tours Guiders</span></h1>
   <p>
Egypt Tours Guiders is a travel agency established in 2018 in Egypt is a relatively new player in the tourism industry.
                    Founded with the aim of providing exceptional travel experiences and services to both domestic and international travelers,
                    the agency has quickly made its mark in the Egyptian travel market.
                       With a team of experienced travel professionals and a deep understanding of the local tourism landscape,
                        the agency has been able to offer a wide range of travel packages and services tailored to the diverse needs and preferences of its clients.
                        Whether its organizing individual trips, group excursions, corporate travel, or special events, the agency strives to deliver memorable and hassle-free experiences.
</p>
  </div>
</div>

</div>
</div>

        </div>
    </div>







    <div class="info">
<div class="back-lay"></div>
        <div class="container-fluid">

            <div class="row">
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="box">
                        <div class="img"><span><i class="fa-solid fa-building-columns fa-2xl"></i></span></div>
                        <h4 class=" mt-2">ACCOMMODATION</h4>
                        <p class=" text-center">5* Accommodation in different hotels will meet your expectations.
                        </p>
                    </div>
                </div>
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="box">
                        <div class="img"><span><i class="fa-solid fa-plane-up fa-2xl"></i></span></div>
                        <h4 class="mt-2">TRANSPORTATION</h4>
                        <p class="text-center">2024 Transportaions provided with shades and A.C & Demostic flights with Egypt Airs best airline in Egypt


                        </p>
                    </div>
                </div>
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="box">
                        <div class="img"><span><i class="fa-solid fa-users fa-2xl"></i></span></div>
                        <h4 class="mt-2">SEASONED AGENTS</h4>
                        <p class=" text-center">Egypt tours Guiders recives tour group every year especially in new year vacation
                        </p>
                    </div>
                </div>
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="box">
                        <div class="img"><span><i class="fa-solid fa-star fa-2xl"></i></span></div>
                        <h4 class=" mb-2">
                            EASY TRIP PLANNING</h4>
                        <p class=" text-center">with Egypt Tour Guiders you will create your trip yourself besides, you choose your tour guide according to what matches your needs


                        </p>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>


    <div class="choose-us">
        <div class="container-fluid text-start ">
            <div class="row">
                <div class="col-lg-6">
                    <h1 class="ms-5 mb-4 fw-bold">
                        Why We’re the Best
                    </h1>
                    <h6 class="ms-5">Egypt Tours Guider is the only tour company in Egypt that hire academic tour guides, with the knowledge and the experience needed to fulfill your expectations</h6>
                           <h6 class="mt-4 ms-5"><i class="fa-solid fa-bed me-3"></i> hotels: 5* to 7*</h6>
                           <h6 class="mt-4 ms-5"><i class="fa-solid fa-wifi me-3"></i> wifi: Available</h6>
                           <h6 class="mt-4 ms-5"><i class="fa-solid fa-car me-3"></i></i>Car Parking: Available
                           </h6>
                           <h6 class="mt-4 ms-5"><i class="fa-solid fa-plane-departure me-3"></i></i>flights: Demostic flights</h6>
                           <h6 class="mt-4 ms-5"><i class="fa-solid fa-utensils me-3"></i></i>Resturants: tranditional and international</h6>

                </div>
                <div class="col-lg-6">

<!--<div>  <img src="{{ asset('photos/6.jpg') }}" alt="" class="" style="height:525px"></div>-->
                </div>
            </div>
        </div>
    </div>

        <div class=" cardes pt-5 mt-5 mb-5 " id="1">
            <div class="container-fluid">
                <div class="last mb-5">
                    <h2 class="fw-bold ">Cairo day Tours</h2>
                    <p class=" p">Egypt tour guiders understands your concerne about planning a tour to Egypt, the company team provides supports before, through and after booking your package. choose your package and feel free to ask about adjustments to meet your expectations. book your day tour in Cairo and enjoy the best experience ever!</p>
                    <div class="row justify-content-center align-items-center mt-5 pt-5">

@foreach ($cats as $c)
    <div class="col-sm-6 col-md-4 col-lg-3 mb-3">
                          <div class="box">
                            <div class="card">
                                <img src="{{ asset('uploades/cats/'.$c->img) }}" alt="" class="">
                                <h3 class="card-title fw-bolder text-center mt-3">{{ $c->name }}</h3>
                                <div class="card-body text-center">
                                    <h4>{{ $c->price }}<span class="sup">$</span> </h4>
                                     <a href="{{ route('details-us',$c->id) }}#c_1" class="btn main-butn  text-decoration-none">Book Now</a>
                                </div>


                            </div>
                    </div>

                        </div>
@endforeach




                         </div>
                    </div>

        </div>

        </div>

    <div
      id="carouselExampleSlidesOnly"
      class="carousel slide"
      data-bs-ride="carousel"
    >
      <div class="carousel-inner">
        <div class="carousel-item active" data-bs-interval="2500">
          <img
            src="{{ asset('uploades/nav/11.png') }}"
            class="d-block w-100 carousel-size-index-image"
            alt="..."
            data-bs-interval="1000"
          />
        </div>
        <div class="carousel-item" data-bs-interval="2500">
          <img
            src="{{ asset('uploades/nav/111.png') }}"
            class="d-block w-100  carousel-size-index-image"
            alt="..."
            data-bs-interval="1000"
          />
        </div>
        <div class="carousel-item" data-bs-interval="2000">
          <img
            src="{{ asset('uploades/nav/33.png') }}"
            class="d-block w-100 carousel-size-index-image"
            alt="..."
          />
        </div>
      </div>
    </div>

        <div class=" cardes pt-5 mt-5">
            <div class="container-fluid">
                <div class="last mb-5">
                    <h2 class="fw-bold ">Most selected tour <span class="fw-normal">Packages</span></h2>
                    <p class=" p">Booking one of the most selected tour packages and let Egypt Tours Guiders team help you adjust the itinerary to fit your available dates.</p>
                    </div>
                    <div class="row justify-content-center align-items-center">




                        @foreach ($cats_2 as $s)
                        <div class="col-sm-6 col-md-4 col-lg-3">
                          <div class="box">
                            <div class="card">
                                <img src="{{ asset('uploades/cats/'.$s->img) }}" alt="" class="">
                                <h3 class="card-title fw-bolder text-center  mt-3">{{ $s->name }}</h3>
                                <div class="card-body text-center">
                                    <h4>{{ $s->price }}<span class="sup">$</span> </h4>
                                       <a href="{{ route('details-us',$s->id) }}#c_1" class="btn main-butn  text-decoration-none">Book Now</a>
                                </div>


                            </div>
                    </div>

                        </div>
@endforeach




                         </div>
        </div>

        </div>


                </div>
            </div>
            </div>
        </div>
    <div class="container d-flex justify-content-center align-items-center  mt-5">
        
<div class="row" style="
    width: 800px;

    
    ;
"><div class="accordion accordion-flush" id="accordionFlushExample">
  <div class="accordion-item" ">
    <h2 class="accordion-header" id="flush-headingOne">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne" style="background: #f9fafb;
    font-weight: bold;">
<i class="fa-solid fa-circle-question me-2"></i>Is Egypt Save To Travel ?
      </button>
    </h2>
    <div id="flush-collapseOne" class="accordion-collapse collapse" aria-labelledby="flush-headingOne" data-bs-parent="#accordionFlushExample">
      <div class="accordion-body" style="font-weight:bold">
Egypt is a safe country to visit with a notable low crime rate, tourist attractions are well secured and there is no common negative attitude towards foreigners, with some sensible precautions and preparations you will feel at home and as safe as you’ll ever be.
      </div>
    </div>
  </div>
  <div class="accordion-item">
    <h2 class="accordion-header" id="flush-headingTwo">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo" aria-expanded="false" aria-controls="flush-collapseTwo" style="background: #f9fafb;
    font-weight: bold;">
<i class="fa-solid fa-circle-question me-2"></i>What is The Best Time To Visit Egypt?
      </button>
    </h2>
    <div id="flush-collapseTwo" class="accordion-collapse collapse" aria-labelledby="flush-headingTwo" data-bs-parent="#accordionFlushExample">
      <div class="accordion-body" style="font-weight:bold">
     The best time to visit Egypt is in autumn (September – November) and spring (February – April). The weather is relatively cold from December to January, except in the south, where winter is very mild. Sometimes summer should be avoided for climatic reasons. Cairo is hot and attractive in most of June through August, and most residents spend their holidays during this period, if possible. Upper Egypt and even the Red Sea coast can be uncomfortably hot during the summer.</div>
    </div>
  </div>
  <div class="accordion-item">
    <h2 class="accordion-header" id="flush-headingThree">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseThree" aria-expanded="false" aria-controls="flush-collapseThree" style="background: #f9fafb;
    font-weight: bold;">
       <i class="fa-solid fa-circle-question me-2"></i> What Are The Best Things To do in Egypt?
      </button>
    </h2>
    <div id="flush-collapseThree" class="accordion-collapse collapse" aria-labelledby="flush-headingThree" data-bs-parent="#accordionFlushExample">
      <div class="accordion-body" style="font-weight:bold">
       There are a lot of things to do for a foreign traveler in Egypt. Apart from visiting and seeing ancient Egyptian temples and ancient artifacts in ancient Egypt, there is also plenty to see inside each city. In fact, every city in Egypt has its own charm of the things you see through its history, culture, activities, and people who are often different from their nature from people from other parts of Egypt. Cairo, for example, has a lot to do and see. Besides ancient Egyptian history, there is the history of the Romans, Greeks, Byzantine Empire, Islamic Empire, Ottomans and finally the modern history of Egypt.
      </div>
    </div>
  </div>
  <div class="accordion-item">
    <h2 class="accordion-header" id="flush-headingfour">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapsefour" aria-expanded="false" aria-controls="flush-collapsefour" style="background: #f9fafb;
    font-weight: bold;">
       <i class="fa-solid fa-circle-question me-2"></i> What To Take When Traveling To Egypt?
      </button>
    </h2>
    <div id="flush-collapsefour" class="accordion-collapse collapse" aria-labelledby="flush-headingfour" data-bs-parent="#accordionFlushExample">
      <div class="accordion-body" style="font-weight:bold">
You can buy most things in Egypt but there are some things that you should bring with you if you want, such as sunscreen, a full hat to protect your face from the sun, a lock for your luggage and any medications you take except for course banned drugs. Egyptian pharmacies are very good, but the drug may be subject to names unknown to you. A pair of comfortable walking shoes is indispensable for wandering the ancient Egyptian archaeological sites. Do not forget that the most important thing to bring with you is the camera in order to take memorable pictures. Good luck and we hope you enjoy your trip and have a great time.      </div>
    </div>
  </div>
    <div class="accordion-item">
    <h2 class="accordion-header" id="flush-headingfiv">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapsefiv" aria-expanded="false" aria-controls="flush-collapsefiv" style="background: #f9fafb;
    font-weight: bold;">
        <i class="fa-solid fa-circle-question me-2"></i>Is Egypt is Save For Women To Travel Alone?
      </button>
    </h2>
    <div id="flush-collapsefiv" class="accordion-collapse collapse" aria-labelledby="flush-headingfiv" data-bs-parent="#accordionFlushExample">
      <div class="accordion-body" style="font-weight:bold">
Many women travel alone to Egypt and find that they are safe. The tourism and military police are always close to all tourist places, and the Egyptians themselves are generally safe and trying to protect individual travelers. On the whole, Egypt is safer for individual travelers in more places like Greece, Italy or Spain. Please make sure to take the same precautions you would take anywhere else and do not tend to walk in the deserted areas alone: ​​take a taxi to your residence! You may receive some invitations, all of which are innocent, that doesn’t accept any of these from strangers.
      </div>
    </div>
  </div>
    <div class="accordion-item">
    <h2 class="accordion-header" id="flush-heading6">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse6" aria-expanded="false" aria-controls="flush-collapse6" style="background: #f9fafb;
    font-weight: bold;">
<i class="fa-solid fa-circle-question me-2"></i>How To Get a Visa To Egypt?
      </button>
    </h2>
    <div id="flush-collapse6" class="accordion-collapse collapse" aria-labelledby="flush-heading6" data-bs-parent="#accordionFlushExample">
      <div class="accordion-body" style="font-weight:bold">
Visitors to Egypt must obtain a visa from one of the Egyptian diplomatic missions or apply and pay online for one month's visa to Egypt through Egypt E-Visa Portal. A valid Passport with 6 months validity beyond your travel schedule is a must, for visitors from Australia, Canada, Croatia, European Union, Georgia, Japan, New Zealand, Norway, Macedonia, Republic of Korea, Russian Federation, Serbia, Ukraine, United Kingdom, and the United States can purchase a one month visa upon arrival.
      </div>
    </div>
  </div>
</div>
</div>



    </div>


<div class="different_da mt-5 pt-5 d-flex justify-content-center align-items-center">
    <div class="container">
<div class="row">

</div>
    </div>
</div>

@stop
