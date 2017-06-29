@extends('theme.layouts.inner_layout')
@section('content')
<template id="resetpassword-template">
    <div class="row">
        <?php
        //-- including common side menu
        echo view('core.users.side_menu');
        //--
        ?>
        <div class="col-md-9 col-centered">
            <validation-errors :messages="validationErrors"></validation-errors>
            <section class="form-heading">
                <h4 class="text-center">RESET PASSWORD</h4>
            </section>
            <div>

                <div v-if="user">

                    <form method="POST" @submit.prevent="submit" class="form-horizontal">
                        <fieldset v-if="!message" class="padding-fieldset form-background">
                            <div class="row">
                                <div class="col-sm-offset-1 col-md-10">
                                    <div class="form-group">
                                        <label for="password" class="col-md-3 control-label" form="password">Password</label>

                                        <div class="col-md-9">
                                            <input id="password" type="password" class="form-control" name="password" v-model="user.password" placeholder="Password">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="password-confirm" class="col-md-3 control-label" form="confirmpassword">Confirm Password</label>
                                        <div class="col-md-9">
                                            <input id="password-confirm" type="password" class="form-control" name="password_confirmation" v-model="user.password_confirmation"
                                                   placeholder="Confirm Password">

                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="col-md-offset-3 col-md-3 ">
                                            <button type="submit" class="btn btn-default">
                                                Reset Password
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </fieldset>

                            <div v-else="" class="col-md-12 text-center password-reset" v-html="message"></div>

                    </form>
                </div>
                <div v-else>
                    Invalid Link.
                </div>
            </div>
        </div>
    </div>
</template>
<section id="login">
    <div class="container" id="reset-password">
        <pwdreset url="<?php echo route("user.resetPassword.store") ?>"
                    :user='<?php echo json_encode($user) ?>'
                  login-url="<?php echo route('login'); ?>"
        ></pwdreset>
    </div>
</section>
@stop

@section('script')

    <script>
        new Vue({
            el: '#reset-password'
        });

    </script>

@stop