Vue.component('login', {
    template: "#login-template",
    props:[],
    data: function(){
        return {
            user: {},
            // array to hold form errors
            errors: []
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
                if(response.status==422){
                    this.errors = response.body;
                }
                //console.log(document.getElementsByClassName('modal-body')[0].scrollTop);
                //document.getElementsByClassName('modal-body')[0].scrollTop=0;
                window.scrollTo(0, 0);
            })
        }
    }
});
