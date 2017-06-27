Vue.component('subscription',{
    template: '#subscription-template',
    props: ['usr', 'subscriptionTypes', 'url'],
    data:function() {
        return {
            // array to hold form errors
            errors: {},
            validationErrors: {},
            user: this.usr,
            subscription_request:{
                subscription_id:-1,

                phone: $this.user.mobile,
                postal_code:this.user.pin,
                account_id:  24723,
                currency: 'INR',
                mode: 'LIVE',
                channel: 10
            }
        }
    },
    created: function(){
        /*this.$set(this.user, 'phone', this.user.mobile);
        this.$set(this.user, 'postal_code', this.user.pin);
        this.$set(this.user, 'channel', 10);
        this.$set(this.user, 'mode', 'live');
        this.$set(this.user, 'currency', 'INR');
        this.$set(this.user, 'account_id', 24723);*/
    },
    methods: {
        setCountryFullName: function(event) {
                val = event.target.textContent; // example: One
            this.$set(this.user, 'countryFullName', val);
        },

        subscribe: function (){

            this.validationErrors={};
            this.user.tnc   =  this.user.tnc ? this.user.tnc : null;

            this.$http.post(this.url, this.user).then( (response) => {
                //console.log(response);
                if(response.body.success){
                    location.href = response.body.redirect_url;
                }else{
                    this.$set(this, 'validationErrors', response.body);
                }

            }, (response) => {
                // error callback
                console.log('fail ',response);
                if(response.status==422){
                    this.$set(this, 'validationErrors', response.body);
                }
            })
        }
    }
});