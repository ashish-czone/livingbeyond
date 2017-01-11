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
        Manage Users
    </h1>
</section>

<!-- Main content -->
<section class="content">

    <div class="box" id="users-grid">
        <div v-if="errorMsg" class="alert alert-danger" style="font-size: 13px;"><p>@{{ errorMsg }}</p></div>

            <!-- /.box-header -->
            <div class="box-body">

                <table class="table table-bordered">
                    <tbody>
                    <tr>
                        <th>Role </th>
                        <th>User Name</th>
                        <th>Email</th>
                        <th style="width: 40px">Update</th>
                        <th style="width: 40px">Delete</th>
                    </tr>

                    <tr v-for="(user, index) in users">


                        <td>@{{user.role_title}}</td>
                        <td>@{{user.name}}</td>
                        <td>@{{user.email}}</td>
                        <td>
                            <a @click="editUser(user.edit_url, index)">Update</a>
                        </td>
                        <td>
                            <a @click.prevent="deleteUser(user.delete_url, index)">Delete</a>
                        </td>

                    </tr>
                    </tbody>
                </table>
            </div>

        <!-- use the modal component, pass in the prop -->
        <modal v-if="showModal" @close="showModal = false" :user.sync="user">
        <!--
          you can use custom content here to overwrite
          default content
        -->
        <h3 slot="header">Edit User</h3>

        <div slot="body">
            <form method="POST" @submit.prevent="updateUser">

                <div class="form-group">
                    <label>Name</label>
                    <p class="control has-icon has-icon-right">
                        <input type="text" name="title" class="form-control" v-model="user.name" value="">
                    </p>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <p class="control has-icon has-icon-right">
                        <input type="text" name="title" class="form-control" v-model="user.email" value="">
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

                <button type="submit" class="btn btn-primary"> Submit</button>
            </form>
        </div>
        </modal>

    </div>

</section>
@stop

@section('script')

    <script>
        var Events = new Vue({});

        // register modal component
        Vue.component('modal', {
            props: ['user'],
            template: '#modal-template',
            mounted: function(){
                Events.$on('opened', () => {
                    console.log('listeneed');
                });
            },
            methods:{
                onSubmitted:() => {
                    Events.$emit('submitted');
                },
                updateUser:() => {
                    console.log('submitted'. this.user);
                }
            }
        })

        new Vue({
            el: '#users-grid',
            data: {
                users: {!! $users !!},
                errorMsg: '',
                showModal: false,
                user: ''
            },
            mounted: function(){
                Events.$on('submitted', () => {
                    console.log('listeneed');
                    this.showModal = false;
                });
            },
            methods: {
                deleteUser: function (url, index) {
                    console.log(url);
                    this.$http.post(url, {}, function (data) {
                        if(data.success){
                            this.users.splice(index, 1);
                        }else{
                            this.errorMsg = data.message;
                        }

                    })
                },
                editUser: function(url, index){
                    let user = this.users[index];
                    this.$http.get(url).then((response) => {
                        this.showModal = true;
                        this.user = response.body.user;

                    }, (response) => {
                        // error callback
                    });

                },
                onSubmitted: function(){
                    console.log('submitted');
                },
                updateUser:() => {
                    console.log('submitted'. this.user);
                }
            }
        })


    </script>


@stop
