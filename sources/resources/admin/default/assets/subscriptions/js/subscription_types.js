Vue.component('subscriptiontypes', {
    template:"#subscription-types-template",
    props:['subscriptionTypes', 'durationTypes', 'createUrl', 'saveUrl', 'updateUrl', 'editUrl', 'deleteUrl'],
    data: function(){
        return{
            errors: [],
            showModal: false,
            showDeleteModal: false,
            index: '',
            modalTitle: '',
            subscriptionType: {}
        }

    },
    created: function(){

        document.addEventListener("keydown", (e) => {
            if (this.showModal && e.keyCode == 27) {
                this.showModal=false;
            }
        });
    },
    methods: {
        createSubscription: function(){

            this.$http.get(this.createUrl, {}).then(function (response) {
                if(response.body.success){
                    this.showModal = true;
                    this.modalTitle = 'Add Subscription Type';
                    this.subscriptionType = {};
                    this.subscriptionType.duration_type = 'M';
                }else{
                    this.$set(this, 'errors', response.body.message);
                }

            }, (response) => {
                // error callback
                this.$set(this, 'errors', response.data);
            });
        },
        saveSubscription: function(id){

            if(id){
                var url = this.routeUrl(this.updateUrl, {SUBSCRIPTION_TYPE: id});
            }else{
                var url = this.saveUrl;
            }

            this.$http.post(url, this.subscriptionType).then((response) => {
                if(response.body.success){
                    this.showModal = false;
                    if(id){
                        this.subscriptionTypes[this.index] = response.body.subscriptionType;
                    }else{
                        this.subscriptionTypes.push(response.body.subscriptionType);
                    }

                }else{
                    this.$set(this, 'errors', response.body.message);
                }

            }, (response) => {
                // error callback
                this.$set(this, 'errors', response.data);
            });
        },
        editSubscription: function(id, index){

            var url = this.routeUrl(this.editUrl, {SUBSCRIPTION_TYPE: id});

            this.$http.get(url).then((response) => {
                if(response.body.success){
                    this.modalTitle = 'Edit Subscription Type';
                    this.showModal = true;
                    this.subscriptionType = response.body.subscriptionType;
                    this.index = index;
                }else{
                    this.$set(this, 'errors', response.body.message);
                }

            }, (response) => {
                // error callback
                this.$set(this, 'errors', response.data);
            });

        },

        deleteSubscription: function () {

            var subscriptionTypeId= this.subscriptionTypes[this.index].subscription_type_id;
            var url = this.routeUrl(this.deleteUrl, {SUBSCRIPTION_TYPE: subscriptionTypeId});

            this.$http.post(url, {}).then(function (response) {

                if(response.body.success){
                    this.subscriptionTypes.splice(this.index, 1);
                }else{
                    this.$set(this, 'errors', response.body.message);
                }
                this.showModal = false;
                this.showDeleteModal = false;

            }, (response) => {
                // error callback
                this.$set(this, 'errors', response.data);
            });
        },

        deleteConfirmation: function(index){
            this.modalTitle = 'Delete Subscription Type';
            this.index = index;
            this.showModal = true;
            this.showDeleteModal = true;
        }
    }
});
