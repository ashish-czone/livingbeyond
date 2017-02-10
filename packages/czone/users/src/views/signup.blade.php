@extends('frontend::layouts.default')
@section('content')
<div class="container outer_wraper">
   <div class="center_wraper">
     <div class="row" id="signup-container">
         <div class="col-md-12">
                <h3 class="heading">Sign Up</h3>
             <form method="POST" @submit.prevent="signup">
                <div>@{{ message }}</div>

      <br>
                <div class="input-group">
                    <div class="input-group-addon">
                        <span class="glyphicon glyphicon-user"></span>
                    </div>
                    <input class="form-control" maxlength="100" name="name" placeholder="Name *" type="text" v-model="user.name">

                </div>


                <div class="input-group">
                    <div class="input-group-addon">
                        <span class="glyphicon glyphicon-envelope"></span>
                    </div>
                    <input class="form-control" id="" name="email" placeholder="Email *" type="text" v-model="user.email">

                </div>
                <div class="input-group">

                    <div class="input-group-addon">
                        <span class="glyphicon glyphicon-phone"></span>
                    </div>
                    <input class="form-control" maxlength="100" name="mobile" placeholder="Mobile *" type="text" v-model="user.mobile">

                </div>

                <div class="input-group">

                    <div class="input-group-addon">
                        <span class="glyphicon glyphicon-lock"></span>
                    </div>
                    <input class="form-control" id="" name="password" placeholder="Password *" type="password" v-model="user.password">

                </div>
                <div class="input-group">
                    <div class="input-group-addon">
                        <span class="glyphicon glyphicon-lock"></span>
                    </div>
                    <input class="form-control" id="" name="password_confirmation" placeholder="Confirm Password *"
                     type="password" v-model="user.password_confirmation">

                </div>

                <button type="submit" class="btn btn-default btn-block">Sign Up</button>

             <div class="signin">
                 <p>Already a member<span class="login"><a href="<?php echo route('login');?>" >Sign In</a></span></p>
             </div>
             </form>

         </div>
     </div>
   </div>
</div>
@stop

@section('script')

    <script>
        new Vue({
            el: '#signup-container',
            data: {
                user: {},
                url: '{!! route("registration.store") !!}',
                message: '',
                // array to hold form errors
                errors: [],
            },
            methods: {
                signup: function () {
                    this.$http.post(this.url, this.user).then( (response) => {
                        if(response.body.success){
                            this.user = {};
                            this.message = 'A verification link has been sent to your email, please check.';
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