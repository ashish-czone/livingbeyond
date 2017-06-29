Vue.component('pwdreset', {
    template: "#resetpassword-template",
    props:['url', 'user', 'loginUrl'],
    data: function(){
        return {
            message: null,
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
                    this.message = "Password reset successfully, <a href='"+this.loginUrl+"'>please login.</a>";
                }else{
                    this.message = response.body.message;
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
