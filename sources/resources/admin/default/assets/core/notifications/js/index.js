Vue.component('adminnotifications',{
    template: '#admin-notifications',
    props: ['updateUrl', 'editUrl', 'templates'],
    data: function(){
        return {
            errors: [],
            showModal: false,
            saveUrl: '',
            index: '',
            template: {}
        }
},
methods: {
    updateTemplate: function (id) {

        var url = this.routeUrl(this.updateUrl, {TEMPLATE: id});

        this.$http.post(url, this.template).then(function (response) {
            if(response.body.success){
                this.showModal = false;
                this.templates[this.index] = response.body.template;
            }else{
                this.$set(this, 'errors', response.body.message);
            }

        }, (response) => {
            // error callback
            this.$set(this, 'errors', response.data);
        });
    },

    editTemplate: function(id, index){

        var url = this.routeUrl(this.editUrl, {TEMPLATE: id});

        this.$http.get(url).then((response) => {
            if(response.body.success){
                this.showModal = true;
                this.index = index;
                this.template = response.body.template;
            }else{
                this.$set(this, 'errors', response.body.message);
            }
        }, (response) => {
            // error callback
            this.$set(this, 'errors', response.data);
        });
    }
}
});