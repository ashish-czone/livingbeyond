@extends('admin::layouts.login_signup')
@section('content')

<div class="login-box">
    <div class="login-logo">
        <b>Living</b>beyond
    </div>
    <!-- /.login-logo -->
    <div class="login-box-body" id="login-box">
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
        </form>



        <!-- /.social-auth-links -->

        <a href="#">I forgot my password</a><br>
        <a href="<?php echo route('admin.registration')?>" class="text-center">Register a new membership</a>

    </div>
    <!-- /.login-box-body -->
</div>

@stop

@section('script')

    <script>

        new Vue({
            el: '#login-box',
            data: {
                user: {},
                url: '{!! route("admin.login") !!}',
                // array to hold form errors
                errors: [],
            },
            methods: {
                login: function () {
                    this.$http.post(this.url, this.user).then( (response) => {
                        if(response.body.success){
                            location.href = response.body.redirect_url;
                        }else{
                            this.$set(this, 'errors', response.data);
                        }

                    }, (response) => {
                        // error callback
                        this.$set(this, 'errors', response.body.message);
                    })
                }
            }
        })


    </script>

@stop