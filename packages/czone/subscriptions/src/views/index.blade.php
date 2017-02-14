@extends('frontend::layouts.inner_layout')
@section('content')
<section id="login">
    <div class="container">
        <h3 class="heading">Subscription </h3>
        <div class="row" id="subscription-grid">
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
                <form method="POST" @submit.prevent="subscribe" class="form-horizontal">
                    <table class="table table-bordered table-responsive">
                        <tbody>
                        <tr>
                            <td>
                                <div class="form-group">
                                    <label class="control-label col-md-2">Name:</label>
                                    <div class="col-md-10">
                                        <input class="form-control " id="" placeholder="Name:*" type="text" v-model="user.name"></div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="form-group">
                                    <label class="control-label col-md-2">Father's Name:</label>
                                    <div class="col-md-10">
                                        <input class="form-control " id="" name="fathers_name" placeholder="Father's Name:*" type="text"                                     v-model="user.father">
                                    </div>
                                </div>
                            </td>
                        </tr>

                        <tr>

                            <td>
                                <div class="form-group">
                                    <label class="control-label col-md-2">Email:</label>
                                    <div class="col-md-10">
                                        <input class="form-control " id="" name="email" placeholder="Email:*" type="text" v-model="user.email"></div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="form-group">
                                    <label class="control-label col-md-2">Mobile No.:</label>
                                    <div class="col-md-10">
                                        <input class="form-control " id="" name="mobile" placeholder="Phone:*" type="text" v-model="user.mobile"></div>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <div class="form-group">
                                    <label class="control-label col-md-2">Date of Birth:</label>
                                    <div class="col-md-10">
                                        <input class="form-control " id="" name="date_of_birth" placeholder="Date Of Birth:*" type="text" v-model="user .date_of_birth"></div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="form-group">
                                    <label class="control-label col-md-2">Pan Card No.:</label>
                                    <div class="col-md-10">
                                        <input class="form-control " id="" name="pan" placeholder="PAN Card No.*" type="text" v-model="user.pan"></div>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <div class="form-group">
                                    <label class="control-label col-md-2">Aadhar Card No.:</label>
                                    <div class="col-md-10">
                                        <input class="form-control " id="" name="aadhaar" placeholder="Aadhaar Card No.*" type="text" v-model="user .aadhaar"></div>
                                </div>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                    <table class="table table-bordered table-responsive">
                        <tbody>
                        <tr class="active">
                            <th>Select</th>
                            <th>Subscription</th>
                            <th>Price</th>
                        </tr>
                        </tbody>


                        <tr v-for="(subscriptionType, index) in subscriptionTypes">

                            <td><input name="subscription_type_id" type="radio" :value="subscriptionType.subscription_type_id" v-model="user.subscription_type_id"> </td>
                            <td> @{{ subscriptionType.title }}</td>
                            <td>Rs. @{{ subscriptionType.amount }}</td>

                        </tr>

                        <tr><td colspan="3"><button type="submit" class="btn btn-default btn-block">Submit</button></td></tr>

                        </tbody>
                    </table>
                </form>
            </div>

        </div>

    </div>
</section>
@stop

@section('script')

    <script>
        new Vue({
            el: '#subscription-grid',
            data: {
                subscriptionTypes: {!! $subscriptionTypes or '' !!},
                user: {!! $user or '' !!},
                url: '{!! route("order.store") !!}',
                // array to hold form errors
                errors: [],
            },
            methods: {
                subscribe: function () {
                    this.$http.post(this.url, this.user).then( (response) => {
                        if(response.body.success){
                            location.href = response.body.redirect_url;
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