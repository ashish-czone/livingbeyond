@extends('admin::layouts.login_signup')
@section('content')

<div class="login-box">
    <div class="login-logo">
        <b>Living</b>beyond
    </div>
    <!-- /.login-logo -->
    <div class="login-box-body">
        <p class="login-box-msg">Sign in to start your session</p>

        <?php echo Form::open(['route' => 'admin.login', 'class' => 'ajax-form']) ?>
        <div class="alert alert-danger js-error" style="display: none; text-align: left;font-size: 13px;"></div>
            <div class="form-group has-feedback">
                <input type="text" name="email" class="form-control" placeholder="Email">
                <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
            </div>
            <div class="form-group has-feedback">
                <input type="password" class="form-control" name="password" placeholder="Password">
                <span class="glyphicon glyphicon-lock form-control-feedback"></span>
            </div>
            <div class="row">
                <div class="col-xs-8">
                    <div class="checkbox icheck">
                        <label>
                            <input type="checkbox"> Remember Me
                        </label>
                    </div>
                </div>
                <!-- /.col -->
                <div class="col-xs-4">
                    <button type="submit" class="btn btn-primary btn-block btn-flat js-submit">Sign In</button>
                </div>
                <!-- /.col -->
            </div>
        <?php echo Form::close() ?>



        <!-- /.social-auth-links -->

        <a href="#">I forgot my password</a><br>
        <a href="<?php echo route('admin.registration')?>" class="text-center">Register a new membership</a>

    </div>
    <!-- /.login-box-body -->
</div>

@stop
