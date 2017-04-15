Vue.component('changepassword', {
    template:"#chgpwd-template",
    props:['url'],
    data: function() {
        return {
            user: {},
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
