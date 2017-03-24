Vue.component('adminlogin',{
    template: "#admin-login-template",
    props:['url'],
    data: function(){
        return {
            user: {},
            // array to hold form errors
            errors: [],
        }
    },
    methods: {
        login: function () {
            this.$http.post(this.url, this.user).then( (response) => {
                if(response.body.success){
                    location.href = response.body.redirect_url;
                }else{
                    this.$set(this, 'errors', response.data);
                }

            }, (response) => {
                // error callback
                this.$set(this, 'errors', response.body.message);
            })
        }
    }
});