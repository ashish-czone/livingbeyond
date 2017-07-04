<?php
$user   =   \Auth::user();
/*if($user)
{
    $profilePic =    $user->media->thumbnails;
    $profilePic =   $profilePic ? json_decode($profilePic) : NULL;
    $profilePic =   $profilePic ? $profilePic->SMALL_IMAGE : NULL;

    $notifications  =   $user->unreadNotifications;
}*/

?>

    <nav class="navbar navbar-default navbar-fixed-top" role="navigation">
        <div class="container">
            <div class="login-register">
                <!--Login button / Profile Drop section starts here -->
                <?php if(!\Auth::check()){ ?>
                    <!-- case: user isn't logged in-->
                    <a href="<?php echo route('login'); ?>" class="btn btn-primary"> Login/ Register</a>
                <?php }
                else{ ?>
                    <!-- case: user is logged in-->
                    <a href="<?php echo route('myProfile');?>" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false" >
                        <img src="<?php echo session('avatar') ? asset("/storage").DIRECTORY_SEPARATOR.session('avatar'): asset("/storage").DIRECTORY_SEPARATOR.'uploads/default.png'; ?>" class="img-circle" alt="user-image" width="30" height="30">  My Profile <span class="badge"><?php echo session('notify') ? session('notify') : '' ?></span>

                        <span class="caret"></span></a>
                    <ul class="dropdown-menu">
                        <li><a href="<?php echo route('myProfile'); ?>">My Profile</a></li>
                        <li><a href="<?php echo route('notifications'); ?>">Notification <span class="badge"><?php echo session('notify') ? session('notify') : '' ?></span></a></li>
                        <li><a href="<?php echo url('/blog') ?> " target="_blank">Blog</a>
                        <li><a href="<?php echo route('contact'); ?>">Contact Us</a></li>
                        <!--<li><a href="<?php /*echo route('documents'); */?>">DOX-E</a></li>-->
                        <li><a href="<?php echo route('logout'); ?>">Logout</a></li>

                    </ul>
                <?php }?>
            </div>

            <!-- Brand and toggle get grouped for better mobile display -->
            <div class="navbar-header">
                <button data-toggle="collapse-side" data-target=".side-collapse" data-target-2=".side-collapse-container" type="button" class="navbar-toggle pull-left"><span class="fa fa-bars fa-lg"></span></button>
                <a class="navbar-brand" href="<?php echo route('home'); ?>">
                    <img src="<?php echo asset('frontend/images/freeze/logo.png');?>" alt="" class="logo">
                </a>
              <!--<button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1">
                    <span class="fa fa-bars fa-lg"></span>
                </button>-->
            </div>

            <!-- Collect the nav links, forms, and other content for toggling -->
            <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">

                <ul class="nav navbar-nav navbar-right">

                    <li><a href="<?php echo route('aboutus'); ?>">About Us</a>
                    </li>
                    <li><a href="<?php echo route('pricing'); ?>">Pricing</a>
                    </li>
                    <li><a href="<?php echo route('faq'); ?>">FAQ</a>
                    </li>
                    <li><a href="<?php echo url('/blog') ?> " target="_blank">Blog</a>
                    </li>
                    <li><a href="<?php echo route('contact'); ?>">Contact Us</a>
                    </li>


                    <!--<?php if(\Auth::id()){ ?>

                    <li><a href="<?php echo route('myProfile');?>" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false" >My Profile

                            <span class="caret"></span></a>
                            <ul class="dropdown-menu">
                                <li><a href="<?php echo route('changePassword');?>">Change Password</a></li>
                                <li><a href="<?php echo route('subscriptions.create'); ?>">Subscription</a></li>
                                <li><a href="<?php echo route('documents'); ?>">My Docs</a></li>
                                <li role="separator" class="divider"></li>
                                <li><a href="<?php echo route('logout'); ?>">Logout</a></li>
                                <li role="separator" class="divider"></li>

                    </li>


                                <?php } else { ?>
                                    <li><a href="<?php echo route('login'); ?>">Login</a></li>

                                    <li><a href="<?php echo route('registration'); ?>">Sign Up</a></li>
                    <?php } ?>-->
                </ul>
            </div>
            <!-- /.navbar-collapse -->
        </div>
        <!-- /.container-->
    </nav>