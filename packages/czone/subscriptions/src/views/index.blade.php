@extends('frontend::layouts.default')
@section('content')
 <div class="container">
    <h3 class="heading">Subscription </h3>
    <div id="subscription-grid">

        <form method="POST" @submit.prevent="subscribe" class="form-group form">
         <table class="table table-bordered table-responsive">
            <tbody>
            <tr>
                <td>
                    <div class="input-group">
                    <div class="input-group-addon "><span class="glyphicon glyphicon-user"></span></div>
                    <input class="form-control " id="" placeholder="Name:*" type="text" v-model="user.name"></div>
                </td>
                <td>
                    <div class="input-group">
                        <div class="input-group-addon"><span class="glyphicon glyphicon-user"></span> </div>
                        <input class="form-control " id="" name="fathers_name" placeholder="Father's Name:*" type="text"                                     v-model="user.father">

                    </div>
                </td>
            </tr>

            <tr>

                <td>
                    <div class="input-group">
                     <div class="input-group-addon"><span class="glyphicon glyphicon-envelope"></span> </div>
                     <input class="form-control " id="" name="email" placeholder="Email:*" type="text" v-model="user.email">
                    </div>
                </td>
                <td>
                    <div class="input-group">
                    <div class="input-group-addon"><span class="glyphicon glyphicon-phone"></span> </div>
                    <input class="form-control " id="" name="mobile" placeholder="Phone:*" type="text" v-model="user.mobile">
                    </div>
                </td>
            </tr>

            <tr>
                <td>
                    <div class="input-group">
                    <div class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span> </div>
                    <input class="form-control " id="" name="date_of_birth" placeholder="Date Of Birth:*" type="text" v-model="user                   .date_of_birth">
                    </div>
                </td>
                <td>
                    <div class="input-group">
                    <div class="input-group-addon"><span class="glyphicon glyphicon-pencil"></span> </div>
                    <input class="form-control " id="" name="pan" placeholder="PAN Card No.*" type="text" v-model="user.pan">
                    </div>
                </td>
            </tr>

            <tr>
                <td colspan="2">
                    <div class="input-group">
                    <div class="input-group-addon"><span class="glyphicon glyphicon-pencil"></span> </div>
                    <input class="form-control " id="" name="aadhaar" placeholder="Aadhaar Card No.*" type="text" v-model="user
                    .aadhaar">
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

            <tr><td colspan="3"><button type="submit" class="btn btn-primary btn-block btn-flat js-submit">Submit</button></td></tr>

            </tbody>
        </table>
        </form>

    </div>

 </div>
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