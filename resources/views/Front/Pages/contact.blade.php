
@extends('Master.layout')

@section('content')




      <section class="contact-w3ls " id="4">
        <div class="container mt-5">
            <div class="box text-center">
                <h2 class="fw-bold mb-5">Contact<span class="fw-normal ms-3">Us</span></h2>
                <p class="text-50">A travel agency is a private retailer or public service that provides travel and tourism related services to the public on behalf of suppliers such as activities.          </p>

            </div>
            <div class="con-top mt-5 pt-5">
            <div class="row">
                <div class="col-lg-6 col-md-12 col-sm-12 contact-w3-agile2" data-aos="flip-left">
                    <div class="contact-agileits">
                        <h4>Get In Touch</h4>
                        <form action="{{ route('service-us') }}" method="post">
                        @csrf
                            <div class="control-group form-group">
                                <div class="controls">
                                    <label class="contact-p1 pb-4">Full Name:</label>
                                    <input type="text" class="form-control" name="name" id="name" Placeholder=" " required="">
                                    <p class="help-block"></p>
                                </div>
                            </div>
                            <div class="control-group form-group">
                                <div class="controls">
                                    <label class="contact-p1 pb-4">Phone Number:</label>
                                    <input type="text" class="form-control" name="phone" id="phone" Placeholder=" " required="">
                                    <p class="help-block"></p>
                                </div>
                            </div>
                            <div class="control-group form-group">
                                <div class="controls">
                                    <label class="contact-p1 pb-4">Email Address:</label>
                                    <input type="email" class="form-control" name="email" id="email" Placeholder=" " required="">
                                    <p class="help-block"></p>
                                </div>
                            </div>
                            <div id="success"></div>
                            <button type="submit" class="btn btn-primary">Send</button>
                        </form>
                                    @if (Session::has('message'))
<script>
swal("Message","{{ Session::get('message') }}",'success')
</script>
            @endif

                    </div>
                </div>

                <div class="col-lg-6 col-md-12 col-sm-12 contact-w3-agile2 ps-5 mt-5" data-aos="flip-left">
                    <div class="contact-agileits">
                        <h4>Contact With Us</h4>
                        <div class="controls">
                            <label class="contact-p1 control_2">Phone :<span class="ms-3">+2001060625244</span></label>


                        </div>
                        <div class="controls">
                            <label class="contact-p1 control_2 ">Email :<span class="ms-4">hammadahmed744@gmail.com</span></label>



                        </div>
                        <div class="controls">
                            <label class="contact-p1 control_2">Address :<span class="ms-3">6th of October, Giza, Egypt</span></label>

                            <p class="help-block"></p>

                        </div>
                        <div class="icons mb-5 pt-3 ms-5">

        <div class="col-md ms-5">

            <a class="lin" href="{{url('https://www.facebook.com/profile.php?id=61562051912189&mibextid=kFxxJD')}}"> <span class=""><i class="fa-brands fa-facebook-f me-2"></i></span></a>
            <a href="" class="lin"><span class="  "><i class="fa-brands fa-twitter me-2"></i></span></a>
            <a href="" class="lin"><span class="  "><i class="fa-brands fa-google-plus-g me-2"></i></span></a>
            <a href="" class="lin"><span class="  "><i class="fa-brands fa-tiktok "></i></span></a>
				</div>

                         </div>
                    </div>

                </div>
            </div>


            </div>
        </div>
    </section>
    <div class="w3l-map mt-5">
        <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d10446319.224363243!2d-101.53641366492933!3d40.52127641868563!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sen!2sin!4v1509778660321" style="border:0" allowfullscreen=""></iframe>
    </div>
@stop

