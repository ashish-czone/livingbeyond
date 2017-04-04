@extends('theme.layouts.default')
@section('content')
<template id="admin-notifications">
    <div class="box">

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
                    <th>Channel</th>
                    <th>Subject</th>
                    <th>Update</th>

                </tr>
                </thead>
                <tbody>


                <tr v-for="(template, index) in templates">
                    <td>@{{template.name}}</td>
                    <td>@{{template.channel}}</td>
                    <td>@{{template.subject}}</td>
                    <td>

                        <a title="update" href="#" @click.prevent="editTemplate(template.template_id, index)"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></a>
                    </td>
                </tr>

            </table>
        </div>
        <!-- /.box-body -->

        <modal v-if="showModal" @close="showModal = false">
            <div slot="body">
                <form method="POST" @submit.prevent="updateTemplate(template.template_id)">

                    <div class="form-group">
                        <label>Event : @{{ template.name }}</label>
                    </div>

                    <div class="form-group">
                        <label>Channel : @{{ template.channel }}</label>
                    </div>

                    <div class="form-group">
                        <label>Subject</label>
                        <p class="control has-icon has-icon-right">
                            <input type="text" name="subject" class="form-control" v-model="template.subject" value="">
                        </p>
                    </div>

                    <div class="form-group">
                        <label>Body</label>
                        <p class="control has-icon has-icon-right">
                            <textarea class="" rows="5" placeholder="Content"  v-model="template.body" style="width: 100%"></textarea>
                        </p>
                    </div>



                    <button class="btn btn-primary" @click.prevent="showModal = false"> Cancel</button>
                    <button type="submit" class="btn btn-primary"> Submit</button>
                </form>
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
                            Edit Template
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
                            <button class="modal-default-button" @click="">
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
        Manage Templates
    </h1>
</section>

<!-- Main content -->
<section class="content">

    <div class="row">
        <div class="col-xs-12" id="templates-grid">

            <!-- /.box -->
                <adminnotifications :templates='<?php echo json_encode($templates) ?>'
                                    edit-url="<?php echo route('admin.template.edit', 'TEMPLATE') ?>"
                                    update-url="<?php echo route('admin.template.update', 'TEMPLATE') ?>"
                >

                </adminnotifications>

            <!-- /.box -->
        </div>
        <!-- /.col -->
    </div>
</section>

@stop

@section('script')
    <script>

        /*Vue.component('modal', {
            template: '#modal-template'
        })*/

        new Vue({
            el: '#templates-grid',
        })
    </script>
@stop