@extends('frontend::layouts.inner_layout')
@section('content')

<section id="login">
    <div class="container">
        <h3 class="heading">Sign Up</h3>
        <div class="row" id="sign-up">
            <div class="col-md-3 nopadding">
                <div class="panel panel-default login-left-section">
                    <ul class="list-group list-unstyled">
                        <li><a href="http://172.16.0.228/czone/living_beyond/public/login">User Login</a></li>
                        <li><a href="http://172.16.0.228/czone/living_beyond/public/registration">User Sign Up</a></li>
                        <li><a href="http://172.16.0.228/czone/living_beyond/public/change-password">Change Password</a></li>
                        <li><a href="http://172.16.0.228/czone/living_beyond/public/subscription">Subscription</a></li>
                        <li><a href="http://172.16.0.228/czone/living_beyond/public/documents">Documents</a></li>
                        <li><a href="http://172.16.0.228/czone/living_beyond/public/">Logout</a></li>

                    </ul>
                </div>
            </div>

            <div class="col-md-9">
                <!-- <h3 class="heading">Sign Up</h3>-->
                <form method="POST" @submit.prevent="signup" class="form-horizontal">


                    <br>
                    <div class="form-group">
                        <label class="control-label col-md-2">User Name:</label>
                        <div class="col-md-10">
                            <input class="form-control" maxlength="100" name="name" placeholder="Name *" type="text" v-model="user.name">
                        </div>

                    </div>


                    <div class="form-group">
                        <label class="control-label col-md-2">Email:</label>
                        <div class="col-md-10">
                            <input class="form-control" id="" name="email" placeholder="Email *" type="text" v-model="user.email">
                        </div>

                    </div>
                    <div class="form-group">
                        <label class="control-label col-md-2">Mobile No:</label>
                        <div class="col-md-10">
                            <input class="form-control" maxlength="100" name="mobile" placeholder="Mobile *" type="text" v-model="user.mobile">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-md-2">Password:</label>
                        <div class="col-md-10">
                            <input class="form-control" id="" name="password" placeholder="Password *" type="password" v-model="user.password">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-md-2">Confirm Password:</label>
                        <div class="col-md-10">
                            <input class="form-control" id="" name="password_confirmation" placeholder="Confirm Password *"
                                   type="password" v-model="user.password_confirmation">
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-md-offset-2 col-md-10">
                            <button type="submit" class="btn btn-default btn-block">Sign Up</button>
                        </div>
                    </div>
                    <div class="col-md-offset-2 col-md-10 signin">
                        <p>Already a member<span class="login"><a href="<?php echo route('login');?>" >Sign In</a></span></p>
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
            el: '#signup-container',
            data: {
                user: {},
                url: '{!! route("registration.store") !!}',
                message: '',
                // array to hold form errors
                errors: [],
            },
            methods: {
                signup: function () {
                    this.$http.post(this.url, this.user).then( (response) => {
                        if(response.body.success){
                            this.user = {};
                            this.message = 'A verification link has been sent to your email, please check.';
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