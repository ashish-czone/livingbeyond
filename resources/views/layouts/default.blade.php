<!doctype html>
<html xmlns="http://www.w3.org/1999/html">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Laravel Roles</title>

    <!-- SET: FAVICON -->
    <link rel="shortcut icon" type="image/x-icon" href="images/favicon.ico">
    <!-- END: FAVICON -->

    <!-- SET: STYLESHEET -->
    <link href="<?php echo asset('core/css/bootstrap.min.css');?>" rel="stylesheet" type="text/css">


    <script src="<?php echo asset('core/js/jquery-1.9.1.min.js');?>"></script>
    <script type="text/javascript" src="<?php echo asset('core/js/jquery.form.js');?>"></script>


</head>

<body>
<?php
$url = Route::getCurrentRoute()->getPath();
$login_section = ($url == 'registration')?'none':'block';

$user_details = \Auth::user();

?>
<div class="container">
    <div class="row">
        <div class="col-md-6 col-md-offset-3">

            <div class="well text-center">
                <!--<p>
                    <a href="<?php /*echo route('users.list');*/?>" class="btn" style="font-weight: bold;">Users</a>

                </p>-->
               <?php if($user_details){ ?>
                    <label>Welcome {{ucwords(@$user_details->name)}}</label>
                <?php }?>

                <p style="text-align: right">
                <?php if(!$user_details){
                  ?>
                    <?php if($url == 'registration'){?>
                <a href="<?php echo route('login');?>" style="font-weight: bold">LOGIN</a>
                        <?php } else{?>
                        <a href="<?php echo route('registration');?>" style="font-weight: bold">SIGN UP</a>
                    <?php }?>
                <?php }else{?>
                    <a href="<?php echo route('changePassword');?>" style="font-weight: bold">Change Password</a></br>

                    <a href="<?php echo route('logout');?>" style="font-weight: bold">LOGOUT</a>

                <?php }?>

                </p>
                @yield('content')

            </div>
</div>
        </div>
    </div>

</body>
</html>
