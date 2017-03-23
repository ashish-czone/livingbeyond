@extends('theme.layouts.default')
@section('content')

<template id="admin-roles-template">
    <div>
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
        <adminroles :roles='<?php echo json_encode($roles) ?>'
                    create-url='<?php echo route('admin.role.create') ?>'
                    save-url='<?php echo route('admin.role.store') ?>'
                    edit-url='<?php echo route('admin.role.edit', 'ROLE') ?>'
                    delete-url='<?php echo route('admin.role.update', 'ROLE') ?>'
        ></adminroles>
    </div>
</section>

@stop

@section('script')

<script>

   /* Vue.component('modal', {
        template: '#modal-template'
    })*/

    new Vue({
        el: '#roles-grid',
    });
</script>

@stop