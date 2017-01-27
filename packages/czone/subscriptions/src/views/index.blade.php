@extends('frontend::layouts.default')
@section('content')
    <div id="subscription-grid">
@{{ subscription }}
        <form method="POST" @submit.prevent="subscribe">
        <table class="table table-bordered">
            <thead>
            <tr>
                <th>Select</th>
                <th>Subscription</th>
                <th>Duration Type</th>
                <th>Type</th>
                <th>Price</th>
            </tr>
            </thead>
            <tbody>

            <tr v-for="(subscriptionType, index) in subscriptionTypes">

                <td><input name="subscription_type_id" type="radio" :value="subscriptionType.subscription_type_id" v-model="subscription.subscription_type_id"> </td>
                <td> @{{ subscriptionType.title }}</td>
                <td> @{{ durationTypes[subscriptionType.duration_type] }}</td>
                <td> @{{ subscriptionType.duration }}</td>
                <td>Rs. @{{ subscriptionType.amount }}</td>

            </tr>

            <tr><td colspan="5"><button type="submit" class="btn btn-primary btn-block btn-flat js-submit">Submit</button></td></tr>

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
                durationTypes: {!! $durationTypes or '' !!},
                url: '{!! route("order.store") !!}',
                subscription: {},
                // array to hold form errors
                errors: [],
            },
            methods: {
                subscribe: function () {
                    this.$http.post(this.url, this.subscription).then( (response) => {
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