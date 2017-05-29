
/**
 * First we will load all of this project's JavaScript dependencies which
 * include Vue and Vue Resource. This gives a great starting point for
 * building robust, powerful web applications using Vue and Laravel.
 */

require('./bootstrap');

require('../../../../../lib/js/main');
require('./main');


//---
Vue.component('modal', {
    template: '#modal-template',
    methods:{
        closePopUp: function () {
            this.$emit('closepopup')
        }
    },
})

Vue.component('sidemenu',{
    props:['epilogueUrl'],
    template:'<a href="#" @click.prevent="getEpilogueOfUser()">My Epilogue</a>',

    methods:{
        getEpilogueOfUser:function () {
            this.$http.get(this.epilogueUrl).then((response)=> {
                //success
                //console.log(response);

            }, (response)=>{
                //fail

            })

            this.EventBus.$emit('flashMessage',[{
                text:'You will get a mail with link to download file with in 3 min.'
            }],'success');
        }
    }
})

Vue.component('datepicker', require('vuejs-datepicker'))

//---
require('../../beyond/documents/js/index');
require('../../beyond/consultants/js/index');
require('../../beyond/finclosure/js/index');
require('../../beyond/users/js/index');
require('../../subscriptions/js/index');
require('../../subscriptions/js/subscriber');
require('../../core/users/js/change_password');
require('../../core/users/js/edit_profile');
require('../../core/users/js/forgot_password');
require('../../core/users/js/login');
require('../../core/users/js/password_reset');
require('../../core/users/js/signup');
require('../../core/users/js/verify_mobile');
require('../../core/authorization/roles/js/index');
require('../../beyond/investments/js/index');
require('../../core/notifications/js/index');
require('../../theme/js/contact_us');



//PulseLoader = require('vue-spinner/src/PulseLoader.vue');

new Vue({
    el: '#globalmsg'
});


//
// Vue.component('todo-item', {
//     template: '<li>This is a todo</li>'
// })
// Vue.component('FormError', require('./components/FormError.vue'));
// Vue.component('example', require('./components/Example.vue'));
