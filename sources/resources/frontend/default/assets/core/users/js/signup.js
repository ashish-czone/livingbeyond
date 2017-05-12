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
                    this.message = 'Registration successfull, A verification link has been sent to your email, please check.';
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
