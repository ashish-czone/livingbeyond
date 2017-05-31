
Vue.component('optout',{
    template: "#optout-template",
    props:['optoutUrl','optout'],
    data: function(){
        return {
            flag:false
        }
    },
    created:function(){
        this.flag   =   parseInt(this.optout)?true:false;
    },
    methods:{
        optoutme:function(){

            this.$http.post(this.optoutUrl).then((response)=>{
                //success
                    if(response.body.success==1)
                    {
                        //this.flag=true;
                    }
            },(response)=>{
                //fail

            });
        }
    }

});