@extends('theme.layouts.default')
@section('content')

    <h1><small>RESET PASSWORD</small></h1>
    <div id="reset-password">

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


@stop

@section('script')

    <script>
        new Vue({
            el: '#reset-password',
            data: {
                user: {!! $user or '' !!},
                url: '{!! route("user.resetPassword.store") !!}',
                message: '',
                // array to hold form errors
                errors: [],
            },
            methods: {
                submit: function () {
                    this.$http.post(this.url, this.user).then( (response) => {
                        if(response.body.success){
                            this.user = {};
                            this.message = 'Password reset successfully, please login.';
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