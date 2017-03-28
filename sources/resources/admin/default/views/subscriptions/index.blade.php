@extends('theme.layouts.default')
@section('content')
<template id="subscriptions-template">
    <div class="row">

        <div class="col-xs-12 col-sm-12 col-md-12 text-right">
            <a @click.prevent="toggleFilter" class="btn btn-default"><span class="glyphicon glyphicon-filter"></span>Filter</a>
        </div>
                <form method="POST" @submit.prevent="applyFilter" v-if="this.showFilter" class="form-horizontal">
                    <div class="col-md-12">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label col-md-2" for="email">Email:</label>
                                <div class="col-md-10">
                                    <input type="text" class="form-control" v-model="filter.email" value="" id="email" placeholder="Email:">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="control-label col-md-4" for="subscription">Subscription Type:</label>
                                <div class="col-md-8">
                                    <input type="text" class="form-control" v-model="filter.subscription_type" value="" id="subscription" placeholder="Subscription Type:">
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
            <div v-if="this.filterApplied">
                Filter applied
                <div v-if="this.filter.subscription_type">
                    @{{ this.filter.subscription_type }} <a href="#" @click.prevent="removeFilter('subscription_type')">*</a>
                </div>
                <div v-if="this.filter.email">
                    @{{ this.filter.email }} <a href="" @click.prevent="removeFilter('email')">*</a>
                </div>
            </div>
        </div>

        </div>

        <div class="box-header">

            @can('add', \Czone\Subscriptions\Models\Subscription::class)
            <button type="button" class="btn btn-primary btn-flat pull-right" @click="createSubscription()">Add New</button>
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
                        <th>Email</th>
                        <th>Subscription Type</th>
                        <th>Starts From</th>
                        <th>Expires At</th>
                        <th>Update</th>
                        <th>Delete</th>
                    </tr>
                    </thead>
                    <tbody>

                    <tr v-for="(subscription, index) in subscriptions">
                        <td data-title="Email">@{{subscription.email}}</td>
                        <td data-title="Subscription">@{{subscription.title}}</td>
                        <td data-title="Starts From">@{{subscription.starting_from}}</td>
                        <td data-title="Expires At">@{{subscription.expiring_at}}</td>

                        <td data-title="Update:" align="center">

                            <a href="#" @click.prevent="editSubscription(subscription.subscription_id, index)">Update</a>
                        </td>
                        <td data-title="Delete:" align="center">

                            <a href="#" @click.prevent="deleteConfirmation(index)"><i class="fa fa-fw fa-trash-o"></i></a>
                        </td>
                    </tr>

                    <tr v-if="subscriptions == ''">
                        <td colspan="6" align="center">No Subscriptions found.</td>
                    </tr>


                </table>
            </div>
        </div>
        <!-- /.box-body -->

        <modal v-if="showModal">
            <h3 slot="header">@{{ modalTitle }}</h3>

            <div slot="body">
                <form method="POST" @submit.prevent="saveSubscription(subscription.subscription_id)" v-if="!this.showDeleteModal">

                    <div class="form-group">
                        <label>Email</label>
                        <p class="control has-icon has-icon-right">
                            <input type="text" name="user_id" class="form-control" v-model="subscription.user_id" value="">
                        </p>
                    </div>

                    <div class="form-group">
                        <label>Subscription Type @{{ subscription.subscription_type_id }}</label>
                        <p class="control has-icon has-icon-right">
                            <select v-model="subscription.subscription_type_id" class="form-control">
                                <option value="">--Subscription Type--</option>
                                <option v-for="subscriptionTypes in subscriptionTypes" :value="subscriptionTypes.subscription_type_id">
                                    @{{ subscriptionTypes.title }}
                                </option>
                            </select>
                        </p>
                    </div>

                    <div class="form-group">
                        <label>Starting From</label>
                        <p class="control has-icon has-icon-right">
                            <input type="text" name="starting_from" class="form-control" v-model="subscription.starting_from" value="">
                        </p>
                    </div>

                    <div class="form-group">
                        <label>Expiring At</label>
                        <p class="control has-icon has-icon-right">
                            <input type="text" name="	expiring_at" class="form-control" v-model="subscription.	expiring_at" value="">
                        </p>
                    </div>

                    <div class="form-group">
                        <label>Remarks</label>
                        <p class="control has-icon has-icon-right">
                            <textarea class="" rows="5" placeholder="Remarks"  v-model="subscription.remarks" style="width: 100%"></textarea>
                        </p>
                    </div>

                    <button class="btn btn-primary" @click.prevent="showModal = showDeleteModal = false"> Cancel</button>
                    <button type="submit" class="btn btn-primary"> Submit</button>
                </form>

                <div v-if="this.showDeleteModal">
                    Are you sure want to delete this subscription.

                    <div>
                        <button class="btn btn-primary" @click="showModal = false"> Cancel</button>
                        <button class="btn btn-primary" @click.prevent="deleteSubscription"> Ok</button>
                    </div>
                </div>
            </div>
        </modal>

    </div>
</template>
        <!-- Content Header (Page header) -->
<section class="content-header">
    <h1>
        Subscription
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
                            Delete Subscription
                        </slot>
                    </div>

                    <div class="modal-body">
                        <slot name="body">
                            Are you sure want to delete this ticket.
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
                    <subscriptions :subscriptions='<?php echo json_encode($subscriptions) ?>'
                                    :subscription-types='<?php echo json_encode($subscriptionTypes) ?>'
                                   create-url="<?php echo route('admin.subscription.create') ?>"
                                   save-url="<?php echo route('admin.subscription.store') ?>"
                                   search-url="<?php echo route('admin.subscription.search') ?>"
                                   delete-url="<?php echo route('admin.subscription.delete', 'SUBSCRIPTION') ?>"
                                   update-url="<?php echo route('admin.subscription.update', 'SUBSCRIPTION') ?>"
                                   edit-url="<?php echo route('admin.subscription.edit', 'SUBSCRIPTION') ?>"
                    >

                    </subscriptions>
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
            el: '#subscriptions-grid',

        })
    </script>
@stop