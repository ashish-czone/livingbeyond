@extends('theme.layouts.inner_layout')
@section('content')

<template id="login-template">
    <div class="row">
        <flash-message></flash-message>
        <?php
        //-- including common side menu
        echo view('core.users.side_menu');
        //--
        ?>

        <div class=" col-md-9 col-centered">
            <!--  <h3 class="heading">USER LOGIN </h3>-->
            <section class="form-heading">
                <h4 class="text-center">Log In</h4>
            </section>
            <form method="POST" @submit.prevent="login" class="form-horizontal">
                <fieldset class="padding-fieldset form-background">
                    <div v-if="errors" class="col-md-12">
                        <div v-for="(error,index) in errors">
                            <p v-if="error" class="alert alert-danger"> <a href="#" class="close" data-dismiss="alert">&times;</a>@{{ error[0] }}</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-offset-1 col-md-10">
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
                                        <label class="checkbox" for="remember"><input type="checkbox" class="form-check-input" id="remember" v-model="user.remember_me" value="true"> Remember me?</label>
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
                                    <p class="signin">Don't Have Account ?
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
</template>

<section id="login">
    <div class="container" id="login-container">
            <login url="<?php echo route("login.store") ?>"
            ></login>
    </div>
</section>

@stop

@section('script')

    <script>
        new Vue({
            el: '#login-container',
        });
    </script>

@stop
