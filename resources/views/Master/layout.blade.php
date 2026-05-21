<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="stylesheet" href="{{ asset('style_data/style.css') }}">
<link rel="stylesheet" href="{{ asset('style_data/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('style_data/tabless.css') }}">
    <link rel="stylesheet" href="{{ asset('upfooter.css') }}">
    <link rel="stylesheet" href="{{ asset('style_data/upbook.css') }}">
    <link rel="stylesheet" href="{{ asset('style_data/style_contactt.css') }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Dosis&family=EB+Garamond&family=Mr+Dafoe&family=Noto+Serif+JP&family=Playfair+Display:wght@600&family=Roboto+Mono:wght@500&family=Roboto:ital,wght@0,100;0,300;1,100;1,300&display=swap"
        rel="stylesheet">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Merriweather:ital,wght@0,300;0,400;0,700;0,900;1,300;1,400;1,700;1,900&display=swap" rel="stylesheet">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Frank+Ruhl+Libre&family=Slabo+27px&display=swap" rel="stylesheet">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Slabo+27px&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css2/all.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==') }}" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <link rel="stylesheet" href="{{ asset('css2/bootstrap.min.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poetsen+One&display=swap" rel="stylesheet">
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
    <title>EgyptTourGuiders</title>
</head>
<body>

<style>
    .navbar a {
         /*font-size: 18px; */
         padding: 5px 25px; 
    }
</style>

    <div class="private_nav">

    <div class="navbar" style="position:fixed; background:white; width:100%;">
 <div class="logo"><img style="width:100px;" src="{{ asset('uploades/nav/Logo For Web-02.png') }}"></div>
        <nav>
            <a href="{{ route('home-us') }}#1">Home</a>
            <a href="{{ route('client-us') }}#2">Booking</a>
            <a href="{{ route('tours-us') }}#6">Tour Packages</a>
            <a href="{{ route('photos-us') }}#3">Gallery</a>
            <a href="{{ route('contact-us') }}#4">Contact</a>
            <a href="{{ route('about-us') }}#5">About</a>

        </nav>

                    <div class="col-md d-flex justify-content-end">
                          <a href="{{url('https://www.facebook.com/profile.php?id=61566029804542&mibextid=ZbWKwL')}}"> <span class=""><i class="fa-brands fa-facebook fa-lg"></i></span></a>
            <a href="https://wa.me/201552243952"><span class=""><i class="fa-brands fa-whatsapp fa-lg"></i></i></span></a>
            <a href="https://www.instagram.com/egypt_tours_guiders/profilecard/?igsh=OXFra3BkZ3BkMXE3"><span class=""><i class="fa-brands fa-instagram fa-lg"></i></span></a>
            <a href=""><span class=""><i class="fa-brands fa-tiktok fa-lg"></i></span></a>
				</div>
    </div>

    <div class="header-text">
        <div class="text-content">
<h3><img style="width:300px;" src="{{ asset('uploades/nav/Logo-for-web-2.png') }}"></h3>
            <h1>New adventure!</span></h1>
        <p> Plan Your Journy through the wonders of Ancient Egypt with Egypt Tours Guiders</p>
        <a href="{{ route('tours-us') }}#6">Book Now</a>
        </div>
    </div>

    <ul class="slides">
        <li><span></span></li>
        <li><span></span></li>
        <li><span></span></li>
        <li><span></span></li>
        <li><span></span></li>
        <li><span></span></li>
        <li><span></span></li>


    </ul>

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
				    				    				     <div class="logo"><img style="width:100px;" src="https://egypttoursguiders.com/uploades/nav/Logo-for-web-2.png"></div>
				    				<div class="col-sm-6 col-md-4 col-lg-3">

                        <h2 class="footer-heading fw-bold" style="font-size: 30px;">About Us</h2>
                        <ul class="list-unstyled">

                            <li>Egypt Tour Guiders is the first and only Tour company in Egypt that provides such services, operated by expertise, academic and profisional tour guides.</i>
                          </ul>

                    </div>

					

                    <div class="col-sm-6 col-md-4 col-lg-3">
                        <h2 class="footer-heading fw-bold" style="font-size: 30px;">Tour Packages</h2>
                        <ul class="list-unstyled">

                        @foreach ($cats as $c)
                            <a href="{{ route('details-us',$c->id) }}#c_1"><li class="">{{$c->name}}</li></a>
                        @endforeach



            </ul>

				</div>
                    <div class="col-sm-6 col-md-4 col-lg-3">
                        <h2 class="footer-heading fw-bold" style="font-size: 30px;">Tour Packages</h2>
                        <ul class="list-unstyled">
                 @foreach ($cats_2 as $s)

<a href="{{ route('details-us',$s->id) }}#c_1"><li class="">{{$s->name  }}</li></a>
                 @endforeach


            </ul>


				</div>
									<div class="col-sm-6 col-md-4 col-lg-3">
                        <h2 class="footer-heading fw-bold" style="font-size: 30px;">Contact Info</h2>
                        <ul class="list-unstyled">
                            <li class="fw-bold mb-2"><a href="#" class="py-1 d-block text-decoration-none"><span class="ion-ios-checkmark-circle-outline mr-2"></span><i class="fa-solid fa-location-dot me-2"></i>{{ $master->loca }}
                                </a></li>
                            <li class="fw-bold mb-2"><a href="#" class="py-1 d-block text-decoration-none"><span class="ion-ios-checkmark-circle-outline mr-2"></span><i class="fa-solid fa-envelope me-2"></i>{{ $master->mail }}</a></li>
                            <li><a href="https://wa.me/201552243952" class="py-1 d-block text-decoration-none"><span class="ion-ios-checkmark-circle-outline mr-2"></span><i class="fa-solid fa-phone"></i> <span class=" me-2">+{{ $master->phone }}</span></a></li>
                          </ul>
                                                    <a href="{{url('https://www.facebook.com/profile.php?id=61566029804542&mibextid=ZbWKwL')}}"> <span class="mb-3 span me-1 p-2"><i class="fa-brands fa-facebook fa-lg"></i></span></a>
            <a href="https://wa.me/201552243952"><span class="mb-3 span me-1 p-2"><i class="fa-brands fa-whatsapp fa-lg"></i></i></span></a>
            <a href="https://www.instagram.com/egypt_tours_guiders/profilecard/?igsh=OXFra3BkZ3BkMXE3"><span class="mb-3 span me-1 p-2"><i class="fa-brands fa-instagram fa-lg"></i></span></a>
            <a href=""><span class="mb-3 span p-2"><i class="fa-brands fa-tiktok fa-lg"></i></span></a>
                    </div>

			</div>
            </div>

		</footer>





        <script src="{{ asset('js2/all.min.js') }}"> </script>
        <script src="{{ asset('js2/bootstrap.bundle.min.js') }}"></script>
</body>

</html>

