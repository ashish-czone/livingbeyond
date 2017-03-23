
/**
 * First we will load all of this project's JavaScript dependencies which
 * include Vue and Vue Resource. This gives a great starting point for
 * building robust, powerful web applications using Vue and Laravel.
 */

require('./bootstrap');

require('../../../../../lib/js/main');
require('./main');

require('./mixins/mixins');
//---
Vue.component('modal', {
    template: '#modal-template'
})
//---
require('../../beyond/documents/js/index');
require('../../beyond/consultants/js/index');
require('../../beyond/finclosure/js/index');
require('../../beyond/users/js/index');
require('../../subscriptions/js/index');
require('../../users/js/change_password');
require('../../users/js/edit_profile');
require('../../users/js/forgot_password');
require('../../users/js/login');
require('../../users/js/password_reset');
require('../../users/js/signup');
require('../../users/js/verify_mobile');
//
// Vue.component('todo-item', {
//     template: '<li>This is a todo</li>'
// })
// Vue.component('FormError', require('./components/FormError.vue'));
// Vue.component('example', require('./components/Example.vue'));
