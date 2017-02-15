@extends('frontend.layouts.inner_layout')
@section('content')
<section id="login">
  <div class="container">
      <div class="row"><div class="col-md-12"> <h3 class="heading">My Profile</h3></div></div>


        <?php if($user->thumbnails){ ?>

                <?php
                    $thumbnails = json_decode($user->thumbnails);
                ?>
                <img src="<?php echo asset('storage/'.$thumbnails->SMALL_IMAGE); ?>" />

            <?php } ?>
      <div class="row">

          <div class="col-md-3">
              <div class="panel panel-default login-left-section">
                  <ul class="list-group list-unstyled">
                      <li><a href="<?php echo route('login'); ?>">User Login</a></li>
                      <li><a href="<?php echo route('registration'); ?>">User Sign Up</a></li>
                      <li><a href="<?php echo route('user.forgotPassword'); ?>">Change Password</a></li>
                      <li><a href="<?php echo route('subscriptions.create'); ?>">Subscription</a></li>
                      <li><a href="<?php echo route('documents'); ?>">Documents</a></li>
                      <li><a href="<?php echo route('logout'); ?>">Logout</a></li>

                  </ul>
              </div>
          </div>
          <div class="col-md-9">
        <table class=" table table-bordered table-responsive">
            <tr>
                <td>Name:</td>
                <td><?php echo $user->name; ?></td>
            </tr>
            <tr>
                <td>Email:</td>
                <td><?php echo $user->email; ?></td>
            </tr>
            <tr>
                <td>Mobile No:</td>
                <td><?php echo $user->mobile; ?></td>
            </tr>
            <tr>
                <td>Date Of Birth:</td>
                <td><?php echo $user->date_of_birth; ?></td>
            </tr>
            <tr>
                <td colspan="2"><a href="<?php echo route('myProfile.edit') ?>" class="btn btn-default pull-left">Update Profile</a></td>
            </tr>
        </table>
          </div>
      </div>
  </div>
    </section>
@stop