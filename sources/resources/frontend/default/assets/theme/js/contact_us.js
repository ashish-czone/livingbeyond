
Vue.component('contact-us', {
    template: "#contact-template",
    props: ['url'],
    data: function(){
        return {
            info:{
                communicationtype:''
            },
            validationErrors:{}
        }
    },

    methods:{
        sendIt: function(){
            this.validationErrors={};

            this.$http.post(this.url, this.info).then((response)=>{
                // success
                if(response.body.success)
                {
                    this.$set(this, 'info', {communicationtype:''});
                }
            }, (response)=>{
                // failed
                if(response.status==422){
                    this.validationErrors=response.data;
                }
            });
        }
    }
});
