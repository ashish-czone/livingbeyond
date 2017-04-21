@extends('theme.layouts.inner_layout')
@section('content')
<section id="login">
    <div class="container my-profile">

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
                    <tbody>
                    <tr>
                        <td>Name</td>
                        <td><?php echo $user->salutation ? ucfirst($user->salutation).'.' : ''; ?> <?php echo $user->name; ?></td>
                    </tr>
                    <tr>
                        <td>Email</td>
                        <td><?php echo $user->email; ?></td>
                    </tr>
                    <tr>
                        <td>Mobile No. (+91)</td>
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
                        <td colspan="3" class="border-none"><a href="<?php echo route('myProfile.edit') ?>" class="btn btn-default pull-left">Update Profile</a></td>
                    </tr>
                    </tbody>
                </table>

                <div class="row"><div class="col-md-12">
                        <section class="form-heading">
                            <h4 class="text-center">Other Details</h4>
                        </section>
                    </div></div>
                <table class=" table table-bordered table-responsive">
                    <tr>
                        <td>Revisit Interval</td>
                        <td>{{ $beyonduser->revisit_interval ? $revisitIntervals[$beyonduser->revisit_interval] : 'N/A' }}</td>
                    </tr>
                    <tr>
                        <td>Family Details</td>
                        <td>
                            Spouse: {{ $beyonduser->spouse?$beyonduser->spouse:'N/A' }}<br/>
                            Father: {{ $beyonduser->father?$beyonduser->father:'N/A' }}<br/>
                            Mother: {{ $beyonduser->mother?$beyonduser->mother:'N/A' }}
                        </td>
                    </tr>
                    <tr>
                        <td>Address Details </td>
                        <td>
                            Address: {{$beyonduser->address?$beyonduser->address:'N/A'}}<br/>
                            State:  {{$beyonduser->state?$beyonduser->state:'N/A'}}<br/>
                            City:  {{$beyonduser->city?$beyonduser->city:'N/A'}}<br/>
                            Pin: {{$beyonduser->pin?$beyonduser->pin:'N/A'}}<br/>
                        </td>
                    </tr>
                    <tr>
                        <td>PAN</td>
                        <td>{{$beyonduser->pan?$beyonduser->pan:'N/A'}}</td>
                    </tr>
                    <tr>
                        <td>AADHAAR</td>
                        <td>{{$beyonduser->aadhaar?$beyonduser->aadhaar:'N/A'}}</td>
                    </tr>
                    <tr>
                        <td>Children </td>
                        <td><?php $child='';
                            if(count($beyonduser->children)){
                                foreach ($beyonduser->children as $key=>$childd)
                                {
                                    $child    .=  ($key+1!=count($beyonduser->children))? $childd->child.', ' : $childd->child;
                                }
                                echo $child;
                            }else{
                                echo 'N/A';
                            }

                            ?></td>
                    </tr>
                    <tr>
                        <td>Confidants</td>
                        <td><?php

                            if(count($beyonduser->confidants)){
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
                            }else{
                                echo 'N/A';
                            }
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <td>Delivery Of Information Post Death</td>
                        <td>
                            <?php if($beyonduser->deliver_info_post_death){?>
                            {{ $beyonduser->deliver_info_post_death=='Document_send_via_mail'?'Complete File Be Sent To The Confidants Over Mail':'' }}
                            {{ $beyonduser->deliver_info_post_death=='Link_send_for_temp_access'?'Link To Be Sent To Confidants Over Mail - To Access Through A Temporay Login':'' }}

                            <?php }else{

                                echo "N/A";

                                 } ?>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2" class="border-none"><a href="{!! route('user.index') !!}" class="btn btn-default pull-left">Update Details</a></td>

                    </tr>

                </table>


            </div>
        </div>
    </div>
</section>
@stop