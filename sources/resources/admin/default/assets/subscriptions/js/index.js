Vue.component('subscriptions', {
    template:"#subscriptions-template",
    props:['subscriptions', 'subscriptionTypes', 'createUrl', 'saveUrl', 'editUrl', 'updateUrl', 'deleteUrl'],
    data: function(){
        return{
            errors: [],
            showModal: false,
            showDeleteModal: false,
            index: '',
            modalTitle: '',
            subscription: {},
            filter: {},
            showFilter: false,
            filterApplied: false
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
                    this.modalTitle = 'Add Subscription';
                    this.subscription = {};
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
                var url = this.routeUrl(this.updateUrl, {SUBSCRIPTION: id});
            }else{
                var url = this.saveUrl;
            }

            this.$http.post(url, this.subscription).then((response) => {
                if(response.body.success){
                    this.showModal = false;
                    if(id){
                        this.subscriptions[this.index] = response.body.subscription;
                    }else{
                        this.subscriptions.push(response.body.subscription);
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

            var url = this.routeUrl(this.editUrl, {SUBSCRIPTION: id});

            this.$http.get(url).then((response) => {
                if(response.body.success){
                    this.modalTitle = 'Edit Subscription';
                    this.showModal = true;
                    this.subscription = response.body.subscription;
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

            var subscriptionId= this.subscriptions[this.index].subscription_id;
            var url = this.routeUrl(this.deleteUrl, {SUBSCRIPTION: subscriptionId});

            this.$http.post(url, {}).then(function (response) {
                if(response.body.success){
                    this.subscriptions.splice(this.index, 1);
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
            this.modalTitle = 'Delete Subscription';
            this.index = index;
            this.showModal = true;
            this.showDeleteModal = true;
        },
        toggleFilter: function(){
            this.showFilter = !this.showFilter;
        },
        applyFilter:function(){
            if(Object.keys(this.filter).length){
                this.$http.post(this.searchUrl, this.filter).then( (response) => {
                    if(response.body.success){
                        this.subscriptions = response.body.subscriptions;
                        this.showFilter = !this.showFilter;
                        this.filterApplied = true;
                    }

                }, (response) => {

                })
            }

        },
        removeFilter:function(field){

            if(field == 'subscription_type'){
                delete this.filter.subscription_type;
            }else if(field == 'email'){
                delete this.filter.email;
            }

            this.$http.post(this.searchUrl, this.filter).then( (response) => {
                if(response.body.success){
                    this.subscriptions = response.body.subscriptions;
                    if(Object.keys(this.filter).length == 0){
                        this.filterApplied = false;
                    }
                }

            }, (response) => {

            })
        }
    }
});
