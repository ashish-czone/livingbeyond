@extends('frontend::layouts.default')
@section('content')

<div class="container cont ">
    <div class="center_wraper">
        <div class="row">
            <div class="col-md-12">
                <h3 class="heading">USER LOGIN</h3>

                <?php echo Form::open(['route' => 'login', 'class' => 'ajax-form']) ?>
                <div class="alert alert-danger js-error" style="display: none; text-align: left;font-size: 13px;"></div>
                <br>

                <div class="input-group">
                    <div class="input-group-addon">
                         <span class="glyphicon glyphicon-user"></span>
                    </div>

                      <input class="form-control " id="" name="email" placeholder="Email *" type="text">


                </div>


                <div class="input-group">
                    <div class="input-group-addon">
                         <span class="glyphicon glyphicon-lock"></span>
                    </div>
                    <input class="form-control" id="" name="password" placeholder="Password *" type="password">

                </div>
                <div class="form-check form-check-inline">
                    <label class="form-check-label pull-left">
                        <input type="checkbox" class="form-check-input"> Remember me?

                    </label>
                </div>
                <span class="pull-right forgot"><a href="{{route('user.forgotPassword')}}">Forgot Password</a></span>
                <button type="submit" class="btn btn-default btn-block">Submit</button>

                <div class="signin">
                    <p>Don't Have Account<span class="login"><a href="<?php echo route('registration');?>" >Sign Up</a></span></p>
                </div>

                <?php echo Form::close() ?>

            </div>
        </div>
    </div>
    <div class="container">

@stop
