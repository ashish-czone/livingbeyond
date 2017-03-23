Vue.component('forgotpwd',{
    template: "#forgot-template",
    props: ['url'],
    data: function(){
        return {
            user: {},
            message: '',
            // array to hold form errors
            errors: []
        }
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

});