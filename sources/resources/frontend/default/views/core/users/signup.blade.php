@extends('theme.layouts.inner_layout')
@section('content')

<section id="login">
    <div class="container">

        <div class="row" id="signup-container">

            <?php
            //-- including common side menu
            echo view('core.users.side_menu');
            //--
            ?>
            <div class="col-md-9">
                <section class="form-heading">
                    <h4 class="text-center">Sign Up </h4>
                </section>

                <form method="POST" @submit.prevent="signup" class="form-horizontal">
                    <fieldset class="padding-fieldset form-background">
                        <div class="row" v-if="message">
                            <h6>@{{ message }}</h6>
                        </div>
                    <div class="row">
                        <div class="col-md-offset-1 col-md-10">
                            <div class="form-group">
                                <label class="control-label col-md-3" for="username">User Name:</label>
                                <div class="col-md-9">
                                    <input class="form-control"  maxlength="100" name="name" placeholder="Name *" type="text" v-model="user.name" id="username">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="email">Email:</label>
                                <div class="col-md-9">
                                    <input class="form-control" id="email" name="email" placeholder="Email *" type="text" v-model="user.email">
                                </div>

                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="mobileno">Mobile No:</label>
                                <div class="col-md-9">
                                    <input class="form-control" maxlength="100" name="mobile" placeholder="Mobile *" type="text" v-model="user.mobile" id="mobileno">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="password">Password:</label>
                                <div class="col-md-9">
                                    <input class="form-control" id="password" name="password" placeholder="Password" type="password" v-model="user.password">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="confirmpassword">Confirm Password:</label>
                                <div class="col-md-9">
                                    <input class="form-control" id="confirmpassword" name="password_confirmation" placeholder="Confirm"
                                           type="password" v-model="user.password_confirmation">
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="col-md-offset-3 col-md-3">
                                    <button type="submit" class="btn btn-default">Sign Up</button>
                                </div>
                            </div>
                        </div>
                    </div>


                            <div class="row">
                                <div class="col-md-offset-1 col-md-10 margin-top">
                                    <div class="col-md-offset-3 col-md-9">
                                        <p class="signin">Already a member<span class="login"><a href="<?php echo route('login');?>" >Sign In</a></span></p>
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
       var app = new Vue({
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
                        //this.message = 'Registration successfull please login';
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