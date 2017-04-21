Vue.component('signup', {
    template: '#signup-template',
    props: ['url'],
    data: function(){
        return{
            user: {salutation:"mr"},
            message: '',
            // array to hold form errors
            errors: [],
            validationErrors:{}
        }
    },
    methods: {
        signup: function () {
            this.validationErrors ={};
            this.$http.post(this.url, this.user).then( (response) => {

                if(response.body.success){
                    this.user = {};
                    //this.message = 'Registration successfull please login';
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
