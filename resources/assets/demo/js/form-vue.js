/**
 * Created by admin1 on 4/1/17.
 */

// tell Vue to use the vue-resource plugin


// get csrf token
//Vue.http.headers.common['X-CSRF-TOKEN'] = document.querySelector('#token').getAttribute('value');


//Vue.use(VeeValidate, config);

// instantiate a new Vue instance
new Vue({
    // mount Vue to .container
    el: '#app-form',

    // define components
    /* components: {
     FormError,
     },*/

    data: {
        post: {
            title: '',
            body: '',
            email: '',
        },

        submitted: false,

        // array to hold form errors
        errors: [],
    },

    methods: {
        createPost(e) {

            // Validate All returns a promise and provides the validation result.
            this.$validator.validateAll();
            if (this.vErrors.any()) {
                return;
            }


            let post = this.post;

            this.$http.post('create-post', post).then(function(response) {
                // form submission successful, reset post data and set submitted to true
                this.post = {
                    title: '',
                    body: '',
                    email: '',
                };

                // clear previous form errors
               // this.$set('errors', '');

                this.$set(this, 'errors', response.data);
               // this.submitted = true;

                alert('Form Submitted!');

            }, function (response) {
                // form submission failed, pass form  errors to errors array
                this.$set(this, 'errors', response.data);
            });
        }
    }
});


/*
new Vue({
    el: '#app-form',
    data() {
        return {
            email: '',
            name: '',
            phone: '',
            url: '',
        };
    },
    methods: {
        validateBeforeSubmit(e) {
            // Validate All returns a promise and provides the validation result.
            this.$validator.validateAll();
            if (this.vErrors.any()) {
                e.preventDefault();
                return;
            }

            e.preventDefault();
            alert('Form Submitted!');
        }
    }
});
*/
