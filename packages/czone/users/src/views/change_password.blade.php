@extends('frontend::layouts.default')
@section('content')

<div id="change-password-container" class="container outer_wraper">

    <div class="center_wraper">
    <h3 class="heading">CHANGE PASSWORD</h3>
    <div id="someDivToDisplayErrors" class="alert alert-danger" style="display: none; text-align: left;font-size: 13px;"></div>

    <form method="POST" @submit.prevent="submit">
        <div class="input-group">
            <div class="input-group-addon">
                <span class=" glyphicon glyphicon-lock"></span>

            </div>
            <!--<label for="email" class="col-md-4 control-label">Current Password</label>-->


                <input  type="password" class="form-control" v-model="user.current_password" value=""  placeholder="Current Password *">


        </div>


        <div class="input-group">
           <!-- <label for="password" class="col-md-4 control-label">New Password</label>-->

            <div class="input-group-addon">
                <span class="glyphicon glyphicon-lock"></span>
            </div>
                <input id="password" type="password" class="form-control" v-model="user.password"  placeholder="New Password *">

        </div>

        <div class="input-group">
            <!--<label for="password-confirm" class="col-md-4 control-label">Confirm Password</label>-->
            <div class="input-group-addon">
                <span class="glyphicon glyphicon-lock"></span>
                </div>
                <input id="password-confirm" type="password" class="form-control" v-model="user.password_confirmation" placeholder="Confirm Password *" >


        </div>



                <button type="submit" class="btn btn-default btn-block js-change-password">
                    Change Password
                </button>


     </form>
    </div>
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