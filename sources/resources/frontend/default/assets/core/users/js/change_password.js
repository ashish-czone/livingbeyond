Vue.component('changepassword', {
    template:"#chgpwd-template",
    props:['url'],
    data: function() {
        return {
            user: {},
            // array to hold form errors
            errors: []
        }
    },
    methods: {
        submit: function () {
            this.$http.post(this.url, this.user).then( (response) => {
                if(response.body.success){
                    this.user = {};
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
