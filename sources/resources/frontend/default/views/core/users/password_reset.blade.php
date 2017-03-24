@extends('theme.layouts.inner_layout')
@section('content')
<template id="resetpassword-template">
    <div class="row">
        <?php
        //-- including common side menu
        echo view('core.users.side_menu');
        //--
        ?>
        <div class="col-md-9">
            <section class="form-heading">
                <h4 class="text-center">RESET PASSWORD</h4>
            </section>
            <div>

                <div v-if="user">
                    <div>@{{ message }}</div>
                    <form method="POST" @submit.prevent="submit">

                        <div class="form-group">
                            <label for="password" class="col-md-4 control-label" form="password">Password</label>

                            <div class="col-md-6">
                                <input id="password" type="password" class="form-control" name="password" v-model="user.password">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="password-confirm" class="col-md-4 control-label" form="confirmpassword">Confirm Password</label>
                            <div class="col-md-6">
                                <input id="confirmpassword" type="password" class="form-control" name="password_confirmation" v-model="user.password_confirmation">

                            </div>
                        </div>

                        <div class="form-group">
                            <div class="col-md-3 col-md-offset-2">
                                <button type="submit" class="btn btn-primary btn-block js-reset-password">
                                    Reset Password
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
                <div v-else>
                    Invalid Link.
                </div>
            </div>
        </div>
    </div>
</template>
<section>
    <div class="container" id="reset-password">
        <pwdreset url="<?php echo route("user.resetPassword.store") ?>"
                    :user='<?php echo json_encode($user) ?>'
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