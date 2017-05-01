Vue.component('otp', {
   template: "#verifymob-template",
    props:['url', 'user', 'message'],
    data:function() {
       return{
           message: this.message,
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
                    location.href = response.body.redirectUrl;
                }else{
                    this.$set(this, 'validationErrors', response.data);
                }

            }, (response) => {
                // error callback
                this.$set(this, 'validationErrors', response.body.message);
            })
        }
    }
});