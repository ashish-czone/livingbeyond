@extends('frontend::layouts.default')
@section('content')
    <h3 class="heading">Subscription </h3>
    <div id="subscription-grid">

        <form method="POST" @submit.prevent="subscribe">
        <table class="table table-bordered">
            <thead>
            <tr>
                <td><input class="form-control " id="" placeholder="Name" type="text" v-model="user.name"></td>
            </tr>
            <tr>
                <td><input class="form-control " id="" name="fathers_name" placeholder="Father's Name" type="text" v-model="user.father"></td>
            </tr>
            <tr>
                <td><input class="form-control " id="" name="email" placeholder="Email *" type="text" v-model="user.email"></td>
            </tr>
            <tr>
                <td><input class="form-control " id="" name="mobile" placeholder="Phone" type="text" v-model="user.mobile"></td>
            </tr>
            <tr>
                <td><input class="form-control " id="" name="date_of_birth" placeholder="Date Of Birth *" type="text" v-model="user.date_of_birth"></td>
            </tr>
            <tr>
                <td><input class="form-control " id="" name="pan" placeholder="PAN *" type="text" v-model="user.pan"></td>
            </tr>
            <tr>
                <td><input class="form-control " id="" name="aadhaar" placeholder="Aadhaar *" type="text" v-model="user.aadhaar"></td>
            </tr>
            <tr>
                <th>Select</th>
                <th>Subscription</th>
                <th>Price</th>
            </tr>
            </thead>
            <tbody>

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