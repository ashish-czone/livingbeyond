@extends('theme.layouts.default')
@section('content')

<template id="ticket-template">
    <div class="row">

        <div class="col-xs-12 col-sm-12 col-md-12 text-right">
            <a @click.prevent="toggleFilter" class="btn btn-default"><span class="glyphicon glyphicon-filter"></span>Filter</a>
        </div>

        <form method="POST" @submit.prevent="applyFilter" v-if="this.showFilter" class="form-horizontal">
            <div class="col-xs-12 col-sm-12 col-md-12">
                    <div class="col-md-5">
                        <div class="form-group">
                            <label class="control-label col-md-2" for="name">Name:</label>
                            <div class="col-md-10">
                                <input type="text" name="title" class="form-control" v-model="filter.name" value="" id="name" placeholder="Name:">
                            </div>
                        </div>
                </div>
                <div class="col-md-5">
                    <div class="form-group">
                        <label class="control-label col-md-2" for="email">Email:</label>
                        <div class="col-md-10">
                            <input type="text" name="title" class="form-control" v-model="filter.email" value="" id="email" placeholder="Email:">
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <button class="btn btn-primary"> Search</button>
                    </div>
                </div>
            </div>
        </form>
        <div class="col-md-12">
            <div v-if="this.filterApplied" class="col-md-12">
                Filter applied
                <p v-if="this.filter.name">
                    @{{ this.filter.name }} <a href="#" @click.prevent="removeFilter('name')">*</a>
                </p>
                <p v-if="this.filter.email" class="text-warning">
                    @{{ this.filter.email }} <a href="" @click.prevent="removeFilter('email')">*</a>
                </p>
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
            <div id="no-more-tables">
                <table id="ticketList" class="col-md-12 no-padding table-responsive table-bordered table-striped table-condensed cf">
                    <thead class="cf">
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Message</th>
                        <th>Delete</th>

                    </tr>
                    </thead>
                    <tbody>


                    <tr v-for="(ticket, index) in tickets">
                        <td data-title="Name">@{{ticket.name}}</td>
                        <td data-title="Email">@{{ticket.email}}</td>
                        <td data-title="message">@{{ticket.message}}</td>
                        <td data-title="Delete" align="center">

                            <a href="#" @click.prevent="deleteConfirmation(index)"><i class="fa fa-fw fa-trash-o"></i></a>
                        </td>
                    </tr>

                    <tr v-if="tickets == ''">
                        <td colspan="4" align="center">No tickets found.</td>
                    </tr>

                </table>
            </div>
        </div>
        <!-- /.box-body -->
    <div class="col-md-12">
        <modal v-if="showModal" @close="showModal = false">
            <div slot="footer">
                <button class="btn btn-primary" @click="showModal = showDeleteModal = false"> Cancel</button>
                <button class="btn btn-primary" @click.prevent="deleteTicket"> Ok</button>
            </div>
        </modal>
    </div>
    </div>
</template>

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
                <ticket :tickets='<?php echo json_encode($tickets) ?>'
                        search-url="<?php echo  route('admin.ticket.search') ?>"
                        delete-url="<?php echo route('admin.ticket.delete', 'TICKET') ?>"
                ></ticket>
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
    })*/

    new Vue({
        el: '#tickets-grid',

    })
</script>
@stop