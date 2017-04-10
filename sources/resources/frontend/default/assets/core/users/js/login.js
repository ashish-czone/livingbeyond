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
                    //this.$set(this, 'errors', response.data);
                }

            }, (response) => {
                // error callback
                //console.log(document.getElementsByClassName('modal-body')[0].scrollTop);
                //document.getElementsByClassName('modal-body')[0].scrollTop=0;
                window.scrollTo(0, 0);
            })
        }
    }
});
