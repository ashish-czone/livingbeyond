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
                  //$thumbnails = json_decode($user->thumbnails);
                  ?>

              <?php } ?>
              <div class="row"><div class="col-md-12">
                      <section class="form-heading">
                      <h4 class="text-center">My Profile</h4>
                      </section>
                  </div></div>
        <table class=" table table-bordered table-responsive">
            <tr>
                <td>Name</td>
                <td><?php echo $user->name; ?></td>
            </tr>
            <tr>
                <td>Email</td>
                <td><?php echo $user->email; ?></td>
            </tr>
            <tr>
                <td>Mobile No</td>
                <td><?php echo $user->mobile; ?></td>
            </tr>
            <tr>
                <td>Date Of Birth</td>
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

              <table class=" table table-bordered table-responsive">
                  <tr>
                      <td>Revisit Interval</td>
                      <td>{{ $beyonduser->revisit_interval }} Days</td>
                  </tr>
                  <tr>
                      <td>Family Details</td>
                      <td>Spouse: {{ $beyonduser->spouse }}<br/>
                            Father: {{ $beyonduser->father }}<br/>
                          Mother: {{ $beyonduser->mother }}
                      </td>
                  </tr>
                  <tr>
                      <td>Children</td>
                      <td><?php $child='';
                          if(!empty($beyonduser->children)){
                              foreach ($beyonduser->children as $key=>$childd)
                              {
                                  $child    .=  ($key+1!=count($beyonduser->children))? $childd->child.', ' : $childd->child;
                              }
                          }

                          echo $child;
                          ?></td>
                  </tr>
                  <tr>
                      <td>Confidants</td>
                      <td><?php

                                if(!empty($beyonduser->confidants)){
                                    foreach ($beyonduser->confidants as $key=>$conf)
                                    {?>
                                      Name: <?php echo $conf->name ?><br/>
                                        Email: <?php echo $conf->email ?><br/>
                                        Address: <?php echo $conf->address ?><br/>
                                        Phone: <?php echo $conf->phone ?><br/>

                                        <?php if($key+1!=count($beyonduser->confidants)){ ?>
                                        <br/>
                                        <?php } ?>
                                    <?php }
                                }
                        ?>
                      </td>
                  </tr>
                  <tr>
                      <td>Delivery Of Information Post Death</td>
                      <td>{{ $beyonduser->deliver_info_post_death }}</td>
                  </tr>
                  <tr>
                      <td colspan="2"><a href="{!! route('user.index') !!}" class="btn btn-default pull-left">Update Details</a></td>

                  </tr>

              </table>
          </div>
      </div>
  </div>
    </section>
@stop