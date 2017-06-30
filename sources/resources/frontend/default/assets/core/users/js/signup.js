Vue.component('signup', {
    template: '#signup-template',
    props: ['url', 'resendVerificationUrl'],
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
                    var url = this.routeUrl(this.resendVerificationUrl, {EMAIL: this.user.email});
                    this.registeredSuccessfully=response.body.success
                    this.message = "We have sent a verification link on your e-mail ID. Please click on the link to complete the registration process. If you haven’t received the mail, please check Junk/Spam folder or click <a href='"+url+"'>here</a> to resend.";
                    this.user = {};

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
