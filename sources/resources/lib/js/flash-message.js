Vue.component('flash-message', {
//    name: 'flash-message',
    template: `
<div v-if="messages.length > 0" v-bind:class="'alert  alert-'+type" role="alert" transition="fade">
<div 
         
         v-for="message in messages"
         
    >{{message.handleShowEvent()}}
        <button type="button" class="close" v-show="message.important" @click="message.remove()">
        <span aria-hidden="true">&times;</span>
        </button>        
        <div v-html="message.text"></div>
    </div>
    </div>
`,

    data() {
        return {
            messages: [],
            type: 'error'
        };
    },
    mounted() {
        this.EventBus.$on('flashMessage', (messages, type) => {
            this.messages = [];
            for(var i in messages){
                this.addMessage(messages[i]);
            }
            if(type){
                this.type = type;
            }
            if(type == 'success'){
                setTimeout(
                    () => this.remove(),
                    2500
                )
            }

        });
    },
    methods: {
        remove(){
            this.messages = [];
        },
        addMessage(message){
            {
                this.messages.push({
                    text: message.text,
                    type: (typeof message.type == 'undefined') ? 'info' : message.type,
                    show: (typeof message.show == 'undefined') ? true : message.show,
                    timeout: (typeof message.timeout == 'undefined') ? 3000 : message.timeout,
                    important: (typeof message.important == 'undefined') ? false : message.important,
                    remove(){
                        this.show = false;
                    },
                    handleShowEvent(){
                        {
                            if (!this.important) {

                            }
                        }
                    }
                });
            }
        },
    }
})