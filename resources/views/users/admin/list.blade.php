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

                    {{--<div class="modal-footer">
                        <slot name="footer">
                            default footer
                            <button class="modal-default-button" @click="onSubmitted">
                            OK
                            </button>
                        </slot>
                    </div>--}}
                </div>
            </div>
        </div>
    </transition>
</script>

        <!-- Content Header (Page header) -->
<section class="content-header">
    <h1>
        Manage
        @if ($type == 'customer')
            Customers
        @else
            Users
        @endif
    </h1>
</section>

<!-- Main content -->
<section class="content">

    <div class="box" id="users-grid">

        <div>
            <a @click.prevent="toggleFilter">Filter</a>
            <div>
                <form method="POST" @submit.prevent="applyFilter" v-if="this.showFilter">
                    <p>
                        <label>Name</label>
                        <input type="text" name="title" class="form-control" v-model="filter.name" value="">
                    </p>
                    <p>
                        <label>Email</label>
                        <input type="text" name="title" class="form-control" v-model="filter.email" value="">
                    </p>
                    <p>
                        <button class="btn btn-primary"> Search</button>
                    </p>
                </form>
            </div>
            <div v-if="this.filterApplied">
                Filter applied
                <div v-if="this.filter.name">
                    @{{ this.filter.name }} <a href="#" @click.prevent="removeFilter('name')">*</a>
                </div>
                <div v-if="this.filter.email">
                    @{{ this.filter.email }} <a href="" @click.prevent="removeFilter('email')">*</a>
                </div>
            </div>

        </div>

            <!-- /.box-header -->
            <div class="box-body">

                <table class="table table-bordered">
                    <tbody>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>

                            <th style="width: 40px">Update</th>
                            <th style="width: 40px">Delete</th>
                        </tr>

                        <tr v-for="(user, index) in users">
                            <td>@{{user.name}}</td>
                            <td>@{{user.email}}</td>

                            <td>
                                <a @click.prevent="editUser(user.id, index)">Update</a>
                            </td>
                            <td>
                                <a @click.prevent="deleteConfirmation(index)">Delete</a>
                            </td>
                        </tr>

                        <tr v-if="users == ''">
                            <td v-if="type" colspan="4" align="center">No customers found.</td>
                            <td v-else colspan="5" align="center">No users found.</td>
                        </tr>
                    </tbody>
                </table>
            </div>

        <!-- use the modal component, pass in the prop -->
        <modal v-if="showModal" @close="showModal = false">
        <!--
          you can use custom content here to overwrite
          default content
        -->
        <h3 slot="header">@{{ modalTitle }}</h3>

        <div slot="body">
            <form method="POST" @submit.prevent="updateUser(user.id)" v-if="!this.showDeleteModal">

                <div class="form-group">
                    <label>Role</label>
                    <p class="control has-icon has-icon-right">
                        <select v-model="userRole"  class="form-control">
                            <option value="">--Role--</option>
                            <option v-for="role in roles" :value="role.role_id">
                                @{{ role.title }}
                            </option>
                        </select>
                    </p>
                </div>

                <div class="form-group">
                    <label>Name</label>
                    <p class="control has-icon has-icon-right">
                        <input type="text" name="title" class="form-control" v-model="user.name" value="">
                    </p>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <p class="control has-icon has-icon-right">
                        <input type="text" name="title" class="form-control" v-model="user.email" value="" readonly>
                    </p>
                </div>

                <div class="form-group">
                    <label>Mobile</label>
                    <p class="control has-icon has-icon-right">
                        <input type="text" name="title" class="form-control" v-model="user.mobile" value="">
                    </p>
                </div>

                <div class="form-group">
                    <label>Date Of Birth</label>
                    <p class="control has-icon has-icon-right">
                        <input type="text" name="title" class="form-control" v-model="user.date_of_birth" value="">
                    </p>
                </div>

                <button class="btn btn-primary" @click.prevent="showModal = false"> Cancel</button>
                <button type="submit" class="btn btn-primary"> Submit</button>
            </form>

            <div v-if="this.showDeleteModal">
                Are you sure want to delete this <span v-if="type">customer</span><span v-else>user</span>.

                <div>
                    <button class="btn btn-primary" @click="showModal = showDeleteModal = false"> Cancel</button>
                    <button class="btn btn-primary" @click.prevent="deleteUser"> Ok</button>
                </div>
            </div>
        </div>
        </modal>

    </div>

</section>
@stop

@section('script')

    <script>

        // register modal component
        Vue.component('modal', {
            template: '#modal-template'
        })

        new Vue({
            el: '#users-grid',
            data: {
                users: {!! $users or '' !!},
                roles: {!! $roles or '' !!},
                type: '{!! $type or '' !!}',
                searchUrl: '{!! route('admin.user.search') !!}',
                editUrl: '{!! route('admin.user.edit', 'USER') !!}',
                updateUrl: '{!! route('admin.user.update', 'USER') !!}',
                deleteUrl: '{!! route('admin.user.delete', 'USER') !!}',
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
        })


    </script>


@stop
