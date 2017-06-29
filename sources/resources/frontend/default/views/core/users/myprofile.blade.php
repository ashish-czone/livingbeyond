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

                    <?php if(session('success')=='0'){
                        session(['success'=>NULL])
                        ?>
                        <div v-if="show" class="validation-errors alert alert-danger" role="alert" transition="fade">
                            <button type="button" class="close" @click="remove()">
                                <span aria-hidden="true">&times;</span>
                            </button>
                            <div> @if(!empty(session('message'))) {{ session('message') }}  @endif</div>
                        </div>
                    <?php } ?>


                <div class="row"><div class="col-md-12">
                        <section class="form-heading">
                            <h4 class="text-center">My Profile</h4>
                        </section>
                    </div></div>
                <table class=" table table-bordered table-responsive my-profile-table">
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
                        <td>Mobile No.</td>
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
                            <?php if($user->profile_pic){ ?><img width="85" src="<?php echo asset("/storage").'/'.$user->profile_pic; ?>" class="img-circle" /><?php } ?>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="3" class="border-none"><a href="<?php echo route('myProfile.edit') ?>" class="btn btn-default pull-left">Update Profile</a></td>
                    </tr>
                    </tbody>
                </table>

                <div class="row"><div class="col-md-12">
                        <section class="form-heading">
                            <h4 class="text-center">User Details</h4>
                        </section>
                    </div></div>
                <table class=" table table-bordered table-responsive my-profile-table">
                    <tr>
                        <td>Revisit Interval</td>
                        <td>{{ $beyonduser->revisit_interval ? $revisitIntervals[$beyonduser->revisit_interval] : 'N/A' }}</td>
                    </tr>
                    <tr>
                        <td>Next Login On: </td>
                        <td>
                           <?php
                           $next_login  =   '';
                            if($beyonduser->revisit_interval){

                            $datetime2 = strtotime($beyonduser->last_logged_in.'+'.$beyonduser->revisit_interval.' day');

                                if($beyonduser->subscription_expiring)
                                {
                                    $datetime1 = strtotime($beyonduser->subscription_expiring);
                                    $interval = $datetime1-$datetime2;
                                    $next_login = ($interval/86400)>0 ? date('d/m/Y', $datetime2) : date('d/m/Y', $datetime1)  ;
                                }else{
                                    $next_login  =   date('d/m/Y', $datetime2);
                                }

                            }
                           ?>
                            {{$next_login}}
                            </td>
                    </tr>
                    <tr>
                        <td>Family Details</td>
                        <td>
                            Spouse: {{ $beyonduser->spouse?$beyonduser->spouse:'N/A' }}<br/>
                            Father: {{ $beyonduser->father?$beyonduser->father:'N/A' }}<br/>
                            Mother: {{ $beyonduser->mother?$beyonduser->mother:'N/A' }}<br/>
                            Children: <?php $child='';
                            if(count($beyonduser->children)){
                                foreach ($beyonduser->children as $key=>$childd)
                                {
                                    $child    .=  ($key+1!=count($beyonduser->children))? $childd->child.', ' : $childd->child;
                                }
                                echo $child;
                            }else{
                                echo 'N/A';
                            }

                            ?>
                        </td>
                    </tr>
                    <tr>
                        <td>Other Details</td>
                        <td>
                            PAN: {{$beyonduser->pan?$beyonduser->pan:'N/A'}}<br/>
                            AADHAAR: {{$beyonduser->aadhaar?$beyonduser->aadhaar:'N/A'}}<br/>

                            Address: {{$beyonduser->address?$beyonduser->address:'N/A'}}, {{$beyonduser->city?$beyonduser->city:'N/A'}}, {{$beyonduser->state?$beyonduser->state:'N/A'}}, India, {{$beyonduser->pin?$beyonduser->pin:'N/A'}}<br/>

                        </td>
                    </tr>
                    <tr>
                        <td>Confidants</td>
                        <td><?php

                            if(count($beyonduser->confidants)){
                                foreach ($beyonduser->confidants as $key=>$conf)
                                {?>
                                    Name: <?php echo $conf->name ?><br/>
                                    Email: <?php echo $conf->email ?><br/>
                                    Address: <?php echo $conf->address.', '.$conf->city.', '.$conf->state.', '.$conf->pin ?><br/>                                       Phone: <?php echo $conf->phone ?><br/>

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
                    <!--<tr>
                        <td>Delivery Of Information Post Death</td>
                        <td>
                            <?php /*if($beyonduser->deliver_info_post_death){*/?>
                            {{ $beyonduser->deliver_info_post_death=='Document_send_via_mail'?'Complete File Be Sent To The Confidants Over Mail':'' }}
                            {{ $beyonduser->deliver_info_post_death=='Link_send_for_temp_access'?'Link To Be Sent To Confidants Over Mail - To Access Through A Temporay Login':'' }}

                            <?php /*}else{

                                echo "N/A";

                                 } */?>
                        </td>
                    </tr>-->
                    <tr>
                        <td colspan="2" class="border-none"><a href="{!! route('user.index') !!}" class="btn btn-default pull-left">Update Details</a></td>

                    </tr>

                </table>


            </div>
        </div>
    </div>
</section>
@stop

@section('script')
<script>
    new Vue({
        el:'#login'
    });
</script>
@stop