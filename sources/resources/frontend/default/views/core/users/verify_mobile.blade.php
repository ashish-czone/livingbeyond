@extends('theme.layouts.inner_layout')
@section('content')

<template id="verifymob-template">
    <div class="row">

        <?php
        //-- including common side menu
        echo view('core.users.side_menu');
        //--
        ?>

        <div class="col-md-9 col-centered">
            <validation-errors :messages="validationErrors"></validation-errors>
            <div v-html="message"></div>
        <div class="col-md-12 col-centered">
            <section class="form-heading">
                <h4 class="text-center">Verify OTP</h4>
            </section>
            <div v-if="status=='pending'">
                <form method="POST" @submit.prevent="submit" class="form-horizontal">
                    <fieldset class="padding-fieldset form-background">
                        <div class="col-md-offset-1 col-md-10">
                            <div class="form-group">
                                <label class="control-label col-md-3">
                                    Please Enter OTP
                                </label>
                                <div class="col-md-9">
                                    <input class="form-control" maxlength="100" name="code" placeholder="OTP *" type="text" v-model="user.otp"></div>

                            </div>
                            <div class="form-group">
                                <div class="col-md-offset-3 col-md-3">
                                    <button type="submit" class="btn btn-default btn-block">Submit</button>
                                </div>
                            </div>
                        </div>
                    </fieldset>
                    <form>
            </div>

            <div v-else>
                Invalid Link
            </div>
    </div>
</template>
<section id="login">
    <div class="container" id="verify-mobile">
        <otp url="<?php echo route("user.mobileVerification") ?>"
             message="<?php echo isset($message)?$message:''; ?>"
             status="<?php echo isset($status)?$status:NULL; ?>"
             code="<?php echo isset($code)?$code:NULL ?>"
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