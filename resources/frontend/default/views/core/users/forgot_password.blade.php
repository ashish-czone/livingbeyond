@extends('theme.layouts.inner_layout')
@section('content')
<section id="login">
    <div class="container">

        <div class="row" id="forgot-password">
            <?php
            //-- including common side menu
            echo view('core.users.side_menu');
            //--
            ?>

            <div class="col-md-9">
                <div class="row"><div class="col-md-offset-2 col-md-10"> <h3 class="heading">Reset Password</h3></div></div>
                <form method="POST" @submit.prevent="submit" class="form-horizontal">

                    <div class="form-group">
                        <label class="control-label col-md-2">Enter Your Email:</label>
                        <div class="col-md-10">
                            <input id="email" type="text" class="form-control" name="email" placeholder="Enter your email *" v-model="user.email">
                        </div>

                    </div>

                    <div class="form-group">
                        <div class="col-md-offset-2 col-md-3">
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