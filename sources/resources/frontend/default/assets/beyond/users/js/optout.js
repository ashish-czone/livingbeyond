
Vue.component('optout',{
    template: "#optout-template",
    props:['optoutUrl'],
    methods:{
        optoutme:function(){

            this.$http.post(this.optoutUrl).then((response)=>{
                //success

            },(response)=>{
                //fail

            });
        }
    }

});