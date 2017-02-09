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
          <button type="button" class="btn btn-primary btn-flat" style="float: right"  @click="createRole()">Add New</button>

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
                        <a @click="editRole(role.role_id, index)">Update</a>
                    </td>
                    <td>
                        <a @click.prevent="deleteConfirmation(index)">Delete</a>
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
            <form method="POST" @submit.prevent="saveRole(role.role_id)" v-if="!this.showDeleteModal">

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

            <div v-if="this.showDeleteModal">
                Are you sure want to delete this role.

                <div>
                    <button class="btn btn-primary" @click="showModal = showDeleteModal = false"> Cancel</button>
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
            createUrl: '{!! route('admin.role.create') !!}',
            saveUrl: '{!! route('admin.role.store') !!}',
            editUrl: '{!! route('admin.role.edit', 'ROLE') !!}',
            deleteUrl: '{!! route('admin.role.delete', 'ROLE') !!}',
            updateUrl: '{!! route('admin.role.update', 'ROLE') !!}',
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
            modalTitle: '',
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

                if(id){
                    var url = this.routeUrl(this.updateUrl, {ROLE: id});
                }else{
                    var url = this.saveUrl;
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

    })

</script>

@stop