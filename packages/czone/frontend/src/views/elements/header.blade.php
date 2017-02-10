<?php
$url = Route::getCurrentRoute()->getPath();
$login_section = ($url == 'registration')?'none':'block';

$user_details = \Auth::user();

?>
<header>

    <nav class="navbar navbar-default navbar-fixed-top" role="navigation">
        <div class="container">
            <!-- Brand and toggle get grouped for better mobile display -->
            <div class="navbar-header">
                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1">
                    <span class="fa fa-bars fa-lg"></span>
                </button>
                <a class="navbar-brand" href="index.html">
                    <img src="<?php echo asset('frontend/images/freeze/logo.png');?>" alt="" class="logo">
                </a>
            </div>

            <!-- Collect the nav links, forms, and other content for toggling -->
            <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">

                <ul class="nav navbar-nav navbar-right">
                    <li><a href="#">about</a>
                    </li>
                    <li><a href="#">features</a>
                    </li>
                    <li><a href="#">reviews</a>
                    </li>
                    <li><a href="#">screens</a>
                    </li>


                    <?php if(\Auth::id()){ ?>

                    <li><a href="<?php echo route('myProfile');?>" style="font-weight: bold">My Profile</a></li>

                    <li><a href="<?php echo route('changePassword');?>" style="font-weight: bold">Change Password</a></li>

                    <li><a href="<?php echo route('subscriptions.create');?>" style="font-weight: bold">Subscription</a></li>

                    <li><a href="<?php echo route('documents');?>" style="font-weight: bold">My Docs</a></li>

                    <li><a href="<?php echo route('logout');?>" style="font-weight: bold">Logout</a></li>

                    <?php } else{ ?>
                    <li><a href="<?php echo route('login');?>" style="font-weight: bold">LOGIN</a></li>

                    <li><a href="<?php echo route('registration');?>" style="font-weight: bold">SIGN UP</a></li>
                    <?php } ?>
                </ul>
            </div>
            <!-- /.navbar-collapse -->
        </div>
        <!-- /.container-->
    </nav>


    <!--RevSlider-->
    <div class="tp-banner-container">
        <div class="tp-banner" >
            <ul>
                <!-- SLIDE  -->
                <li data-transition="fade" data-slotamount="7" data-masterspeed="1500" >
                    <!-- MAIN IMAGE -->
                    <img src="<?php echo asset('frontend/images/transparent.png');?>"  alt="slidebg1"  data-bgfit="cover" data-bgposition="left top" data-bgrepeat="no-repeat">
                    <!-- LAYERS -->
                    <!-- LAYER NR. 1 -->
                    <div class="tp-caption lfl fadeout hidden-xs"
                         data-x="left"
                         data-y="bottom"
                         data-hoffset="30"
                         data-voffset="0"
                         data-speed="500"
                         data-start="700"
                         data-easing="Power4.easeOut">
                        <img src="<?php echo asset('frontend/images/freeze/Slides/hand-freeze.png');?>" alt="">
                    </div>

                    <div class="tp-caption lfl fadeout visible-xs"
                         data-x="left"
                         data-y="center"
                         data-hoffset="700"
                         data-voffset="0"
                         data-speed="500"
                         data-start="700"
                         data-easing="Power4.easeOut">
                        <img src="<?php echo asset('frontend/images/freeze/iphone-freeze.png');?>" alt="">
                    </div>

                    <div class="tp-caption large_white_bold sft" data-x="550" data-y="center" data-hoffset="0" data-voffset="-80" data-speed="500" data-start="1200" data-easing="Power4.easeOut">
                        Lorem Ipsum
                    </div>
                    <div class="tp-caption large_white_light sfr" data-x="770" data-y="center" data-hoffset="0" data-voffset="-80" data-speed="500" data-start="1400" data-easing="Power4.easeOut">

                    </div>
                    <div class="tp-caption large_white_light sfb" data-x="550" data-y="center" data-hoffset="0" data-voffset="0" data-speed="1000" data-start="1500" data-easing="Power4.easeOut">
                        lorem page
                    </div>

                    <div class="tp-caption sfb hidden-xs" data-x="550" data-y="center" data-hoffset="0" data-voffset="85" data-speed="1000" data-start="1700" data-easing="Power4.easeOut">
                        <a href="#about" class="btn btn-primary inverse btn-lg">Click here</a>
                    </div>


                </li>
                <!-- SLIDE 2 -->


                <!-- SLIDE 3 -->


            </ul>
        </div>
    </div>


</header>

<!-- theme part ends here -->




