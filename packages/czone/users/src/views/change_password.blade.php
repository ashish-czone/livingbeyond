@extends('frontend::layouts.inner_layout')
@section('content')
<section id="login">
    <div class="container">
        <h3 class="heading">CHANGE PASSWORD</h3>
        <div id="change-password-container" class="row">
            <div class="col-md-3 nopadding">
                <div class="panel panel-default login-left-section">
                    <ul class="list-group list-unstyled">
                        <li><a href="http://172.16.0.228/czone/living_beyond/public/login">User Login</a></li>
                        <li><a href="http://172.16.0.228/czone/living_beyond/public/registration">User Sign Up</a></li>
                        <li><a href="http://172.16.0.228/czone/living_beyond/public/change-password">Change Password</a></li>
                        <li><a href="http://172.16.0.228/czone/living_beyond/public/subscription">Subscription</a></li>
                        <li><a href="http://172.16.0.228/czone/living_beyond/public/documents">Documents</a></li>
                        <li><a href="http://172.16.0.228/czone/living_beyond/public/">Logout</a></li>

                    </ul>
                </div>
            </div>
            <div class="col-md-9">
                <div id="someDivToDisplayErrors" class="alert alert-danger" style="display: none; text-align: left;font-size: 13px;"></div>

                <form method="POST" @submit.prevent="submit" class="form-horizontal">
                    <div class="form-group">
                        <label class="control-label col-md-2">Current Password</label>
                        <!--<label for="email" class="col-md-4 control-label">Current Password</label>-->
                        <div class="col-md-10">
                            <input  type="password" class="form-control" v-model="user.current_password" value=""  placeholder="Current Password *">
                        </div>

                    </div>


                    <div class="form-group">
                        <!-- <label for="password" class="col-md-4 control-label">New Password</label>-->
                        <label class="control-label col-md-2">New Password:</label>
                        <div class="col-md-10">
                            <input id="password" type="password" class="form-control" v-model="user.password"  placeholder="New Password *">
                        </div>

                    </div>

                    <div class="form-group">
                        <!--<label for="password-confirm" class="col-md-4 control-label">Confirm Password</label>-->
                        <label class="control-label col-md-2">Confirm Password:</label>
                        <div class="col-md-10">
                            <input id="password-confirm" type="password" class="form-control" v-model="user.password_confirmation" placeholder="Confirm Password *" >
                        </div>

                    </div>


                    <div class="form-group">
                        <div class="col-md-offset-2 col-md-10">
                            <button type="submit" class="btn btn-default btn-block js-change-password">
                                Change Password
                            </button>
                        </div></div>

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