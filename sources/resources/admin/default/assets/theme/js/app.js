
/**
 * First we will load all of this project's JavaScript dependencies which
 * include Vue and Vue Resource. This gives a great starting point for
 * building robust, powerful web applications using Vue and Laravel.
 */
require('./bootstrap');

/**
 * Next, we will create a fresh Vue application instance and attach it to
 * the body of the page. From here, you may begin adding components to
 * the application, or feel free to tweak this setup for your needs.
 */

/*
Vue.component('example', require('./components/Example.vue'));

const app = new Vue({
    el: '#app'
});
*/

require('../../../../../lib/js/main');

Vue.component('modal', {
    template: '#modal-template'
})

require('../../core/authorization/js/main');
require('./main');
//require('../../authorization/admin/js/main');
require('../../users/js/main');
require('../../notifications/js/main');
require('../../beyond/documents/js/index');
require('../../core/authorization/roles/js/index');
require('../../core/notifications/js/index');
require('../../core/users/js/login');
require('../../core/users/js/list');
require('../../projects/js/index');
require('../../subscriptions/js/index');
require('../../subscriptions/js/subscription_types');
require('../../ticket/js/index')

