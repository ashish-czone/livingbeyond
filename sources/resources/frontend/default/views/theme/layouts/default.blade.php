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
    <link rel="shortcut icon" href="<?php echo asset('frontend/images/freeze/favicon.png');?>">

    <link rel="stylesheet" href="<?php echo asset('frontend/css/app.css');?>?v=2017-3-20">

    <script type="text/javascript" src="<?php echo asset('frontend/js/modernizr.custom.32033.js');?>"></script>

    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->
</head>

<body class="slider-layout-style">
<div class="flash-message">
    <div class="flash-message-detail">
        <div id="globalmsg">
            <flash-message></flash-message>
        </div>
    </div>
</div>

<div class="flash-message">
    <div class="flash-message-detail">
        <div id="globalmsg">
            <flash-message></flash-message>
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
