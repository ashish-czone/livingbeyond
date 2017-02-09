@extends('admin::layouts.default')
@section('content')
        <!-- Content Header (Page header) -->
<section class="content-header">
    <h1>
        Project Tickets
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
                            Delete Project Ticket
                        </slot>
                    </div>

                    <div class="modal-body">
                        <slot name="body">
                            Are you sure want to delete this project ticket.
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

            <div class="box" id="project-tickets-grid">

                <div class="box-header">

                    @can('add', \Czone\Ticket\Models\Ticket::class)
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

                        <tr v-for="(projectTicket, index) in projectTickets">
                            <td>@{{projectTicket.title}}</td>
                            <td>@{{projectTicket.description}}</td>

                            <td>

                                <a href="#" @click.prevent="editProject(projectTicket.ticket_id, index)">Update</a>
                            </td>
                            <td>

                                <a href="#" @click.prevent="deleteConfirmation(index)"><i class="fa fa-fw fa-trash-o"></i></a>
                            </td>
                        </tr>



                        <tr v-if="projectTickets == ''">
                            <td colspan="4" align="center">No projects found.</td>
                        </tr>


                    </table>
                </div>
                <!-- /.box-body -->

                <modal v-if="showModal">
                    <h3 slot="header">@{{ modalTitle }}</h3>

                    <div slot="body">
                        <form method="POST" @submit.prevent="saveProject(projectTicket.ticket_id)" v-if="!this.showDeleteModal">

                            <div class="form-group">
                                <label>Project</label>
                                <p class="control has-icon has-icon-right">
                                    <select v-model="projectTicket.ticketable_id" class="form-control">
                                        <option value="">--Project--</option>
                                        <option v-for="project in projects" :value="project.id">
                                            @{{ project.title }}
                                        </option>
                                    </select>
                                </p>
                            </div>

                            <div class="form-group">
                                <label>Title</label>
                                <p class="control has-icon has-icon-right">
                                    <input type="text" name="title" class="form-control" v-model="projectTicket.title" value="">
                                </p>
                            </div>

                            <div class="form-group">
                                <label>Description</label>
                                <p class="control has-icon has-icon-right">
                                    <textarea class="" rows="5" placeholder="Description"  v-model="projectTicket.message" style="width: 100%"></textarea>
                                </p>
                            </div>

                            <button class="btn btn-primary" @click.prevent="showModal = false"> Cancel</button>
                            <button type="submit" class="btn btn-primary"> Submit</button>
                        </form>

                        <div v-if="this.showDeleteModal">
                            Are you sure want to delete this project ticket.

                            <div>
                                <button class="btn btn-primary" @click="showModal = showDeleteModal = false"> Cancel</button>
                                <button class="btn btn-primary" @click.prevent="deleteProject(projectTicket.ticket_id)"> Ok</button>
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
            el: '#project-tickets-grid',
            data: {
                projectTickets: {!! $projectTickets !!},
                projects: {!! $projects !!},
                createUrl: '{!! route('admin.projectTicket.create') !!}',
                saveUrl: '{!! route('admin.projectTicket.store') !!}',
                editUrl: '{!! route('admin.projectTicket.edit', 'TICKET') !!}',
                deleteUrl: '{!! route('admin.projectTicket.delete', 'TICKET') !!}',
                updateUrl: '{!! route('admin.projectTicket.update', 'TICKET') !!}',
                errors: [],
                showModal: false,
                showDeleteModal: false,
                index: '',
                modalTitle: '',
                projectTicket: {},
            },
            methods: {
                createProject: function(){

                    this.$http.get(this.createUrl, {}).then(function (response) {
                        if(response.body.success){
                            this.showModal = true;
                            this.modalTitle = 'Add Project Ticket';
                            this.projectTicket = {};
                        }else{
                            this.$set(this, 'errors', response.body.message);
                        }

                    }, (response) => {
                        // error callback
                        this.$set(this, 'errors', response.data);
                    });
                },
                saveProject: function(id){
                    if(id){
                        var url = this.routeUrl(this.updateUrl, {TICKET: id});
                    }else{
                        var url = this.saveUrl;
                    }

                    this.$http.post(url, this.projectTicket).then((response) => {
                        if(response.body.success){
                            this.showModal = false;
                            if(id){
                                this.projectTickets[this.index] = response.body.projectTicket;
                            }else{
                                this.projectTickets.push(response.body.projectTicket);
                            }

                        }else{
                            this.$set(this, 'errors', response.body.message);
                        }

                    }, (response) => {
                        // error callback
                        this.$set(this, 'errors', response.data);
                    });
                },
                editProject: function(id, index){

                    var url = this.routeUrl(this.editUrl, {TICKET: id});

                    this.$http.get(url).then((response) => {
                        if(response.body.success){
                            this.modalTitle = 'Edit Project Ticket';
                            this.showModal = true;
                            this.projectTicket = response.body.projectTicket;
                            this.index = index;
                        }else{
                            this.$set(this, 'errors', response.body.message);
                        }

                    }, (response) => {
                        // error callback
                        this.$set(this, 'errors', response.data);
                    });

                },

                deleteProject: function () {

                    var ticketId= this.projectTickets[this.index].ticket_id;
                    var url = this.routeUrl(this.deleteUrl, {TICKET: ticketId});

                    this.$http.post(url, {}).then(function (response) {
                        if(response.body.success){
                            this.projectTickets.splice(this.index, 1);
                        }else{
                            this.$set(this, 'errors', response.body.message);
                        }
                        this.showModal = false;
                        this.showDeleteModal = false;

                    }, (response) => {
                        // error callback
                        this.$set(this, 'errors', response.data);
                    });
                },

                deleteConfirmation: function(index){
                    this.modalTitle = 'Delete Project Ticket';
                    this.index = index;
                    this.showModal = true;
                    this.showDeleteModal = true;
                }
            }
        })
    </script>
@stop