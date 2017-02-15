@extends('frontend.layouts.inner_layout')
@section('content')
<section id="login">
    <div class="container">
        <div class="row"><div class="col-md-12"> <h3 class="heading">Reset Password</h3></div></div>
        <div class="row" id="forgot-password">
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
                <form method="POST" @submit.prevent="submit" class="form-horizontal">

                    <div class="form-group">
                        <label class="control-label col-md-2">Enter Your Email:</label>
                        <div class="col-md-10">
                            <input id="email" type="text" class="form-control" name="email" placeholder="Enter your email *" v-model="user.email">
                        </div>

                    </div>

                    <div class="form-group">
                        <div class="col-md-offset-2 col-md-10">
                            <button type="submit" class="btn btn-default btn-block">Reset Password</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

</section>
@stop

@section('script')

    <script>
        new Vue({
            el: '#forgot-password',
            data: {
                user: {},
                url: '{!! route("user.forgotPassword") !!}',
                message: '',
                // array to hold form errors
                errors: [],
            },
            methods: {
                submit: function () {
                    this.$http.post(this.url, this.user).then( (response) => {
                        if(response.body.success){
                            this.user = {};
                            this.message = 'Please check your email.'
                        }else{
                            this.message = response.body.message;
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