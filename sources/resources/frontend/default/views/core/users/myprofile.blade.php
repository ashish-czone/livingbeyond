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
                <th>Name</th>
                <td><?php echo $user->name; ?></td>
            </tr>
            <tr>
                <th>Email</th>
                <td><?php echo $user->email; ?></td>
            </tr>
            <tr>
                <th>Mobile No</th>
                <td><?php echo $user->mobile; ?></td>
            </tr>
            <tr>
                <th>Date Of Birth</th>
                <td><?php echo $user->date_of_birth ? date("d/m/Y",strtotime($user->date_of_birth)) : ''; ?></td>
            </tr>
            <tr>
                <th>
                    Profile Pic
                </th>
                <td>
                    <?php if($user->profile_pic){ ?><img width="150" src="<?php echo asset("/storage").'/'.$user->profile_pic; ?>" /><?php } ?>
                </td>
            </tr>
            <tr>
                <td colspan="3"><a href="<?php echo route('myProfile.edit') ?>" class="btn btn-default pull-left">Update Profile</a></td>
            </tr>
        </table>
              <?php  if($beyonduser->revisit_interval) { ?>
              <table class=" table table-bordered table-responsive">
                  <tr>
                      <th>Revisit Interval</th>
                      <td>{{ $beyonduser->revisit_interval }} Days</td>
                  </tr>
                  <tr>
                      <th>Family Details</th>
                      <td>Spouse: {{ $beyonduser->spouse }}<br/>
                            Father: {{ $beyonduser->father }}<br/>
                          Mother: {{ $beyonduser->mother }}
                      </td>
                  </tr>
                  <tr>
                      <th>Children</th>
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
                      <th>Confidants</th>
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
                      <th>Delivery Of Information Post Death</th>
                      <td>{{ $beyonduser->deliver_info_post_death }}</td>
                  </tr>
                  <tr>
                      <td colspan="2"><a href="{!! route('user.index') !!}" class="btn btn-default pull-left">Update Details</a></td>

                  </tr>

              </table>
              <?php } ?>

          </div>
      </div>
  </div>
    </section>
@stop