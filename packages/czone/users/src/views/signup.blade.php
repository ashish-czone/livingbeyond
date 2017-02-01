@extends('frontend::layouts.default')
@section('content')
<div class="container cont">
   <div class="center_wraper">
     <div class="row">
         <div class="col-md-12">
                <h3 class="heading">Sign Up</h3>
                <?php echo Form::open(['route' => 'registration.store', 'class' => 'ajax-form']) ?>
     <div class="alert alert-danger js-error" style="display: none; text-align: left;font-size: 13px;"></div>

      <br>
                <div class="input-group">
                    <div class="input-group-addon">
                        <span class="glyphicon glyphicon-user"></span>
                    </div>
                    <input class="form-control" maxlength="100" name="name" placeholder="Name *" type="text">

                </div>


                <div class="input-group">
                    <div class="input-group-addon">
                        <span class="glyphicon glyphicon-envelope"></span>
                    </div>
                    <input class="form-control" id="" name="email" placeholder="Email *" type="text">

                </div>
                <div class="input-group">

                    <div class="input-group-addon">
                        <span class="glyphicon glyphicon-phone"></span>
                    </div>
                    <input class="form-control" maxlength="100" name="mobile" placeholder="Mobile *" type="text">

                </div>

                <div class="input-group">

                    <div class="input-group-addon">
                        <span class="glyphicon glyphicon-lock"></span>
                    </div>
                    <input class="form-control" id="" name="password" placeholder="Password *" type="password">

                </div>
                <div class="input-group">
                    <div class="input-group-addon">
                        <span class="glyphicon glyphicon-lock"></span>
                    </div>
                    <input class="form-control" id="" name="current_password" placeholder="Confirm Password *"
                     type="password">

                </div>

                <button type="submit" class="btn btn-default btn-block">Sign Up</button>

             <div class="signin">
                 <p>Already a member<span class="login"><a href="<?php echo route('login');?>" >Sign In</a></span></p>
             </div>
                <?php echo Form::close() ?>

         </div>
     </div>
   </div>
</div>
@stop
