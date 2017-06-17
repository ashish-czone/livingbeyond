Vue.component('login', {
    template: "#login-template",
    props:[],
    data: function(){
        return {
            user: {},
            // array to hold form errors
            errors: [],
            validationErrors:{}
        }
    },
    mounted() {
        setTimeout(
            () => {


            },
            2500
        );
    },
    methods: {
        login: function () {
            this.validationErrors={};
            this.$http.post(this.url, this.user).then( (response) => {
                if(response.body.success){
                    try{
                        myapp.sendRegistrationToken(response.body.user.id);

                    }catch (e){

                    }

                    location.href = response.body.redirect_url;
                }else{
                    if(response.status==422){
                        this.$set(this, 'validationErrors', response.data);
                    }
                }

            }, (response) => {
                // error callback
                if(response.status==422){
                    this.$set(this, 'validationErrors', response.data);
                }

            })
        }
    }
});
