@extends('theme.layouts.default')
@section('content')
<template id="admin-list-template">
    <div class="row">
        <div class="col-xs-12 col-sm-12 col-md-12">

            <a @click.prevent="toggleFilter" class="btn btn-default pull-right"><span class="glyphicon glyphicon-filter"></span>Filter</a>

        </div>
                <form method="POST" @submit.prevent="applyFilter" v-if="this.showFilter" class="form-horizontal">
                    <div class="col-md-12">
                        <div class="form-group">
                            <div class="col-md-5">
                                <label class=" control-label col-md-2" for="name">Name:</label>
                                <div class="col-md-10">
                                    <input type="text" name="title" class="form-control" v-model="filter.name" value="" placeholder="Name:" id="name">
                                </div>
                            </div>
                            <div class="col-md-5">
                                <label class="control-label col-md-2" for="email">Email:</label>
                                <div class="col-md-10">
                                    <input type="text" name="title" class="form-control" v-model="filter.email" value="" placeholder="Email:" id="email">
                                </div>
                            </div>
                            <div class="col-md-2">

                                    <button class="btn btn-primary"> Search</button>

                            </div>
                        </div>

                    </div>
                </form>
            <div class="col-md-12">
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
<div class="tabel-date">
            <table class="table table-bordered table-responsive">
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
        </div>

        <!-- use the modal component, pass in the prop -->
        <div class="col-md-12">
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

    </div>
</template>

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
        <adminlist :users='<?php echo json_encode($users) ?>'
                    :roles='<?php echo json_encode($roles) ?>'
                   search-url="<?php echo route('admin.user.search') ?>"
                   edit-url="<?php echo route('admin.user.edit', 'USER') ?>"
                   delete-url="<?php echo route('admin.user.delete', 'USER') ?>"
                   update-url="<?php echo route('admin.user.update', 'USER') ?>"
                   :type='<?php echo json_encode($type) ?>'
        ></adminlist>
    </div>

</section>
@stop

@section('script')

    <script>

        // register modal component
        /*Vue.component('modal', {
            template: '#modal-template'
        })*/

        new Vue({
            el: '#users-grid',
        });

    </script>


@stop
