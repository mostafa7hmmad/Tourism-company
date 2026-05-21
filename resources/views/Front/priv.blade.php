<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Dosis&family=EB+Garamond&family=Mr+Dafoe&family=Noto+Serif+JP&family=Playfair+Display:wght@600&family=Roboto+Mono:wght@500&family=Roboto:ital,wght@0,100;0,300;1,100;1,300&display=swap"
        rel="stylesheet">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Frank+Ruhl+Libre&family=Slabo+27px&display=swap" rel="stylesheet">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Slabo+27px&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css2/all.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==') }}" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <link rel="stylesheet" href="{{ asset('css2/bootstrap.min.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Dosis&family=EB+Garamond&family=Mr+Dafoe&family=Noto+Serif+JP&family=Playfair+Display:wght@600&family=Roboto:ital,wght@0,100;0,300;1,100;1,300&display=swap"
        rel="stylesheet">

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artificial intelligence</title>
</head>
<body>
<div class="uppernav pt-2 pb-2 d-flex justify-content-center align-items-center ">

        <div class="container-fluid ">

            <div class="row text-light ms-5">
                <div class="col-sm ms-3 mb-2 mt-2">
                   <a href=""> <span class="mb-3 span me-1 ms-4"><i class="fa-brands fa-facebook-f "></i></span></a>
                    <a href=""><span class="mb-3 span me-1"><i class="fa-brands fa-twitter"></i></span></a>
                    <a href=""><span class="mb-3 span me-1"><i class="fa-brands fa-google-plus-g"></i></span></a>
                    <a href=""><span class="mb-3 span"><i class="fa-brands fa-linkedin" scrf="#"></i></span></a>
                </div>
                <div class="col-sm text-sm-end  ms-3 mt-2 ms-5">
                    <i class="fa-solid fa-phone"></i> <span class=" me-2">+201060625244</span>

                </div>
                <div  class="col-sm mt-2 "><i class="fa-solid fa-location-dot me-2"></i><span class="">6th of October, Giza, Egypt</span></div>
            </div>
        </div>

    </div>


    <nav class="navbar navbar-expand-lg ">
        <div class="container-fluid">

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#main"
                aria-controls="main" aria-expanded="false" aria-label="Toggle navigation">
                <i class="fa-solid fa-chart-simple"></i>
            </button>
            <div class="collapse navbar-collapse  " id="main">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">

                    <li class="nav-item  ">
                        <a class="nav-link active p-lg-3 p-2 " aria-current="page" href="{{ route('home-us') }}">Home</a>
                    </li>
                    <li class="nav-item ">
                        <a class="nav-link active p-lg-3 p-2 " aria-current="page" href="{{ route('client-us') }}">Booking</a>
                    </li>
                    <li class="nav-item ">
                        <a class="nav-link active p-lg-3 p-2 " aria-current="page" href="{{ route('photos-us') }}">Gallery</a>
                    </li>
                    <li class="nav-item ">
                        <a class="nav-link active p-lg-3 p-2 " aria-current="page" href="{{ route('contact-us') }}">Contact</a>
                    </li>
                    <li class="nav-item me-5 ">
                        <a class="nav-link active p-lg-3 p-2" aria-current="page" href="#">About</a>
                    </li>

            </div>
        </div>

    </nav>


    <div id="carouselExampleDark" class="carousel carousel-dark slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
          <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
          <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="1" aria-label="Slide 2"></button>
          <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner">
                            <div class="overlay">

                </div>
          <div class="carousel-item active" data-bs-interval="10000">
            <img src="{{ asset('uploades/nav/'.$master->img1) }}" class="d-block w-100" alt="...">
            <div class="carousel-caption  ">
                <h1 class="mb-2">Plan Your Dream Vacation youself</h1>
				<p> Egypt Tours guider allows to plan your tour in Egypt yourself, your journy to discover Egypt will start the moment your use us</p>

             </div>
          </div>
          <div class="carousel-item" data-bs-interval="2000">
            <img src="{{ asset('uploades/nav/'.$master->img2) }}" class="d-block w-100" alt="...">
            <div class="carousel-caption ">
                <h1>Find Travel Perfection</h1>
                <p>Are you seeking Perfection! you are at the right place, will help you enjoy the perfect tour Ever in EGYPT.</p>
            </div>
          </div>
          <div class="carousel-item">
            <img src="{{ asset('uploades/nav/'.$master->img3) }}" class="d-block w-100" alt="...">
            <div class="carousel-caption ">

              <h1>Safe Way To Travel</h1>
              <p>Safety comes first! this is out symbol, you can join us feeling protected, safe and supported.</p>
            </div>
          </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Next</span>
        </button>
      </div>


@yield('content')


		<footer class="footer-06">
			<div class="container">
				<div class="row align-items-center align-items-stretch mb-5">
					<div class="col-md-4 py-4 py-md-5 aside-stretch d-flex align-items-center">
						<div class="w-100 ">
							<span class="subheading">Subscribe to our</span>
							<h3 class="heading-section">Newsletter</h3>
						</div>
					</div>
					<div class="col-md-8 py-4 py-md-5 d-flex align-items-center pl-md-5 aside-stretch-right">

						<form action="{{ route('news-us') }}" method="post" class="subscribe-form w-100">
                        @csrf
              <div class="form-group d-flex">
                <input type="email" class="form-control rounded-left" placeholder="Enter email address" name="email" required>
                <button type="submit" class="form-control submit"><span>Submit</span></button>
              </div>
            </form>

            @if (Session::has('message'))
<script>
swal("Message","{{ Session::get('message') }}",'success')
</script>
            @endif

					</div>
				</div>
				<div class="row">
					<div class="col-lg mb-md-0 mb-4">
                        <h2 class="footer-heading fw-bold mb-5" style="font-size: 30px;">Contact Info</h2>
                        <ul class="list-unstyled">
                            <li class="fw-bold mb-2"><a href="#" class="py-1 d-block text-decoration-none"><span class="ion-ios-checkmark-circle-outline mr-2"></span><i class="fa-solid fa-location-dot me-2"></i>{{ $master->loca }}
                                </a></li>
                            <li class="fw-bold mb-2"><a href="#" class="py-1 d-block text-decoration-none"><span class="ion-ios-checkmark-circle-outline mr-2"></span><i class="fa-solid fa-envelope me-2"></i>{{ $master->mail }}</a></li>
                            <li><a href="#" class="py-1 d-block text-decoration-none"><span class="ion-ios-checkmark-circle-outline mr-2"></span><i class="fa-solid fa-phone"></i> <span class=" me-2">+{{ $master->phone }}</span></a></li>
                          </ul>
                    </div>

                    <div class="col-lg mb-md-0 mb-4">
                        <h2 class="footer-heading fw-bold mb-5" style="font-size: 30px;">About Us</h2>
                        <ul class="list-unstyled">
              <li class="">{{ $master->p_1 }}</li>

            </ul>
            <a href=""> <span class="mb-3 span me-1 p-2"><i class="fa-brands fa-facebook-f "></i></span></a>
            <a href=""><span class="mb-3 span me-1 p-2"><i class="fa-brands fa-twitter"></i></span></a>
            <a href=""><span class="mb-3 span me-1 p-2"><i class="fa-brands fa-google-plus-g"></i></span></a>
            <a href=""><span class="mb-3 span p-2"><i class="fa-brands fa-linkedin" scrf="#"></i></span></a>
				</div>
                    <div class="col-lg mb-md-0 mb-4">
                        <h2 class="footer-heading fw-bold mb-5" style="font-size: 30px;">Latest News</h2>
                        <ul class="list-unstyled">
              <li class="">{{ $master->p_2 }}</li>

            </ul>


				</div>
			</div>
            </div>
		</footer>


        <script src="{{ asset('js2/all.min.js') }}"> </script>
        <script src="{{ asset('js2/bootstrap.bundle.min.js') }}"></script>
</body>

</html>
