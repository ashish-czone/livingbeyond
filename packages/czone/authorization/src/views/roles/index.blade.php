@extends('admin::layouts.default')
@section('content')

        <!-- template for the modal component -->
<script type="text/x-template" id="modal-template">
    <transition name="modal">
        <div class="modal-mask">
            <div class="modal-wrapper">
                <div class="modal-container">

                    <div class="modal-header">
                        <slot name="header">
                            default header
                        </slot>
                    </div>

                    <div class="modal-body">
                        <slot name="body">
                            default body
                        </slot>
                    </div>

                </div>
            </div>
        </div>
    </transition>
</script>

<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>
        Manage Roles
    </h1>
</section>

<!-- Main content -->
<section class="content">

    <div class="box" id="roles-grid">
        <div class="box-header with-border">
          <button type="button" class="btn btn-primary btn-flat" style="float: right"  @click="createRole(roles[0].create_url, roles[0].save_url)">Add New</button>

        </div>

        <!-- /.box-header -->
        <div class="box-body">
            <table class="table table-bordered">
                <tbody>
                <tr>
                    <th>Title</th>
                    <th style="width: 40px">Update</th>
                    <th style="width: 40px">Delete</th>
                </tr>

                <tr v-for="(role, index) in roles">
                    <td>@{{role.title}}</td>
                    <td>
                        <a @click="editRole(role.edit_url, role.update_url, index)">Update</a>
                    </td>
                    <td>
                        <a @click.prevent="deleteConfirmation(role.delete_url, index)">Delete</a>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>

        <modal v-if="showModal" @close="showModal = false">
        <!--
          you can use custom content here to overwrite
          default content
        -->
        <h3 slot="header">@{{ modalTitle }}</h3>

        <div slot="body">
            <form method="POST" @submit.prevent="saveRole" v-if="!this.deleteUrl">

                <div class="form-group">
                    <label>Title</label>
                    <p class="control has-icon has-icon-right">
                        <input type="text" name="title" class="form-control" v-model="role.title" value="">
                    </p>
                </div>

                <div class="form-group">
                    <label for="checkbox">Is Admin</label>
                    <input type="checkbox" id="checkbox" name="model" value="0" v-model="role.admin">

                </div>

                <div class="form-group">
                    <label>Permissions</label>

                    <table class="table table-bordered">
                        <tr>
                            <td>
                                <ul>
                                    <li v-for="(group, index) in groups">
                                        <input type="checkbox" :value="group.group_id" v-model="selectedGroups">
                                        <label :for="group.group_id">@{{ group.title }}</label>
                                        <ul>
                                            <li v-for="(permission, index) in permissions[group.group_id]">
                                                <input type="checkbox" :value="permission.permission_id" v-model="rolePermission">
                                                <label :for="permission.permission_id">@{{ permission.permission }}</label>
                                            </li>

                                        </ul>
                                    </li>
                                </ul>
                            </td>
                        </tr>
                    </table>
                </div>


                <button class="btn btn-primary" @click.prevent="showModal = false"> Cancel</button>
                <button type="submit" class="btn btn-primary"> Submit</button>
            </form>

            <div v-if="this.deleteUrl">
                Are you sure want to delete this role.

                <div>
                    <button class="btn btn-primary" @click="showModal = false"> Cancel</button>
                    <button class="btn btn-primary" @click.prevent="deleteRole"> Ok</button>
                </div>
            </div>
        </div>

        </modal>

    </div>

</section>

@stop

@section('script')

<script>

    Vue.component('modal', {
        template: '#modal-template'
    })

    new Vue({
        el: '#roles-grid',
        data: {
            roles: {!! $roles or '' !!},
            showModal: false,
            role: {},
            groups: {},
            permissions: {},
            rolePermission: [],
            saveUrl: '',
            index: '',
            // array to hold form errors
            errors: [],
            selectedGroups: [],
            modalTitle: '',
            deleteUrl: ''
        },
        methods: {

            createRole: function(create_url, save_url){
                this.saveUrl = save_url;
                this.$http.get(create_url).then((response) => {
                    if(response.body.success){
                        this.modalTitle = 'Add Role';
                        this.deleteUrl = '';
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
            editRole: function(url, update_url, index){
                this.saveUrl = update_url;
                this.index = index;

                this.$http.get(url).then((response) => {
                    if(response.body.success){
                        this.modalTitle = 'Edit Role';
                        this.deleteUrl = '';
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
            saveRole: function(){
                this.role.rolePermission = this.rolePermission;
                this.role.admin = (this.role.admin) ? 1: 0;
                this.$http.post(this.saveUrl, this.role).then((response) => {
                    if(response.body.success){
                        this.showModal = false;
                        if(this.role.role_id){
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
            deleteConfirmation: function(delete_url, index){
                this.modalTitle = 'Delete Role';
                this.showModal = true;
                this.index = index;
                this.deleteUrl = delete_url;
            },
            deleteRole: function(){
                this.$http.post(this.deleteUrl, {}).then(function (response) {
                    if(response.body.success){
                        this.roles.splice(this.index, 1);
                    }else{
                        this.$set(this, 'errors', response.body.message);
                    }
                    this.showModal = false;

                }, (response) => {
                    // error callback
                    this.$set(this, 'errors', response.data);
                });
            }
        }

    })

</script>

@stop