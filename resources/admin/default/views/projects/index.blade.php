@extends('theme.layouts.default')
@section('content')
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
                    <table id="ticketList" class="table table-bordered table-striped">
                        <thead>
                        <tr>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Update</th>
                            <th>Delete</th>
                        </tr>
                        </thead>
                        <tbody>

                        <tr v-for="(project, index) in projects">
                            <td>@{{project.title}}</td>
                            <td>@{{project.description}}</td>

                            <td>

                                <a href="#" @click.prevent="editProject(project.edit_url, project.update_url, index)">Update</a>
                            </td>
                            <td>

                                <a href="#" @click.prevent="deleteConfirmation(project.delete_url, index)"><i class="fa fa-fw fa-trash-o"></i></a>
                            </td>
                        </tr>

                        <tr v-if="projects == ''">
                            <td colspan="4" align="center">No projects found.</td>
                        </tr>


                    </table>
                </div>
                <!-- /.box-body -->

                <modal v-if="showModal">
                    <h3 slot="header">@{{ modalTitle }}</h3>

                    <div slot="body">
                        <form method="POST" @submit.prevent="saveProject" v-if="!this.deleteUrl">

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

                            <button class="btn btn-primary" @click.prevent="showModal = false"> Cancel</button>
                            <button type="submit" class="btn btn-primary"> Submit</button>
                        </form>

                        <div v-if="this.deleteUrl">
                            Are you sure want to delete this project.

                            <div>
                                <button class="btn btn-primary" @click="showModal = false"> Cancel</button>
                                <button class="btn btn-primary" @click.prevent="deleteProject"> Ok</button>
                            </div>
                        </div>
                    </div>
                </modal>

            </div>
            <!-- /.box -->
        </div>
        <!-- /.col -->
    </div>
</section>
@stop

@section('script')
    <script>

        Vue.component('modal', {
            template: '#modal-template'
        })

        new Vue({
            el: '#subscriptions-grid',
            data: {
                projects: {!! $projects !!},
                createUrl: '{!! route('admin.project.create') !!}',
                saveUrl: '{!! route('admin.project.store') !!}',
                errors: [],
                showModal: false,
                deleteUrl: '',
                updateUrl: '',
                index: '',
                modalTitle: '',
                project: {},
            },
            methods: {
                createProject: function(){

                    this.$http.get(this.createUrl, {}).then(function (response) {
                        if(response.body.success){
                            this.showModal = true;
                            this.modalTitle = 'Add Project';
                            this.deleteUrl = '';
                            this.project = {};
                        }else{
                            this.$set(this, 'errors', response.body.message);
                        }

                    }, (response) => {
                        // error callback
                        this.$set(this, 'errors', response.data);
                    });
                },
                saveProject: function(){
                    if(this.project.id){
                        var url = this.updateUrl;
                    }else{
                        var url = this.saveUrl;
                    }

                    this.$http.post(url, this.project).then((response) => {
                        if(response.body.success){
                            this.showModal = false;
                            if(this.project.id){
                                this.projects[this.index] = response.body.project;
                            }else{
                                this.projects.push(response.body.project);
                            }

                        }else{
                            this.$set(this, 'errors', response.body.message);
                        }

                    }, (response) => {
                        // error callback
                        this.$set(this, 'errors', response.data);
                    });
                },
                editProject: function(url, update_url, index){
                    this.updateUrl = update_url;
                    this.index = index;

                    this.$http.get(url).then((response) => {
                        if(response.body.success){
                            this.modalTitle = 'Edit Project';
                            this.deleteUrl = '';
                            this.showModal = true;
                            this.project = response.body.project;
                        }else{
                            this.$set(this, 'errors', response.body.message);
                        }

                    }, (response) => {
                        // error callback
                        this.$set(this, 'errors', response.data);
                    });

                },

                deleteProject: function () {

                    this.$http.post(this.deleteUrl, {}).then(function (response) {
                        if(response.body.success){
                            this.projects.splice(this.index, 1);
                        }else{
                            this.$set(this, 'errors', response.body.message);
                        }
                        this.showModal = false;

                    }, (response) => {
                        // error callback
                        this.$set(this, 'errors', response.data);
                    });
                },

                deleteConfirmation: function(url, index){
                    this.modalTitle = 'Delete Project';
                    this.deleteUrl = url;
                    this.index = index;
                    this.showModal = true;
                }
            }
        })
    </script>
@stop