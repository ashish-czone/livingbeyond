
Vue.component('contact-us', {
    template: "#contact-template",
    props: ['url'],
    data: function(){
        return {
            info:{},
            validationErrors:{}
        }
    },

    methods:{
        sendIt: function(){
            this.validationErrors={};

            this.$http.post(this.url, this.info).then((response)=>{
                // success

            }, (response)=>{
                // failed
                if(response.status==422){
                    this.validationErrors=response.data;
                }
            });
        }
    }
});
