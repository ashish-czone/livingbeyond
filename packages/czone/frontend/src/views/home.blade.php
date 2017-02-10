@extends('frontend::layouts.default')
@section('slider')
<?php echo view("frontend::elements.slider"); ?>
@endsection
@section('content')




    <section id="about">
        <div class="container">

            <div class="section-heading scrollpoint sp-effect3">
                <h1>How it works</h1>
                <div class="divider"></div>
                <p>Living Beyond Page</p>
            </div>

            <div class="row">
                <div class="col-md-3 col-sm-3 col-xs-6">
                    <div class="about-item scrollpoint sp-effect2">
                        <i class="fa fa-download fa-2x"></i>
                        <h3>Easy setup</h3>
                        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore.</p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-3 col-xs-6" >
                    <div class="about-item scrollpoint sp-effect5">
                        <i class="fa fa-mobile fa-2x"></i>
                        <h3>On-the-go</h3>
                        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore.</p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-3 col-xs-6" >
                    <div class="about-item scrollpoint sp-effect5">
                        <i class="fa fa-users fa-2x"></i>
                        <h3>Social connect</h3>
                        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore.</p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-3 col-xs-6" >
                    <div class="about-item scrollpoint sp-effect1">
                        <i class="fa fa-sliders fa-2x"></i>
                        <h3>Dedicated support</h3>
                        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="features">
        <div class="container">
            <div class="section-heading scrollpoint sp-effect3">
                <h1>Features</h1>
                <div class="divider"></div>
                <p>Learn more about this feature packed App</p>
            </div>
            <div class="row">
                <div class="col-md-4 col-sm-4 scrollpoint sp-effect1">
                    <div class="media text-right feature">
                        <a class="pull-right" href="#">
                            <i class="fa fa-cogs fa-2x"></i>
                        </a>
                        <div class="media-body">
                            <h3 class="media-heading">User Settings</h3>
                            Lorem ipsum dolor sit amet.
                        </div>
                    </div>
                    <div class="media text-right feature">
                        <a class="pull-right" href="#">
                            <i class="fa fa-envelope fa-2x"></i>
                        </a>
                        <div class="media-body">
                            <h3 class="media-heading">Messages Inbox</h3>
                            Lorem ipsum dolor sit amet.
                        </div>
                    </div>
                    <div class="media text-right feature">
                        <a class="pull-right" href="#">
                            <i class="fa fa-users fa-2x"></i>
                        </a>
                        <div class="media-body">
                            <h3 class="media-heading">Friends List</h3>
                            Lorem ipsum dolor sit amet.
                        </div>
                    </div>
                    <div class="media text-right feature">
                        <a class="pull-right" href="#">
                            <i class="fa fa-comments fa-2x"></i>
                        </a>
                        <div class="media-body">
                            <h3 class="media-heading">Live Chat Messages</h3>
                            Lorem ipsum dolor sit amet.
                        </div>
                    </div>
                    <div class="media text-right feature">
                        <a class="pull-right" href="#">
                            <i class="fa fa-calendar fa-2x"></i>
                        </a>
                        <div class="media-body">
                            <h3 class="media-heading">Calendar / Planner</h3>
                            Lorem ipsum dolor sit amet.
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-4" >
                    <img src="<?php echo asset('frontend/images/freeze/iphone-freeze.png') ?>" class="img-responsive scrollpoint sp-effect5" alt="">
                </div>
                <div class="col-md-4 col-sm-4 scrollpoint sp-effect2">
                    <div class="media feature">
                        <a class="pull-left" href="#">
                            <i class="fa fa-map-marker fa-2x"></i>
                        </a>
                        <div class="media-body">
                            <h3 class="media-heading">My Places</h3>
                            Lorem ipsum dolor sit amet.
                        </div>
                    </div>
                    <div class="media feature">
                        <a class="pull-left" href="#">
                            <i class="fa fa-film fa-2x"></i>
                        </a>
                        <div class="media-body">
                            <h3 class="media-heading">Media Player™</h3>
                            Lorem ipsum dolor sit amet.
                        </div>
                    </div>
                    <div class="media feature">
                        <a class="pull-left" href="#">
                            <i class="fa fa-compass fa-2x"></i>
                        </a>
                        <div class="media-body">
                            <h3 class="media-heading">Intuitive Statistics</h3>
                            Lorem ipsum dolor sit amet.
                        </div>
                    </div>
                    <div class="media feature">
                        <a class="pull-left" href="#">
                            <i class="fa fa-picture-o fa-2x"></i>
                        </a>
                        <div class="media-body">
                            <h3 class="media-heading">Weather on-the-go</h3>
                            Lorem ipsum dolor sit amet.
                        </div>
                    </div>
                    <div class="media active feature">
                        <a class="pull-left" href="#">
                            <i class="fa fa-plus fa-2x"></i>
                        </a>
                        <div class="media-body">
                            <h3 class="media-heading">And much more!</h3>
                            Lorem ipsum dolor sit amet.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="reviews">
        <div class="container">
            <div class="section-heading inverse scrollpoint sp-effect3">
                <h1>Reviews</h1>
                <div class="divider"></div>
                <p>Read What's The People Are Saying About Us</p>
            </div>
            <div class="row">
                <div class="col-md-10 col-md-push-1 scrollpoint sp-effect3">
                    <div class="review-filtering">
                        <div class="review">
                            <div class="row">
                                <div class="col-md-2">
                                    <div class="review-person">
                                        <img src="http://api.randomuser.me/portraits/women/94.jpg" alt="" class="img-responsive">
                                    </div>
                                </div>
                                <div class="col-md-10">
                                    <div class="review-comment">
                                        <h3>“I love Oleose, I highly rfreezemmend it, Everyone Try It Now”</h3>
                                        <p>
                                            - Krin Fox
                                                <span>
                                                    <i class="fa fa-star fa-lg"></i>
                                                    <i class="fa fa-star fa-lg"></i>
                                                    <i class="fa fa-star fa-lg"></i>
                                                    <i class="fa fa-star fa-lg"></i>
                                                    <i class="fa fa-star-o fa-lg"></i>
                                                </span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="review rollitin">
                            <div class="row">
                                <div class="col-md-2">
                                    <div class="review-person">
                                        <img src="http://api.randomuser.me/portraits/men/70.jpg" alt="" class="img-responsive">
                                    </div>
                                </div>
                                <div class="col-md-10">
                                    <div class="review-comment">
                                        <h3>“Oleaose Is The Best Stable, Fast App I Have Ever Experienced”</h3>
                                        <p>
                                            - Theodore Willis
                                                <span>
                                                    <i class="fa fa-star fa-lg"></i>
                                                    <i class="fa fa-star fa-lg"></i>
                                                    <i class="fa fa-star fa-lg"></i>
                                                    <i class="fa fa-star-half-o fa-lg"></i>
                                                    <i class="fa fa-star-o fa-lg"></i>
                                                </span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="review rollitin">
                            <div class="row">
                                <div class="col-md-2">
                                    <div class="review-person">
                                        <img src="http://api.randomuser.me/portraits/men/93.jpg" alt="" class="img-responsive">
                                    </div>
                                </div>
                                <div class="col-md-10">
                                    <div class="review-comment">
                                        <h3>“Keep It Up Guys Your Work Rules, Cheers :)”</h3>
                                        <p>
                                            - Ricky Grant
                                                <span>
                                                    <i class="fa fa-star fa-lg"></i>
                                                    <i class="fa fa-star fa-lg"></i>
                                                    <i class="fa fa-star fa-lg"></i>
                                                    <i class="fa fa-star-half-o fa-lg"></i>
                                                    <i class="fa fa-star-o fa-lg"></i>
                                                </span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="screens">
        <div class="container">

            <div class="section-heading scrollpoint sp-effect3">
                <h1>Demo</h1>
                <div class="divider"></div>
                <p>See what’s included in the App</p>
            </div>

            <div class="filter scrollpoint sp-effect3">
                <a href="javascript:void(0)" class="button js-filter-all active">All Screens</a>
                <a href="javascript:void(0)" class="button js-filter-one">User Access</a>
                <a href="javascript:void(0)" class="button js-filter-two">Social Network</a>
                <a href="javascript:void(0)" class="button js-filter-three">Media Players</a>
            </div>
            <div class="slider filtering scrollpoint sp-effect5" >

                <div class="one">
                    <img src="<?php echo asset('frontend/images/freeze/screens/signup.jpg') ?>" alt="">
                    <h4>Sign Up</h4>
                </div>
                <div class="one">
                    <img src="<?php echo asset('frontend/images/freeze/screens/calendar.jpg') ?>" alt="">
                    <h4>Event Calendar</h4>
                </div>
                <div class="two">
                    <img src="<?php echo asset('frontend/images/freeze/screens/options.jpg') ?>" alt="">
                    <h4>Some Options</h4>
                </div>
                <div class="three">
                    <img src="<?php echo asset('frontend/images/freeze/screens/sales.jpg') ?>" alt="">
                    <h4>Sales Analysis</h4>
                </div>

                <div class="one">
                    <img src="<?php echo asset('frontend/images/freeze/screens/signup.jpg') ?>" alt="">
                    <h4>Sign Up</h4>
                </div>
                <div class="one">
                    <img src="<?php echo asset('frontend/images/freeze/screens/calendar.jpg') ?>" alt="">
                    <h4>Event Calendar</h4>
                </div>
                <div class="two">
                    <img src="<?php echo asset('frontend/images/freeze/screens/options.jpg') ?>" alt="">
                    <h4>Some Options</h4>
                </div>
                <div class="three">
                    <img src="<?php echo asset('frontend/images/freeze/screens/sales.jpg') ?>" alt="">
                    <h4>Sales Analysis</h4>
                </div>
            </div>
        </div>
    </section>


</div>
@stop
