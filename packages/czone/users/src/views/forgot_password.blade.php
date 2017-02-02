@extends('frontend::layouts.default')
@section('content')

<div class="container cont">
    <div class="center_wraper" id="forgot-password">

       <h3 class="heading">forgot password</h3>
         <div id="someDivToDisplayErrors" class="alert alert-danger" style="display: none; text-align: left;font-size: 13px;"></div>

          <br>
        <form method="POST" @submit.prevent="submit">

       <div class="input-group">
            <div class="input-group-addon">
                <span class="glyphicon glyphicon-envelope"></span>

            </div>

                <input id="email" type="text" class="form-control" name="email" placeholder="Enter your email *" v-model="user.email">

        </div>



                <button type="submit" class="btn btn-default btn-block">
                     Reset Password
                </button>

        </form>
    </div>
</div>
@stop

@section('script')

    <script>
        new Vue({
            el: '#forgot-password',
            data: {
                user: {},
                url: '{!! route("user.forgotPassword") !!}',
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