Vue.component('otp', {
   template: "#verifymob-template",
    props:['url', 'message', 'status','code'],
    data:function() {
       return{
           user:{},
           // array to hold form errors
           errors: [],
           validationErrors:{}
       }
    },
    methods: {
        submit: function () {
            this.validationErrors={};
            //code is email verification code sending ahead for identifying user
            this.user.code=this.code;
            this.$http.post(this.url, this.user).then( (response) => {
                if(response.body.success){
                    location.href = response.body.redirectUrl;
                }else{
                    if(response.status==422){
                        this.validationErrors = response.body;
                    }
                }

            }, (response) => {
                // error callback
                if(response.status==422){
                    this.validationErrors = response.body;
                }
            })
        }
    }
});