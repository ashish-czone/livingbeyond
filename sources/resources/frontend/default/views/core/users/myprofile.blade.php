@extends('theme.layouts.inner_layout')
@section('content')
<section id="login">
  <div class="container">

      <div class="row">

          <?php
          //-- including common side menu
          echo view('core.users.side_menu');
          //--
          ?>
          <div class="col-md-9">
              <?php if($user->thumbnails){ ?>

                  <?php
                  $thumbnails = json_decode($user->thumbnails);
                  ?>
                  <div class="col-md-12 text-center"> <img src="<?php echo asset('storage/'.$thumbnails->SMALL_IMAGE); ?>"  class="img-thumbnail margin-bottom"/></div>

              <?php } ?>
              <div class="row"><div class="col-md-12">
                      <section class="form-heading">
                      <h4 class="text-center">My Profile</h4>
                      </section>
                  </div></div>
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
                <td><?php echo $user->date_of_birth ? date("d/m/Y",strtotime($user->date_of_birth)) : ''; ?></td>
            </tr>
            <tr>
                <td>
                    Profile Pic
                </td>
                <td>
                    <?php if($user->profile_pic){ ?><img width="150" src="<?php echo asset("/storage").'/'.$user->profile_pic; ?>" /><?php } ?>
                </td>
            </tr>
            <tr>
                <td colspan="3"><a href="<?php echo route('myProfile.edit') ?>" class="btn btn-default pull-left">Update Profile</a></td>
            </tr>
        </table>
          </div>
      </div>
  </div>
    </section>
@stop