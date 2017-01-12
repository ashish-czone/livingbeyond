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
                                <a href="#" @click.prevent="deleteTicket(ticket.delete_url, index)"><i class="fa fa-fw fa-trash-o"></i></a>
                                <a href="#" @click.prevent="showConfirmation(ticket.delete_url, index)"><i class="fa fa-fw fa-trash-o"></i></a>
                            </td>
                        </tr>

                    </table>
                </div>
                <!-- /.box-body -->

                <modal v-if="showModal" @close="showModal = false">
                    <div slot="footer">
                        <button class="btn btn-primary" @click="showModal = false"> Cancel</button>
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
            errors: [],
            showModal: false,
            deleteUrl: '',
            index: ''
        },
        methods: {
            deleteTicket: function () {

                this.$http.post(this.deleteUrl, {}).then(function (response) {
                    if(response.body.success){
                        this.tickets.splice(this.index, 1);
                    }else{
                        this.$set(this, 'errors', response.body.message);
                    }
                    this.showModal = false;

                }, (response) => {
                    // error callback
                    this.$set(this, 'errors', response.data);
                });
            },

            showConfirmation: function(url, index){
                this.deleteUrl = url;
                this.index = index;
                this.showModal = true;
            }
        }
    })
</script>
@stop