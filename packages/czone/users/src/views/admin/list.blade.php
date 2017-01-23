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
        <div v-if="errors.length" class="alert alert-danger" style="font-size: 13px;"><p>@{{ errors }}</p></div>

            <!-- /.box-header -->
            <div class="box-body">

                <table class="table table-bordered">
                    <tbody>
                        <tr>
                            <th>User Name</th>
                            <th>Email</th>
                            <th v-if="!type">Role </th>
                            <th style="width: 40px">Update</th>
                            <th style="width: 40px">Delete</th>
                        </tr>

                        <tr v-for="(user, index) in users">
                            <td>@{{user.name}}</td>
                            <td>@{{user.email}}</td>
                            <td v-if="!type">@{{user.role_title}}</td>
                            <td>
                                <a @click="editUser(user.edit_url, user.save_url, index)">Update</a>
                            </td>
                            <td>
                                <a @click.prevent="deleteConfirmation(user.delete_url, index)">Delete</a>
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
            <form method="POST" @submit.prevent="updateUser" v-if="!this.deleteUrl">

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

            <div v-if="this.deleteUrl">
                Are you sure want to delete this <span v-if="type">customer</span><span v-else>user</span>.

                <div>
                    <button class="btn btn-primary" @click="showModal = false"> Cancel</button>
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
                userRole: '',
                showModal: false,
                user: {},
                saveUrl: '',
                deleteUrl: '',
                index: '',
                // array to hold form errors
                errors: [],
                modalTitle: ''
            },
            methods: {
                deleteUser: function () {
                    this.$http.post(this.deleteUrl, {}).then( (response) => {
                        if(response.body.success){
                            this.showModal = false;
                            this.users.splice(this.index, 1);
                        }else{
                            this.$set(this, 'errors', response.data);
                        }

                    }, (response) => {
                        // error callback
                        this.$set(this, 'errors', response.body.message);
                    })
                },
                editUser: function(url, save_url, index){
                    let user = this.users[index];
                    this.saveUrl = save_url;
                    this.index = index;
                    this.modalTitle = (this.type == 'customer')? 'Edit Customer': 'Edit User';

                    this.$http.get(url).then((response) => {
                        this.showModal = true;
                        this.user = response.body.user;
                        this.userRole = (this.users[this.index].role_id)? this.users[this.index].role_id: '' ;

                    }, (response) => {
                        // error callback
                    });

                },
                updateUser: function(){
                    console.log(this.user);
                    if(this.userRole){
                        this.user.user_role = this.userRole;
                    }
                    this.$http.post(this.saveUrl, this.user).then((response) => {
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
                deleteConfirmation: function(url, index){
                    this.deleteUrl = url;
                    this.index = index;
                    this.showModal = true;
                    this.modalTitle = (this.type == 'customer')? 'Delete Customer': 'Delete User';
                }
            }
        })


    </script>


@stop
