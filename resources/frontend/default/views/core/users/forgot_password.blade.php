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

            <div class="col-md-offset-1 col-md-7 form-background">
                <fieldset class="padding-fieldset heading-margin-top">
                <div class="row"><div class="col-md-offset-3 col-md-9"> <h3 class="heading">Reset Password</h3></div></div>
                </fieldset>
                <form method="POST" @submit.prevent="submit" class="form-horizontal">
                    <fieldset class="padding-fieldset">
                    <div class="row">
                        <div class="form-group">
                            <label class="control-label col-md-3" for="enteryouremail">Enter Your Email:</label>
                            <div class="col-md-9">
                                <input id="enteryouremail" type="text" class="form-control" name="email" placeholder="Enter your email *" v-model="user.email" aria-invalid="enteryouremail">
                            </div>

                        </div>
                        <div class="form-group heading-margin-bottom">
                            <div class="col-md-offset-3 col-md-3">
                                <button type="submit" class="btn btn-default">Reset Password</button>
                            </div>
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