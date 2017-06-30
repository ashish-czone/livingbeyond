Vue.component('validation-errors', {
//    name: 'flash-message',
    template: `
<div v-if="Object.keys(messages).length > 0 && show" class="validation-errors alert alert-danger" role="alert" transition="fade">
     <button type="button" class="close" @click="remove()">
        <span aria-hidden="true">&times;</span>
     </button>
    <div v-for="message in messages">
       <div v-for="error in message">       
        <div v-html="error"></div>
        </div>
        
    </div>
</div>
`,
    props: ['messages'],
    data() {
        return {
            show: false
        };
    },
    watch: {
        messages: function () {
            this.show = true;
        }
    },
    mounted() {

    },
    created(){
        if(Object.keys(this.messages).length > 0){
            this.show = true;
        }
    },
    methods: {

        remove(){
            this.show = false;
        }
    }
})