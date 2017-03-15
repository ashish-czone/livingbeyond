<!doctype html>
<!--[if lt IE 7]><html lang="en" class="no-js ie6"><![endif]-->
<!--[if IE 7]><html lang="en" class="no-js ie7"><![endif]-->
<!--[if IE 8]><html lang="en" class="no-js ie8"><![endif]-->
<!--[if gt IE 8]><!-->
<html lang="en" class="no-js">
<!--<![endif]-->

<head>
    <meta charset="UTF-8">
    <title>Living Beyond - </title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
    <link rel="shortcut icon" href="favicon.png">

    <link rel="stylesheet" href="<?php echo asset('frontend/css/app.css');?>">

    <script type="text/javascript" src="<?php echo asset('frontend/js/modernizr.custom.32033.js');?>"></script>

    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->
</head>

<body class="slider-layout-style">
<div class="container login-register" style="height:0;">
    <div class="row">
        <div class="col-md-12">
            <ul class="nav navbar-nav navbar-right pull-right margin-top">
                <li>
                    <!--Login button / Profile Drop section starts here -->
                    <?php if(!\Auth::id()){ ?>
                        <!-- case: user isn't logged in-->
                        <a href="<?php echo route('login'); ?>" class="btn btn-primary"> Login/ Register</a>
                    <?php }else{ ?>
                        <!-- case: user is logged in-->
                        <a href="<?php echo route('myProfile');?>" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false" >
                            <img src="http://api.randomuser.me/portraits/men/93.jpg" class="img-circle" alt="user-image" width="30" height="30">  My Profile

                            <span class="caret"></span></a>
                        <ul class="dropdown-menu">
                            <li><a href="<?php echo route('myProfile'); ?>">Name</a></li>
                            <li><a href="<?php echo route('subscriptions.create'); ?>">Notification <span class="badge">3</span></a></li>
                            <li><a href="<?php echo route('documents'); ?>">My Docs</a></li>
                            <li><a href="<?php echo route('logout'); ?>">Logout</a></li>

                        </ul>
                    <?php }?>
                </li>

            </ul>

        </div>
    </div>
</div>
<div class="pre-loader">
    <div class="load-con">
        <img src="<?php echo asset('frontend/images/freeze/logo.png'); ?>" class="animated fadeInDown" alt="">
        <div class="spinner">
            <div class="bounce1"></div>
            <div class="bounce2"></div>
            <div class="bounce3"></div>
        </div>
    </div>
</div>
<header>
    <?php echo view("theme.elements.navigation"); ?>
    <?php echo view("theme.elements.slider"); ?>

</header>

<div class="wrapper">
    @yield('content')
    <?php echo view("theme.elements.footer"); ?>


</div>
<script src="<?php echo asset('frontend/js/app.js'); ?>"></script>


<!--<script src="<?php /*echo asset('frontend/js/jquery-1.11.1.min.js'); */?>"></script>
<script src="<?php /*echo asset('frontend/js/bootstrap.min.js'); */?>"></script>
<script src="<?php /*echo asset('frontend/js/slick.min.js'); */?>"></script>
<script src="<?php /*echo asset('frontend/js/placeholdem.min.js'); */?>"></script>
<script src="<?php /*echo asset('frontend/js/rs-plugin/js/jquery.themepunch.plugins.min.js'); */?>"></script>
<script src="<?php /*echo asset('frontend/js/rs-plugin/js/jquery.themepunch.revolution.min.js'); */?>"></script>
<script src="<?php /*echo asset('frontend/js/waypoints.min.js'); */?>"></script>
<script src="<?php /*echo asset('frontend/js/scripts.js'); */?>"></script>

<script>
    $(document).ready(function() {
        appMaster.preLoader();
    });
</script>-->
</body>

</html>
