<?php
$url = Route::getCurrentRoute()->getPath();
$login_section = ($url == 'registration')?'none':'block';

$user_details = \Auth::user();

?>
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

                               <!--/ <li><a href="<?php echo route('changePassword'); ?>">Change Password</a></li>

                                <li><a href="<?php echo route('subscriptions.create'); ?>">Subscription</a></li>

                                <li><a href="<?php echo route('documents'); ?>">My Docs</a></li>

                                <li><a href="<?php echo route('logout'); ?>">Logout</a></li>

                                <?php } else { ?>
                                    <li><a href="<?php echo route('login'); ?>">Login</a></li>

                                    <li><a href="<?php echo route('registration'); ?>">Sign Up</a></li>
                    <?php } ?>
                </ul>
            </div>
            <!-- /.navbar-collapse -->
        </div>
        <!-- /.container-->
    </nav>