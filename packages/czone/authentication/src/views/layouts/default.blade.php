<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Laravel Roles</title>

    <!-- SET: FAVICON -->
    <link rel="shortcut icon" type="image/x-icon" href="images/favicon.ico">
    <!-- END: FAVICON -->

    <!-- SET: STYLESHEET -->
    <link href="<?php echo asset('css/bootstrap.min.css');?>" rel="stylesheet" type="text/css">


    <script src="<?php echo asset('js/jquery-1.9.1.min.js');?>"></script>
    <script type="text/javascript" src="<?php echo asset('js/jquery.form.js');?>"></script>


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
                <p>
                    <a href="<?php echo route('role.list');?>" class="btn" style="font-weight: bold;">Role</a>
                    <a href="<?php echo route('userRoles.list');?>" class="btn" style="font-weight: bold;">User Roles</a>
                    <a href="<?php echo route('permissionGroup.list');?>" class="btn" style="font-weight: bold;">Permission Groups</a>
                    <a href="<?php echo route('permission.list');?>" class="btn" style="font-weight: bold;">Permissions</a>
                    <a href="<?php echo route('rolePermission.list');?>" class="btn" style="font-weight: bold;">Role Permissions</a>
                </p>
               <?php if($user_details){ ?>
                    <label>Welcome {{ucwords(@$user_details->name)}}</label>
                <?php }?>

                <p style="text-align: right">
                <?php if(!$user_details){
                  ?>
                    <?php if($url == 'registration'){?>
                <a href="<?php echo route('login');?>" class="btn-success">LOGIN</a>
                        <?php } else{?>
                        <a href="<?php echo route('registration');?>" class="btn-success">SIGN UP</a>
                    <?php }?>
                <?php }else{?>

                    <a href="<?php echo route('logout');?>" class="btn-success">LOGOUT</a>

                <?php }?>

                </p>
                @yield('content')

            </div>
</div>
        </div>
    </div>

</body>
</html>
