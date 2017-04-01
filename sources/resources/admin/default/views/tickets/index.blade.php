@extends('theme.layouts.default')
@section('content')

<template id="ticket-template">
    <div class="box">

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