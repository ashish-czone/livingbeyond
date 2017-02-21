@extends('theme.layouts.inner_layout')
@section('content')
<section id="login">
<div class="container">

        <div class="row" id="login-container">
            <?php
            //-- including common side menu
            echo view('core.users.side_menu');
            //--
            ?>

            <div class="col-md-9">
              <!--  <h3 class="heading">USER LOGIN </h3>-->
                <div class="row">
                    <div class=" col-md-offset-2 col-md-10">
                        <h3 class="heading">Login</h3>
                    </div>
                </div>

                <form method="POST" @submit.prevent="login" class="form-horizontal">
                <div class="alert alert-danger js-error" style="display: none; text-align: left;font-size: 13px;"></div>
                <br>

                <div class="form-group">
                    <label class="control-label col-md-2">Email:</label>
                    <div class="col-md-10">
                      <input class="form-control " id="" name="email" placeholder="Email *" type="text" v-model="user.email">

                </div>


                </div>


                <div class="form-group">
                    <label class="control-label col-md-2">Password:</label>
                    <div class="col-md-10">
                    <input class="form-control" id="" name="password" placeholder="Password *" type="password" v-model="user.password">
                    </div>

                </div>
                <div class="form-group Remember-margin-left">
                    <div class="col-md-offset-2 col-md-2">
                        <div class="checkbox">
                        <lable><input type="checkbox" class="form-check-input"> Remember me?</lable>
                            <div class="forgot"><a href="{{route('user.forgotPassword')}}">Forgot Password</a></div>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <div class="col-md-offset-2 col-md-3">
                    <button type="submit" class="btn btn-default btn-block">Submit</button>
                    </div>
                </div>
                    <div class="form-group">
                        <div class="col-md-offset-2 col-md-10 signin">
                            <p>Don't Have Account
                            <span class="login"><a href="<?php echo route('registration');?>" >
                                    Sign Up</a>
                            </span>
                            </p>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>
</section>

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
