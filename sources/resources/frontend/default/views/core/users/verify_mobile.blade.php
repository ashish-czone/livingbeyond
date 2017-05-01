@extends('theme.layouts.inner_layout')
@section('content')

<template id="verifymob-template">
    <div class="row">

        <?php
        //-- including common side menu
        echo view('core.users.side_menu');
        //--
        ?>

        <div class="col-md-9 center-blocked">
            <div v-html="message"></div>
        <div class="col-md-9 col-centered">
            <section class="form-heading">
                <h4 class="text-center">Verify OTP</h4>
            </section>
            <div v-if="user.status=='pending'">
                <form method="POST" @submit.prevent="submit" class="form-horizontal">

                    <div class="input-group">
                        <div class="input-group-addon">
                            <span class="glyphicon glyphicon-user">Please enter OTP</span>
                        </div>
                        <input class="form-control" maxlength="100" name="code" placeholder="OTP *" type="text" v-model="user.code">

                    </div>
                    <div class="form-group">
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-default btn-block">Submit</button>
                        </div>
                    </div>
                    <form>
            </div>

            <div v-else>
                Invalid Link
            </div>
        </div>

    </div>
</template>
<section id="login">
    <div class="container" id="verify-mobile">
        <otp url="<?php echo route("user.mobileVerification") ?>"
            :user='<?php echo json_encode($user) ?>'
             message="<?php echo $message; ?>"
        >
        </otp>
    </div>
</section>

@stop

@section('script')

    <script>
        new Vue({
            el: '#verify-mobile',
        });
    </script>

@stop