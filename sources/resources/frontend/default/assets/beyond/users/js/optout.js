
Vue.component('optout',{
    template: "#optout-template",
    props:['optoutUrl','optout'],
    data: function(){
        return {
            flag:false,
            content:null
        }
    },
    created:function(){
        this.flag   =   parseInt(this.optout)?true:false;
    },
    methods:{
        clickedCancel:function(){
            this.content='THANKS! YOU HAVE CHOSEN NOT TO OPT OUT.';
        },

        optoutme:function(){

            this.$http.post(this.optoutUrl).then((response)=>{
                //success
                    if(response.body.success==1)
                    {
                        this.content=response.body.message;
                    }
            },(response)=>{
                //fail

            });
        }
    }

});