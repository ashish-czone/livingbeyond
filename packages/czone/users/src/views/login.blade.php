@extends('frontend::layouts.inner_layout')
@section('content')

<div class="container outer_wraper ">
    <div class="center_wraper">
        <div class="row" id="login-container">
            <div class="col-md-12">
                <h3 class="heading">USER LOGIN </h3>

                <form method="POST" @submit.prevent="login">
                <div class="alert alert-danger js-error" style="display: none; text-align: left;font-size: 13px;"></div>
                <br>

                <div class="input-group">
                    <div class="input-group-addon">
                         <span class="glyphicon glyphicon-user"></span>
                    </div>

                      <input class="form-control " id="" name="email" placeholder="Email *" type="text" v-model="user.email">


                </div>


                <div class="input-group">
                    <div class="input-group-addon">
                         <span class="glyphicon glyphicon-lock"></span>
                    </div>
                    <input class="form-control" id="" name="password" placeholder="Password *" type="password" v-model="user.password">

                </div>
                <div class="form-check form-check-inline">
                    <label class="form-check-label pull-left">
                        <input type="checkbox" class="form-check-input"> Remember me?

                    </label>
                </div>
                <span class="pull-right forgot"><a href="{{route('user.forgotPassword')}}">Forgot Password</a></span>
                <button type="submit" class="btn btn-default btn-block">Submit</button>

                </form>

                <div class="signin">
                    <p>Don't Have Account<span class="login"><a href="<?php echo route('registration');?>" >Sign Up</a></span></p>
                </div>

            </div>
        </div>
    </div>
    </div>

@stop

@section('script')

    <script>
        new Vue({
            el: '#login-container',
            data: {
                user: {},
                url: '{!! route("login.store") !!}',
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
