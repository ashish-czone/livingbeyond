@extends('frontend::layouts.default')
@section('content')

<div id="change-password-container">

    <h1><small>CHANGE PASSWORD</small></h1>
    <div id="someDivToDisplayErrors" class="alert alert-danger" style="display: none; text-align: left;font-size: 13px;"></div>

    <form method="POST" @submit.prevent="submit">
        <div class="form-group">
            <label for="email" class="col-md-4 control-label">Current Password</label>

            <div class="col-md-6">
                <input  type="password" class="form-control" v-model="user.current_password" value="" >

            </div>
        </div>


        <div class="form-group">
            <label for="password" class="col-md-4 control-label">New Password</label>

            <div class="col-md-6">
                <input id="password" type="password" class="form-control" v-model="user.password" >
            </div>
        </div>

        <div class="form-group">
            <label for="password-confirm" class="col-md-4 control-label">Confirm Password</label>
            <div class="col-md-6">
                <input id="password-confirm" type="password" class="form-control" v-model="user.password_confirmation" >

            </div>
        </div>

        <div class="form-group">
            <div class="col-md-6 col-md-offset-4">
                <button type="submit" class="btn btn-primary js-change-password">
                    Change Password
                </button>
            </div>
        </div>
    </form>

</div>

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