Vue.component('signup', {
    template: '#signup-template',
    props: ['url'],
    data: function(){
        return{
            user: {},
            message: '',
            // array to hold form errors
            errors: []
        }
    },
    methods: {
        signup: function () {
            this.errors={};
            this.$http.post(this.url, this.user).then( (response) => {

                if(response.body.success){
                    this.user = {};
                    this.message = 'A verification link has been sent to your email, please check.';
                    //this.message = 'Registration successfull please login';
                }else{
                    this.$set(this, 'errors', response.data);
                }

            }, (response) => {
                // error callback
                if(response.status==422){
                    //this.errors = response.body;
                }
                //console.log(document.getElementsByClassName('modal-body')[0].scrollTop);
                window.scrollTo(0, 0);
            })
        }
    }
});
