@extends('theme.layouts.inner_layout')
@section('content')
<template id="signup-template">
    <div class="row">

        <?php
        //-- including common side menu
        echo view('core.users.side_menu');
        //--
        ?>
        <div class="col-md-9 col-centered">
            <validation-errors :messages="validationErrors"></validation-errors>
            <section class="form-heading">
                <h4 class="text-center">Sign Up </h4>
            </section>
            <div v-html="message"></div>
            <form v-if="registeredSuccessfully==0" method="POST" @submit.prevent="signup" class="form-horizontal">
                <fieldset class="padding-fieldset form-background">
                    <div class="row">
                        <div class="col-md-offset-1 col-md-10">
                            <div class="form-group">
                                <label class="control-label col-md-3" for="username">Name</label>
                                <div class="col-md-9 nopadding">
                                    <div class="col-xs-4 col-sm-3 col-md-3">
                                    <select class="form-control" v-model="user.salutation">
                                        <option value="mr">Mr.</option>
                                        <option value="mrs">Mrs.</option>
                                    </select>
                                    </div>
                                    <div class="col-xs-8 col-sm-9 col-md-9">
                                        <input class="form-control"  maxlength="100" name="name" placeholder="Name" type="text" v-model="user.name" id="username">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="email">Email</label>
                                <div class="col-md-9">
                                    <input class="form-control" id="email" name="email" placeholder="Email" type="text" v-model="user.email">
                                </div>

                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="mobileno">Mobile No.</label>
                                <div class="col-md-9">
                                    <input class="form-control" maxlength="100" name="mobile" placeholder="Mobile No." type="text" v-model="user.mobile" id="mobileno">
                                    <span>Note: Input your 10-digit mobile number WITHOUT any prefix. <br/>E.g. If your mobile no is 98XXX12345, enter as 98XXX12345 only
</span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="password">Password</label>
                                <div class="col-md-9">
                                    <input class="form-control" id="password" name="password" placeholder="Password" type="password" v-model="user.password">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="confirmpassword">Confirm Password</label>
                                <div class="col-md-9">
                                    <input class="form-control" id="confirmpassword" name="password_confirmation" placeholder="Confirm Password"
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
</template>
<section id="login">
    <div class="container" id="signup-container">
            <signup url="<?php echo route("registration.store") ?>"
                    resend-verification-url="<?php echo route('user.resendVerification', 'EMAIL') ?>"
            >

            </signup>
    </div>
</section>
@stop

@section('script')

    <script>
       var app = new Vue({
            el: '#signup-container',
        });
    </script>

@stop