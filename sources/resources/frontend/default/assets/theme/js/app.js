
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


//
// Vue.component('todo-item', {
//     template: '<li>This is a todo</li>'
// })
// Vue.component('FormError', require('./components/FormError.vue'));
// Vue.component('example', require('./components/Example.vue'));
