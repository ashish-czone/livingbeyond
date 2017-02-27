@extends('theme.layouts.inner_layout')
@section('content')
<section id="login">
    <div class="container">

        <div id="change-password-container" class="row">
            <?php
            //-- including common side menu
            echo view('core.users.side_menu');
            //--
            ?>
            <div class="col-md-9">
                <div class="row"><div class=" col-md-offset-2 col-md-10"> <h3 class="heading">Reset Password</h3></div></div>
                <div id="someDivToDisplayErrors"></div>

                <form method="POST" @submit.prevent="submit" class="form-horizontal">
                    <fieldset class="padding-fieldset form-background">
                        <div class="row">
                            <div class="col-md-offset-1 col-md-10">
                                <div class="form-group">
                                    <label class="control-label col-md-2" for="currentpassword">Current Password</label>
                                    <!--<label for="email" class="col-md-4 control-label">Current Password</label>-->
                                    <div class="col-md-10">
                                        <input  type="password" class="form-control" v-model="user.current_password" value=""  placeholder="Current Password *" id="currentpassword">
                                    </div>

                                </div>
                                <div class="form-group">
                                    <!-- <label for="password" class="col-md-4 control-label">New Password</label>-->
                                    <label class="control-label col-md-2" for="newpassword">New Password:</label>
                                    <div class="col-md-10">
                                        <input id="newpassword" type="password" class="form-control" v-model="user.password"  placeholder="New Password *">
                                    </div>

                                </div>
                                <div class="form-group">
                                    <!--<label for="password-confirm" class="col-md-4 control-label">Confirm Password</label>-->
                                    <label class="control-label col-md-2" for="confirmpassword">Confirm Password:</label>
                                    <div class="col-md-10">
                                        <input id="confirmpassword" type="password" class="form-control" v-model="user.password_confirmation" placeholder="Confirm Password *" >
                                    </div>

                                </div>
                                <div class="form-group">
                                    <div class="col-md-offset-2 col-md-3">
                                        <button type="submit" class="btn btn-default btn-block js-change-password">
                                            Change Password
                                        </button>
                                    </div></div>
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
            el: '#change-password-container',
            data: {
                user: {},
                url: '{!! route("changePassword.store") !!}',
                // array to hold form errors
                errors: [],
            },
            methods: {
                submit: function () {
                    this.$http.post(this.url, this.user).then( (response) => {
                        if(response.body.success){
                            this.user = {};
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