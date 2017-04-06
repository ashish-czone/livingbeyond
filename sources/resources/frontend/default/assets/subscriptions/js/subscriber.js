Vue.component('subscriber',{
    template: '#subscriber-template',
    props: ['subscriber', 'allowed_filesize', 'filesize'],
    data:function() {
        return {
            // array to hold form errors
            errors: {}
        }
    },
    methods: {
        convertToSiteDateFormat: function(date)
        {
            return this.siteDateFormat(date);
        }
    }
});