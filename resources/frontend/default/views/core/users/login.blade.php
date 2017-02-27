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

            <div class=" col-md-9">
                <!--  <h3 class="heading">USER LOGIN </h3>-->
                <section class="form-heading">
                    <h4 class="text-center">Log In</h4>
                </section>
                <form method="POST" @submit.prevent="login" class="form-horizontal">
                    <fieldset class="padding-fieldset form-background">
                        <div class="row">
                            <div class="col-md-offset-1 col-md-10">
                                <div class="alert alert-danger js-error" style="display: none; text-align: left;font-size: 13px;"></div>
                                <div class="form-group">
                                    <label class="control-label col-md-2" for="email">Email:</label>
                                    <div class="col-md-10">
                                        <input class="form-control " id="email" name="email" placeholder="Email *" type="text" v-model="user.email">
                                    </div>
                                </div>


                                <div class="form-group">
                                    <label class="control-label col-md-2" for="password">Password:</label>
                                    <div class="col-md-10">
                                        <input class="form-control" id="password" name="password" placeholder="Password *" type="password" v-model="user.password">
                                    </div>

                                </div>
                                <div class="form-group">
                                    <div class="col-md-offset-2 col-md-3">
                                        <div class="checkbox">
                                            <label class="checkbox" for="remember"><input type="checkbox" class="form-check-input" id="remember"> Remember me?</label>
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
                                    <div class="col-md-offset-2 col-md-10 margin-top">
                                        <p class="signin">Don't Have Account
                            <span class="login"><a href="<?php echo route('registration');?>" >
                                    Sign Up</a>
                            </span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </fieldset>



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
