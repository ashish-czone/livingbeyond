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
        <div class="col-md-9 col-centered">
            <section class="form-heading">
                <h4 class="text-center">Verify OTP</h4>
            </section>
            <div v-if="user">
                <form method="POST" @submit.prevent="submit" class="form-horizontal">

                    <div class="input-group">
                        <div class="input-group-addon">
                            <span class="glyphicon glyphicon-user">Please enter OTP</span>
                        </div>
                        <input class="form-control" maxlength="100" name="code" placeholder="OTP *" type="text" v-model="user.code">

                    </div>

                    <button type="submit" class="btn btn-default">Submit</button>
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