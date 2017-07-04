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

                <validation-errors :messages="validationErrors"></validation-errors>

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




            </div>
        </div>
    </div>
</section>
@stop

<?php
$velidationerrors=[];
if(session('success')=='0')
{
    session(['success'=>NULL]);

         if(!empty(session('message')))
         {
             $velidationerrors=[[session('message')]];
         }

 }
 ?>

@section('script')
<script>
    new Vue({
        el:'#login',

        data: function(){
            return {
                validationErrors:<?php echo json_encode((object)$velidationerrors);?>
            }
        }
    });
</script>
@stop