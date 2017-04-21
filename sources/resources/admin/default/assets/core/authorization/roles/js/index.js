Vue.component('adminroles',{
    template: "#admin-roles-template",
    props:['roles','saveUrl', 'editUrl', 'updateUrl', 'deleteUrl'],
    data: function(){
        return {
            showModal: false,
            showDeleteModal: false,
            role: {},
            groups: {},
            permissions: {},
            rolePermission: [],
            index: '',
            // array to hold form errors
            errors: [],
            selectedGroups: [],
            modalTitle: ''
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

        createRole: function(){

            this.$http.get(this.createUrl).then((response) => {
                if(response.body.success){
                    this.modalTitle = 'Add Role';
                    this.showModal = true;
                    this.groups = response.body.groups;
                    this.permissions = response.body.permissions;
                    this.role = {};
                    this.rolePermission = [];
                }else{
                    this.$set(this, 'errors', response.body.message);
                }

            }, (response) => {
                // error callback
                this.$set(this, 'errors', response.data);
            });
        },
        editRole: function(id, index){

            this.index = index;
            var url = this.routeUrl(this.editUrl, {ROLE: id});

            this.$http.get(url).then((response) => {
                if(response.body.success){
                    this.modalTitle = 'Edit Role';
                    this.showModal = true;
                    this.role = response.body.role;
                    this.groups = response.body.groups;
                    this.permissions = response.body.permissions;
                    this.rolePermission = response.body.rolePermission;
                }else{
                    this.$set(this, 'errors', response.body.message);
                }

            }, (response) => {
                // error callback
                this.$set(this, 'errors', response.data);
            });

        },
        saveRole: function(id){
            url='';
            if(id){
                url = this.routeUrl(this.updateUrl, {ROLE: id});
            }else{
                url = this.saveUrl;
            }

            this.role.rolePermission = this.rolePermission;
            this.role.admin = (this.role.admin) ? 1: 0;

            this.$http.post(url, this.role).then((response) => {
                if(response.body.success){
                    this.showModal = false;
                    if(id){
                        this.roles[this.index] = response.body.role;
                    }else{
                        this.roles.push(response.body.role);
                    }

                }else{
                    this.$set(this, 'errors', response.body.message);
                }

            }, (response) => {
                // error callback
                this.$set(this, 'errors', response.data);
            });
        },
        deleteConfirmation: function(index){
            this.modalTitle = 'Delete Role';
            this.showModal = true;
            this.showDeleteModal = true;
            this.index = index;
        },
        deleteRole: function(){

            var roleId= this.roles[this.index].role_id;
            var url = this.routeUrl(this.deleteUrl, {ROLE: roleId});

            this.$http.post(url, {}).then(function (response) {
                if(response.body.success){
                    this.roles.splice(this.index, 1);
                }else{
                    this.$set(this, 'errors', response.body.message);
                }
                this.showModal = false;
                this.showDeleteModal = false;

            }, (response) => {
                // error callback
                this.$set(this, 'errors', response.data);
            });
        }
    }

});
