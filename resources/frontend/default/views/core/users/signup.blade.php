@extends('theme.layouts.inner_layout')
@section('content')

<section id="login">
    <div class="container">

        <div class="row" id="sign-up">

            <?php
            //-- including common side menu
            echo view('core.users.side_menu');
            //--
            ?>
            <div class="col-md-offset-1 col-md-7 form-background">
                <fieldset class="padding-fieldset heading-margin-top">
                <div class="row"><div class="col-md-offset-2 col-md-10"> <h3 class="heading">Sign Up</h3></div></div>
                </fieldset>
                <form method="POST" @submit.prevent="signup" class="form-horizontal">
                    <fieldset class="padding-fieldset">
                    <div class="row">
                        <div class="form-group">
                            <label class="control-label col-md-2" for="username">User Name:</label>
                            <div class="col-md-10">
                                <input class="form-control"  maxlength="100" name="name" placeholder="Name *" type="text" v-model="user.name" id="username">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-2" for="email">Email:</label>
                            <div class="col-md-10">
                                <input class="form-control" id="email" name="email" placeholder="Email *" type="text" v-model="user.email">
                            </div>

                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-2" for="mobileno">Mobile No:</label>
                            <div class="col-md-10">
                                <input class="form-control" maxlength="100" name="mobile" placeholder="Mobile *" type="text" v-model="user.mobile" id="mobileno">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-2" for="password">Password:</label>
                            <div class="col-md-10">
                                <input class="form-control" id="password" name="password" placeholder="Password *" type="password" v-model="user.password">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-2" for="confirmpassword">Confirm Password:</label>
                            <div class="col-md-10">
                                <input class="form-control" id="confirmpassword" name="password_confirmation" placeholder="Confirm Password *"
                                       type="password" v-model="user.password_confirmation">
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-offset-2 col-md-3">
                                <button type="submit" class="btn btn-default">Sign Up</button>
                            </div>
                        </div>
                    </div>
                    </fieldset>
                    <fieldset class="padding-fieldset heading-margin-bottom">
                    <div class="row">
                    <div class="col-md-offset-2 col-md-10">
                        <p class="signin">Already a member<span class="login"><a href="<?php echo route('login');?>" >Sign In</a></span></p>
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