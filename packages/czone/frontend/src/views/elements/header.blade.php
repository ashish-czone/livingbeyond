<?php
$url = Route::getCurrentRoute()->getPath();
$login_section = ($url == 'registration')?'none':'block';

$user_details = \Auth::user();

?>

<?php if($user_details){ ?>
<label>Welcome {{ucwords(@$user_details->name)}}</label>
<?php }?>

<p style="text-align: right" id="header-menu">
    <?php if(!$user_details){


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


    }else{?>
    <a href="<?php echo route('myProfile');?>" style="font-weight: bold">My Profile</a></br>
    <a href="<?php echo route('changePassword');?>" style="font-weight: bold">Change Password</a></br>

    <a href="<?php echo route('subscriptions.create');?>" style="font-weight: bold">Subscription</a></br>

        <a href="<?php echo route('documents');?>" style="font-weight: bold">My Docs</a></br>

    <a href="<?php echo route('logout');?>" style="font-weight: bold">Logout</a>

    <?php }?>

</p>

