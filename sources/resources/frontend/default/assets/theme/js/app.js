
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
    template:'<a v-bind:href="epilogueUrl" @click="getEpilogueOfUser()">My Epilogue</a>',

    data:function(){
      return {
          interval:null
      }
    },

    methods:{
        getEpilogueOfUser:function () {
            //window.location.href=this.epilogueUrl;
            /*this.EventBus.$emit('flashMessage', [{
                text: 'Loading please wait...'
            }], 'warning');*/


            this.setCookie('downloadStarted', 0, 100); //Expiration could be anything... As long as we reset the value
            //setTimeout(this.checkDownloadCookie, 1000);
            this.interval   =  setInterval(this.checkDownloadCookie, 500);
            this.EventBus.$emit('flashMessage', [{
                text: 'Please wait for the download to begin'
            }], 'warning');
        },

        checkDownloadCookie: function() {

            if (this.getCookie("downloadStarted") != 0) {
                clearInterval(this.interval);
                this.EventBus.$emit('flashMessage');
                this.delete_cookie('downloadStarted');
            }else{
                this.setCookie('downloadStarted', 0, 1);
            }
        },

        delete_cookie:function(name) {
            document.cookie = name + '=;expires=Thu, 01 Jan 1970 00:00:01 GMT;';
        },

        setCookie:function(name, value, expiracy) {
            var exdate = new Date();
            exdate.setTime(exdate.getTime() + expiracy * 10);
            var c_value = escape(value) + ((expiracy == null) ? "" : "; expires=" + exdate.toUTCString());
            document.cookie = name + "=" + c_value + '; path=/';
        },

        getCookie:function(name) {
            var i, x, y, ARRcookies = document.cookie.split(";");
            for (i = 0; i < ARRcookies.length; i++) {
                x = ARRcookies[i].substr(0, ARRcookies[i].indexOf("="));
                y = ARRcookies[i].substr(ARRcookies[i].indexOf("=") + 1);
                x = x.replace(/^\s+|\s+$/g, "");
                if (x == name) {
                    return y ? decodeURI(unescape(y.replace(/\+/g, ' '))) : y; //;//unescape(decodeURI(y));
                }
            }
        }
    }
})

Vue.component('datepicker', require('vuejs-datepicker'))

//---
require('../../beyond/documents/js/index');
require('../../beyond/consultants/js/index');
require('../../beyond/finclosure/js/index');
require('../../beyond/users/js/index');
require('../../beyond/users/js/optout');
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
