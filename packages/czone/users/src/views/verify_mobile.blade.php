@extends('frontend::layouts.default')
@section('content')

    <h1><small>Verify OTP</small></h1>
<div id="verify-mobile">

    <form method="POST" @submit.prevent="submit">

        <div class="input-group">
            <div class="input-group-addon">
                <span class="glyphicon glyphicon-user">Please enter OTP</span>
            </div>
            <input class="form-control" maxlength="100" name="code" placeholder="OTP *" type="text" v-model="user.code">

        </div>

        <button type="submit" class="btn btn-default btn-block">Submit</button>
        <form>
</div>

@stop

        @section('script')

            <script>
                new Vue({
                    el: '#verify-mobile',
                    data: {
                        user: {!! $user !!},
                        url: '{!! route("user.mobileVerification") !!}',
                        message: '',
                        // array to hold form errors
                        errors: [],
                    },
                    methods: {
                        submit: function () {
                            this.$http.post(this.url, this.user).then( (response) => {
                                if(response.body.success){
                                    location.href = response.body.redirectUrl;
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