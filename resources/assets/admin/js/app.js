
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


require('../../../../packages/czone/core/src/public/js/main');
require('../../../../packages/czone/admin/src/public/js/main');
require('../../../../packages/czone/authorization/src/public/js/main');
require('../../../../packages/czone/users/src/public/admin/js/main');
require('../../../../packages/czone/notifications/src/public/admin/js/main');
