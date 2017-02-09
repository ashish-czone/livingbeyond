@extends('admin::layouts.default')
@section('content')
<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>
        Manage Tickets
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
                            Delete Ticket
                        </slot>
                    </div>

                    <div class="modal-body">
                        <slot name="body">
                            Are you sure want to delete this ticket.
                        </slot>
                    </div>

                    <div class="modal-footer">
                        <slot name="footer">
                            default footer
                            <button class="modal-default-button" @click="$emit('close')">
                            OK
                            </button>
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

            <div class="box" id="tickets-grid">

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

                <div class="box-header">
                  <!--  <h3 class="box-title">Tickets</h3>-->
                    @if(Session::has('message'))
                    <p class="alert {{ Session::get('alert-class', 'alert alert-success') }} js-fadeout-message">{{ Session::get('message') }}</p>
                    @endif
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                    <table id="ticketList" class="table table-bordered table-striped">
                        <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Message</th>
                            <th>Delete</th>

                        </tr>
                        </thead>
                        <tbody>


                        <tr v-for="(ticket, index) in tickets">
                            <td>@{{ticket.name}}</td>
                            <td>@{{ticket.email}}</td>
                            <td>@{{ticket.message}}</td>
                            <td align="center">

                                <a href="#" @click.prevent="deleteConfirmation(index)"><i class="fa fa-fw fa-trash-o"></i></a>
                            </td>
                        </tr>

                        <tr v-if="tickets == ''">
                            <td colspan="4" align="center">No tickets found.</td>
                        </tr>

                    </table>
                </div>
                <!-- /.box-body -->

                <modal v-if="showModal" @close="showModal = false">
                    <div slot="footer">
                        <button class="btn btn-primary" @click="showModal = showDeleteModal = false"> Cancel</button>
                        <button class="btn btn-primary" @click.prevent="deleteTicket"> Ok</button>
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
        el: '#tickets-grid',
        data: {
            tickets: {!! $tickets !!},
            searchUrl: '{!! route('admin.ticket.search') !!}',
            deleteUrl: '{!! route('admin.ticket.delete', 'TICKET') !!}',
            errors: [],
            showModal: false,
            showDeleteModal: false,
            index: '',
            filter: {},
            showFilter: false,
            filterApplied: false
        },
        methods: {
            deleteTicket: function () {

                var ticketId= this.tickets[this.index].ticket_id;
                var url = this.routeUrl(this.deleteUrl, {TICKET: ticketId});

                this.$http.post(url, {}).then(function (response) {
                    if(response.body.success){
                        this.tickets.splice(this.index, 1);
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
                this.index = index;
                this.showModal = true;
                this.showDeleteModal =true;
            },
            toggleFilter: function(){
                this.showFilter = !this.showFilter;
            },
            applyFilter:function(){
                if(Object.keys(this.filter).length){
                    this.$http.post(this.searchUrl, this.filter).then( (response) => {
                        if(response.body.success){
                            this.tickets = response.body.tickets;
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
                        this.tickets = response.body.tickets;
                        if(Object.keys(this.filter).length == 0){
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