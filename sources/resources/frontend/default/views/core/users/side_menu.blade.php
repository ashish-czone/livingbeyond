<?php if(isset($filesize) && isset($allowed_filesize)){ ?>
    <!----------- above php code is getting set by sharedoc middleware at frontend users pkg ----------->
<div class="col-md-3">
    <div class="panel panel-default login-left-section">
        <!--<div class="panel-heading">
            Disk Space: {{ number_format($filesize/1024,2) }}/{{ $allowed_filesize }} MB
        </div>-->
        <ul class="list-group list-unstyled" id="user-menu">
           <!-- <li><a href="<?php //echo route('login'); ?>">User Login</a></li>-->
           <!-- <li><a href="<?php //echo route('registration'); ?>">User Sign Up</a></li>-->
            <li><a href="<?php echo route('myProfile'); ?>">My Profile</a></li>
            <li><a href="<?php echo route('subscriptions.create'); ?>">Subscription</a></li>
            <li>The Finclosure
                <ul class="list-unstyled">
                    <li><a href="<?php echo route('finclosure.index'); ?>">Holding Accounts</a></li>
                    <li><a href="<?php echo route('consultant.index'); ?>">Service Provider Personnels</a></li>
                    <li><a href="<?php echo route('investments.index'); ?>">My Finances</a></li>
                </ul>
            </li>
            <li><a href="<?php echo route('documents'); ?>">DOX-E</a></li>
            <li><sidemenu epilogue-url="{{ route('user.generate_epilogue') }}"></sidemenu></li>
            <li><a href="<?php echo route('logout'); ?>">Logout</a></li>
        </ul>
    </div>
</div>

<?php } ?>