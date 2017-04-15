Vue.component('forgotpwd',{
    template: "#forgot-template",
    props: ['url'],
    data: function(){
        return {
            user: {},
            message: '',
            // array to hold form errors
            errors: [],
            validationErrors:{}
        }
    },

    methods: {
        submit: function () {
            this.validationErrors={};
            this.$http.post(this.url, this.user).then( (response) => {
                if(response.body.success){
                    this.user = {};
                    this.message = 'Please check your email.'
                }else{
                    this.message = response.body.message;
                }

            }, (response) => {
                // error callback
                //this.$set(this, 'errors', response.body.message);
                if(response.status==422){
                    this.validationErrors = response.body;
                }

            })
        }
    }

});