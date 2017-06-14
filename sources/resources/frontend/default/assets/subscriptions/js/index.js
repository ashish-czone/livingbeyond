Vue.component('subscription',{
    template: '#subscription-template',
    props: ['usr', 'subscriptionTypes', 'url'],
    data:function() {
        return {
            // array to hold form errors
            errors: {},
            validationErrors: {},
            user: this.usr,
            subscription_id:-1
        }
    },
    methods: {
        subscribe: function () {

            this.validationErrors={};
            this.user.tnc   =  this.user.tnc ? this.user.tnc : null;

            this.$http.post(this.url, this.user).then( (response) => {
                console.log(response);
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