@extends('theme.layouts.login_signup')
@section('content')

<template id="admin-login-template">
    <div class="row">
        <div class="col-md-12">
            <p class="login-box-msg">Sign in to start your session</p>

            <form method="POST" @submit.prevent="login">
                <div class="alert alert-danger js-error" style="display: none; text-align: left;font-size: 13px;"></div>
                <div class="form-group has-feedback">
                    <input type="text" name="email" class="form-control" placeholder="Email" v-model="user.email">
                    <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
                </div>
                <div class="form-group has-feedback">
                    <input type="password" class="form-control" name="password" placeholder="Password" v-model="user.password">
                    <span class="glyphicon glyphicon-lock form-control-feedback"></span>
                </div>
                <div class="form-group">
                            <label class="control-label">
                                <input type="checkbox"> Remember Me
                            </label>
                        </div>

                    <!-- /.col -->
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary btn-block btn-flat js-submit">Sign In</button>
                    </div>
                    <!-- /.col -->
                </div>
            </form>



            <!-- /.social-auth-links -->
        <div class="col-md-12">
            <a href="<?php echo route('user.forgotPassword'); ?>">Forgot Password</a><br>
        </div>
        </div>
    </div>
</template>

<div class="login-box">
    <div class="login-logo">
        <b>Living</b>beyond
    </div>
    <!-- /.login-logo -->
   <div class="login-box-body" id="login-box">
       <adminlogin url="<?php echo route("admin.login") ?>">

       </adminlogin>
   </div>
    <!-- /.login-box-body -->
</div>

@stop

@section('script')

    <script>

        new Vue({
            el: '#login-box'
        })


    </script>

@stop