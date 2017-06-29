Vue.component('signup', {
    template: '#signup-template',
    props: ['url', 'login_url'],
    data: function(){
        return{
            user: {salutation:"mr"},
            message: '',
            // array to hold form errors
            errors: [],
            validationErrors:{},
            registeredSuccessfully:0
        }
    },
    methods: {
        signup: function () {
            this.validationErrors ={};
            this.$http.post(this.url, this.user).then( (response) => {

                if(response.body.success){
                    this.user = {};
                    this.registeredSuccessfully=response.body.success
                    this.message = 'We have sent a verification link on your e-mail ID. Please click on the link to complete the registration process. If you haven’t received the mail, please check Junk/Spam folder or click here to resend.';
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
