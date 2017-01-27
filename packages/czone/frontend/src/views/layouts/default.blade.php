<!doctype html>
<html xmlns="http://www.w3.org/1999/html">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Livingbeyond</title>

    <!-- SET: FAVICON -->
    <link rel="shortcut icon" type="image/x-icon" href="images/favicon.ico">
    <!-- END: FAVICON -->
    <link rel="stylesheet" href="<?php echo asset('frontend/css/app.css');?>">
    <!--<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.7/jquery.js"></script>
    <script src="http://malsup.github.com/jquery.form.js"></script>-->

    <script>
        window.Laravel = <?php echo json_encode([
                'csrfToken' => csrf_token(),
        ]); ?>
    </script>

</head>

<body>
<?php
$url = Route::getCurrentRoute()->getPath();
$login_section = ($url == 'registration')?'none':'block';

$user_details = \Auth::user();

?>




                <!--<p>
                    <a href="<?php /*echo route('users.list');*/?>" class="btn" style="font-weight: bold;">Users</a>

                </p>-->
               <?php if($user_details){ ?>
                    <label>Welcome {{ucwords(@$user_details->name)}}</label>
                <?php }?>

                <p style="text-align: right">
                <?php if(!$user_details){

                 /*
                 ?>
                    <?php if($url == '/'){ ?>
                        <a href="<?php echo route('login');?>" style="font-weight: bold">LOGIN</a>
                        <a href="<?php echo route('registration');?>" style="font-weight: bold">SIGN UP</a>
                    <?php } else if($url == 'registration'){ ?>
                        <a href="<?php echo route('login');?>" style="font-weight: bold">LOGIN</a>
                    <?php } else{?>
                        <a href="<?php echo route('registration');?>" style="font-weight: bold">SIGN UP</a>
                    <?php }?>
                <?php

                */
                }else{?>
                    <a href="<?php echo route('myProfile');?>" style="font-weight: bold">My Profile</a></br>
                    <a href="<?php echo route('changePassword');?>" style="font-weight: bold">Change Password</a></br>

                    <a href="<?php echo route('subscriptions.create');?>" style="font-weight: bold">Subscription</a></br>

                    <a href="<?php echo route('logout');?>" style="font-weight: bold">Logout</a>

                <?php }?>

                </p>
                @yield('content')



<script type="text/javascript" src="<?php echo asset('frontend/js/app.js');?>"></script>
@yield('script')
</body>
</html>
