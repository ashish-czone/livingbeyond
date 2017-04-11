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
            this.$http.post(this.url, this.user).then( (response) => {
                if(response.body.success){
                    location.href = response.body.redirect_url;
                }else{
                    this.$set(this, 'validationErrors', response.data);
                }

            }, (response) => {
                // error callback
                this.$set(this, 'validationErrors', response.data);
            })
        }
    }
});
