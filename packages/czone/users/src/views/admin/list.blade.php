@extends('admin.layouts.default')
@section('content')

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
                            <a href="#" @click.prevent="deleteUser(user.delete_url, index)">Update</a>
                        </td>
                        <td>
                            <a href="#" @click.prevent="deleteUser(user.delete_url, index)">Delete</a>
                        </td>

                    </tr>
                    </tbody>
                </table>
            </div>

    </div>

</section>
@stop

@section('script')
    <script>

        new Vue({
            el: '#users-grid',
            data: {
                users: {!! $users !!},
                errorMsg: ''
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
                }
            }
        })
    </script>
@stop
