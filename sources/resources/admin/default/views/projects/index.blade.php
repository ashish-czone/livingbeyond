@extends('theme.layouts.default')
@section('content')
<template id="project-template">
    <div>

        <div class="box-header">

            @can('add', \Czone\Pms\Projects\Models\Project::class)
            <button type="button" class="btn btn-primary btn-flat" style="float: right"  @click="createProject()">Add New</button>
            @endcan

            @if(Session::has('message'))
            <p class="alert {{ Session::get('alert-class', 'alert alert-success') }} js-fadeout-message">{{ Session::get('message') }}</p>
            @endif
        </div>
        <!-- /.box-header -->
        <div class="box-body">
            <div id="no-more-tables">
                <table id="ticketList" class="col-md-12 no-padding table-responsive table-bordered table-striped table-condensed cf">
                    <thead class="cf">
                    <tr>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Update</th>
                        <th>Delete</th>
                    </tr>
                    </thead>
                    <tbody>

                    <tr v-for="(project, index) in projects">
                        <td data-title="Title:">@{{project.title}}</td>
                        <td data-title="Description:">@{{project.description}}</td>

                        <td data-title="Update">

                            <a href="#" @click.prevent="editProject(project.id, index)">Update</a>
                        </td>
                        <td data-title="Delete">

                            <a href="#" @click.prevent="deleteConfirmation(index)"><i class="fa fa-fw fa-trash-o"></i></a>
                        </td>
                    </tr>

                    <tr v-if="projects == ''">
                        <td colspan="4" align="center">No projects found.</td>
                    </tr>


                </table>
            </div>
        </div>
        <!-- /.box-body -->

        <modal v-if="showModal">
            <h3 slot="header">@{{ modalTitle }}</h3>

            <div slot="body">
                <form method="POST" @submit.prevent="saveProject(project.id)" v-if="!this.showDeleteModal">

                    <div class="form-group">
                        <label>Title</label>
                        <p class="control has-icon has-icon-right">
                            <input type="text" name="title" class="form-control" v-model="project.title" value="">
                        </p>
                    </div>

                    <div class="form-group">
                        <label>Description</label>
                        <p class="control has-icon has-icon-right">
                            <textarea class="" rows="5" placeholder="Description"  v-model="project.description" style="width: 100%"></textarea>
                        </p>
                    </div>

                    <div class="form-group">
                        <label>Client Id</label>
                        <p class="control has-icon has-icon-right">
                            <input type="text" name="client_id" class="form-control" v-model="project.client_id" value="">
                        </p>
                    </div>

                    <div class="form-group">
                        <label>Repository</label>
                        <p class="control has-icon has-icon-right">
                            <input type="text" name="repository" class="form-control" v-model="project.repository" value="">
                        </p>
                    </div>

                    <button class="btn btn-primary" @click.prevent="showModal = showDeleteModal = false"> Cancel</button>
                    <button type="submit" class="btn btn-primary"> Submit</button>
                </form>

                <div v-if="this.showDeleteModal">
                    Are you sure want to delete this project.

                    <div>
                        <button class="btn btn-primary" @click="showModal = false"> Cancel</button>
                        <button class="btn btn-primary" @click.prevent="deleteProject"> Ok</button>
                    </div>
                </div>
            </div>
        </modal>

    </div>
</template>
        <!-- Content Header (Page header) -->
<section class="content-header">
    <h1>
        Projects
    </h1>
</section>

<!-- template for the modal component -->
<script type="text/x-template" id="modal-template">
    <transition name="modal">
        <div class="modal-mask">
            <div class="modal-wrapper">
                <div class="modal-container">

                    <div class="modal-header">
                        <slot name="header">
                            Delete Project
                        </slot>
                    </div>

                    <div class="modal-body">
                        <slot name="body">
                            Are you sure want to delete this project.
                        </slot>
                    </div>

                </div>
            </div>
        </div>
    </transition>
</script>

<!-- Main content -->
<section class="content">

    <div class="row">
        <div class="col-xs-12">

            <!-- /.box -->

            <div class="box" id="subscriptions-grid">
                <project :projects='<?php echo json_encode($projects) ?>'
                            create-url="<?php echo route('admin.project.create') ?>"
                            save-url="<?php echo route('admin.project.store') ?>"
                            edit-url="<?php echo route('admin.project.edit', 'PROJECT') ?>"
                            update-url="<?php echo route('admin.project.update', 'PROJECT') ?>"
                            delete-url="<?php echo route('admin.project.delete', 'PROJECT') ?>"
                >

                </project>
            </div>
            <!-- /.box -->
        </div>
        <!-- /.col -->
    </div>
</section>
@stop

@section('script')
    <script>

       /* Vue.component('modal', {
            template: '#modal-template'
        })
*/
        new Vue({
            el: '#subscriptions-grid',
        })
    </script>
@stop