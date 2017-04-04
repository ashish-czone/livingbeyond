import flashMessage from '../../../../../../lib/js/flash-message.vue'
Vue.component('forgotpwd',{
    template: "#forgot-template",
    props: ['url'],
    components:{
        flashMessage
    },
    data: function(){
        return {
            user: {},
            message: '',
            // array to hold form errors
            errors: []
        }
    },
    created: () => {
        // send flash message
        this.$emit('flashMessage',{
            text: 'Better check yourself, you\'re not looking too good.',
            type: 'warning',//optional
            important: false,//optional
            timeout: 5000//optional

        });
    },
    methods: {
        submit: function () {
            this.$http.post(this.url, this.user).then( (response) => {
                if(response.body.success){
                    this.user = {};
                    this.message = 'Please check your email.'
                }else{
                    this.message = response.body.message;
                }

            }, (response) => {
                // error callback
                //this.$set(this, 'errors', response.body.message);
                if(response.status==422){
                    this.errors = response.body;
                }
                //console.log(document.getElementsByClassName('modal-body')[0].scrollTop);
                window.scrollTo(0, 0);
            })
        }
    }

});