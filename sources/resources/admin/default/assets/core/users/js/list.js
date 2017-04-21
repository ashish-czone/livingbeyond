Vue.component('adminlist', {
    template: "#admin-list-template",
    props:['users', 'roles', 'type', 'searchUrl', 'editUrl', 'updateUrl', 'deleteUrl'],
    data:function() {
        return{
            userRole: '',
            showModal: false,
            showDeleteModal: false,
            user: {},
            index: '',
            // array to hold form errors
            errors: [],
            modalTitle: '',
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
        deleteUser: function () {

            var userId = this.users[this.index].id;
            var url = this.routeUrl(this.deleteUrl, {USER: userId});

            this.$http.post(url, {}).then( (response) => {
                if(response.body.success){
                    this.showModal = false;
                    this.showDeleteModal = false;
                    this.users.splice(this.index, 1);
                }else{
                    this.$set(this, 'errors', response.data);
                }

            }, (response) => {
                // error callback
                this.$set(this, 'errors', response.body.message);
            })
        },
        editUser: function(id, index){

            var url = this.routeUrl(this.editUrl, {USER: id});
            this.modalTitle = (this.type == 'customer')? 'Edit Customer': 'Edit User';

            this.$http.get(url).then((response) => {
                this.showModal = true;
                this.user = response.body.user;
                this.userRole = response.body.userRole;
                this.index = index;

            }, (response) => {
                // error callback
            });

        },
        updateUser: function(id){

            if(this.userRole){
                this.user.user_role = this.userRole;
            }

            var url = this.routeUrl(this.updateUrl, {USER: id});

            this.$http.post(url, this.user).then((response) => {
                if(response.body.success){
                    this.showModal = false;
                    this.users[this.index] = response.body.user;
                }else{
                    this.$set(this, 'errors', response.body.message);
                }

            }, (response) => {
                // error callback
                this.$set(this, 'errors', response.data);
            });

        },
        deleteConfirmation: function(index){
            this.index = index;
            this.showModal = true;
            this.showDeleteModal = true;
            this.modalTitle = (this.type == 'customer')? 'Delete Customer': 'Delete User';
        },
        toggleFilter: function(){
            this.showFilter = !this.showFilter;
        },
        applyFilter:function(){
            if(Object.keys(this.filter).length){
                this.filter.type = this.type;
                this.$http.post(this.searchUrl, this.filter).then( (response) => {
                    if(response.body.success){
                        this.users = response.body.users;
                        this.roles = response.body.roles;
                        this.showFilter = !this.showFilter;
                        this.filterApplied = true;
                    }

                }, (response) => {

                })
            }

        },
        removeFilter:function(field){

            if(field == 'name'){
                delete this.filter.name;
            }else if(field == 'email'){
                delete this.filter.email;
            }

            this.$http.post(this.searchUrl, this.filter).then( (response) => {
                if(response.body.success){
                    this.users = response.body.users;
                    this.roles = response.body.roles;
                    if(Object.keys(this.filter).length == 1){
                        this.filterApplied = false;
                    }
                }

            }, (response) => {

            })
        }
    }

});
