<!doctype html>
<!--[if lt IE 7]><html lang="en" class="no-js ie6"><![endif]-->
<!--[if IE 7]><html lang="en" class="no-js ie7"><![endif]-->
<!--[if IE 8]><html lang="en" class="no-js ie8"><![endif]-->
<!--[if gt IE 8]><!-->
<html lang="en" class="no-js">
<!--<![endif]-->

<head>
    <meta charset="UTF-8">
    <title>Living Beyond</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
    <link rel="shortcut icon" href="<?php echo asset('frontend/images/freeze/favicon.png');?>">

    <link rel="stylesheet" href="<?php echo asset('frontend/css/app.css');?>?v=2017-3-20">

    <script type="text/javascript" src="<?php echo asset('frontend/js/modernizr.custom.32033.js');?>"></script>

    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->
    <script>
        window.Laravel = <?php echo json_encode([
            'csrfToken' => csrf_token(),
        ]); ?>
    </script>
</head>

<body class="inner-layout-style">

<div class="flash-message">
    <div class="flash-message-detail">
        <div id="globalmsg">
            <flash-message></flash-message>
        </div>
    </div>
</div>

<div>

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

<div id="mob-nav" class="navbar-inverse side-collapse in mobile-nav">


    <nav role="navigation" class="navbar-collapse">
        <button role="close-slide-menu" type="button " aria-label="Close" class="close"><span>×</span></button>
        <ul class="nav navbar-nav">
                <!-- <li><a href="<?php echo route('login'); ?>">User Login</a></li>-->
                <!-- <li><a href="<?php echo route('registration'); ?>">User Sign Up</a></li>-->
                <li><a href="<?php echo route('myProfile'); ?>">My Profile</a></li>
                <li><a href="<?php echo route('subscriptions.create'); ?>">Subscription</a></li>
                <li>The Finclosure
                    <ul class="nav navbar-nav">
                        <li><a href="<?php echo route('finclosure.index'); ?>">Holding Accounts</a></li>
                        <li><a href="<?php echo route('consultant.index'); ?>">Service Providers Personnel</a></li>
                        <li><a href="<?php echo route('investments.index'); ?>">My Finances</a></li>
                    </ul>
                </li>
                <li><a href="<?php echo route('documents'); ?>">DOX-E</a></li>
                <li><sidemenu epilogue-url="{{ route('user.generate_epilogue') }}"></sidemenu></li>
                <li><a href="<?php echo route('logout'); ?>">Logout</a></li>
        </ul>
    </nav>
</div>
<div class="side-collapse-container">
<header role="banner" class="navbar navbar-fixed-top navbar-inverse">
    <?php echo view("theme.elements.navigation"); ?>
</header>

<div class="wrapper">
@yield('content')
    <?php echo view("theme.elements.footer"); ?>
</div>
<!--<script src="<?php /*echo asset('frontend/js/jquery-1.11.1.min.js'); */?>"></script>
<script src="<?php /*echo asset('frontend/js/bootstrap.min.js'); */?>"></script>
<script src="<?php /*echo asset('frontend/js/slick.min.js'); */?>"></script>
<script src="<?php /*echo asset('frontend/js/placeholdem.min.js'); */?>"></script>
<script src="<?php /*echo asset('frontend/js/rs-plugin/js/jquery.themepunch.plugins.min.js'); */?>"></script>
<script src="<?php /*echo asset('frontend/js/rs-plugin/js/jquery.themepunch.revolution.min.js'); */?>"></script>
<script src="<?php /*echo asset('frontend/js/waypoints.min.js'); */?>"></script>
<script src="<?php /*echo asset('frontend/js/scripts.js'); */?>"></script>-->

<script src="<?php echo asset('frontend/js/app.js'); ?>"></script>
<script>
   /* $(document).ready(function() {
        appMaster.preLoader();
    });*/
</script>
@yield('script')
<script>

    new Vue({
        el: "#mob-nav"
    });

    $(document).ready(function() {
        var sideslider = $('[data-toggle=collapse-side]');
        var sel = sideslider.attr('data-target');
        var sel2 = sideslider.attr('data-target-2');

        var toggleSlideMenu = function (event) {
            $(sel).toggleClass('in');
            $(sel2).toggleClass('out');
        };
        sideslider.click(toggleSlideMenu);
        $('[role="close-slide-menu"]').click(toggleSlideMenu);



    });
    $(document).on('click', '.browse', function(){
        var file = $(this).parent().parent().parent().find('.file');
        file.trigger('click');
    });

    $(document).on('change', '.file', function(){
        $(this).parent().find('.choose').val($(this).val().replace(/C:\\fakepath\\/i, ''));
    });


    // -------------
    window.onclick = function(event) {
        var _this = $(event.target);
        //console.log(_this);
        if(_this.closest('.navbar-toggle').length == 0) {
            $('#mob-nav').addClass('in');
        }
    }
    // -------------
</script>

</div>
</div>
</body>

</html>
