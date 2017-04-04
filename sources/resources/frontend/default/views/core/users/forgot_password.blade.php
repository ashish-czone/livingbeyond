@extends('theme.layouts.inner_layout')
@section('content')
<template id="forgot-template">
    <div class="row">
        <?php
        //-- including common side menu
        echo view('core.users.side_menu');
        //--
        ?>

        <div class="col-md-9 col-centered">
            <section class="form-heading">
                <h4 class="text-center">RESET PASSWORD</h4>
            </section>
            <form method="POST" @submit.prevent="submit" class="form-horizontal">
                <fieldset class="padding-fieldset form-background">
                    <div v-if="errors" class="col-md-12">
                        <div v-for="(error,index) in errors">
                            <p v-if="error" class="alert alert-danger"> <a href="#" class="close" data-dismiss="alert">&times;</a>@{{ error[0] }}</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-offset-1 col-md-10">
                            <div class="form-group">
                                <label class="control-label col-md-3" for="enteryouremail">Enter Your Email:</label>
                                <div class="col-md-9">
                                    <input id="enteryouremail" type="text" class="form-control" name="email" placeholder="Enter your email *" v-model="user.email" aria-invalid="enteryouremail">
                                </div>

                            </div>
                            <div class="form-group">
                                <div class="col-md-offset-3 col-md-3">
                                    <button type="submit" class="btn btn-default">Reset Password</button>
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
    <div class="container" id="forgot-password">
        <forgotpwd url="<?php echo route("user.forgotPassword") ?>"></forgotpwd>
    </div>

</section>
@stop

@section('script')

    <script>
        new Vue({
            el: '#forgot-password',
        })
    </script>

@stop