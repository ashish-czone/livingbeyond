@extends('theme.layouts.default')
@section('content')

<template id="subscription-types-template">
    <div class="row">
        <div class="col-md-12">
            <div class="box-header">


                @can('add', \Czone\Subscriptions\Models\SubscriptionType::class)
                <button type="button" class="btn btn-primary pull-right"  @click="createSubscription()">Add New</button>
                @endcan

                @if(Session::has('message'))
                <p class="alert {{ Session::get('alert-class', 'alert alert-success') }} js-fadeout-message">{{ Session::get('message') }}</p>
                @endif
            </div>
        </div>

        <!-- /.box-header -->
        <div class="box-body">
            <div class="tabel-date">
                <table id="ticketList" class="table table-bordered table-responsive">
                    <thead>
                    <tr>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Duration Type</th>
                        <th>Duration</th>
                        <th>Amount</th>
                        <th>Update</th>
                        <th>Delete</th>
                    </tr>
                    </thead>
                    <tbody>

                    <tr v-for="(subscriptionType, index) in subscriptionTypes">
                        <td>@{{ subscriptionType.title }}</td>
                        <td>@{{ subscriptionType.description }}</td>
                        <td>@{{ durationTypes[subscriptionType.duration_type] }}</td>
                        <td>@{{ subscriptionType.duration }}</td>
                        <td>@{{ subscriptionType.amount }}</td>
                        <td align="center">

                            <a href="#" @click.prevent="editSubscription(subscriptionType.subscription_type_id, index)">Update</a>
                        </td>
                        <td align="center">

                            <a href="#" @click.prevent="deleteConfirmation(index)"><i class="fa fa-fw fa-trash-o"></i></a>
                        </td>
                    </tr>

                    <tr v-if="subscriptionTypes == ''">
                        <td colspan="6" align="center">No Subscription Type found.</td>
                    </tr>


                </table>
            </div>
        </div>
        <!-- /.box-body -->

        <modal v-if="showModal">
            <h3 slot="header">@{{ modalTitle }}</h3>

            <div slot="body">
                <form method="POST" @submit.prevent="saveSubscription(subscriptionType.subscription_type_id)" v-if="!this.showDeleteModal">

                    <div class="form-group">
                        <label class="control-label" for="title">Title:</label>
                        <p class="control has-icon has-icon-right">
                            <input type="text" name="title" class="form-control" v-model="subscriptionType.title" value="" id="title" placeholder="Title:">
                        </p>
                    </div>
                    <div class="form-group">
                        <label class="control-label" for="description">Description:</label>
                        <p class="control has-icon has-icon-right">
                            <input type="text" name="title" class="form-control" v-model="subscriptionType.description" value="" id="description" placeholder="Description:">
                        </p>
                    </div>
                    <div class="form-group">
                        <label class="control-label" for="duration">Duration Type:</label>
                        <p class="control has-icon has-icon-right">
                            <select v-model="subscriptionType.duration_type" class="form-control" id="duration">
                                <option v-for="(durationType, index) in durationTypes" :value="index">
                                    @{{ durationType }}
                                </option>
                            </select>
                        </p>
                    </div>
                    <div class="form-group">
                        <label for="duration">Duration:</label>
                        <p class="control has-icon has-icon-right">
                            <input type="text" name="title" class="form-control" v-model="subscriptionType.duration" value="" id="duration" placeholder="Duration:">
                        </p>
                    </div>
                    <div class="form-group">
                        <label for="amount">Amount:</label>
                        <p class="control has-icon has-icon-right">
                            <input type="text" name="title" class="form-control" v-model="subscriptionType.amount" value="" id="amount:" placeholder="Amount:">
                        </p>
                    </div>
                    <div class="form-group">
                        <button class="btn btn-primary btn-cancle" @click.prevent="showModal = false"> Cancel</button>
                        <button type="submit" class="btn btn-primary"> Submit</button>
                    </div>
                </form>

                <div v-if="this.showDeleteModal">
                    Are you sure want to delete this subscription type.

                    <div>
                        <button class="btn btn-primary" @click="showModal = showDeleteModal = false"> Cancel</button>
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
       Subscription Types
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

            <div class="box" id="subscription-Types-grid">
                <subscriptiontypes :subscriptiontypes='<?php echo json_encode($subscription_types) ?>'
                                    :duration-types='<?php echo json_encode($durationTypes) ?>'
                                   create-url="<?php echo route('admin.subscriptionType.create') ?>"
                                   save-url="<?php echo route('admin.subscriptionType.store') ?>"
                                   delete-url="<?php echo route('admin.subscriptionType.delete', 'SUBSCRIPTION_TYPE') ?>"
                                   update-url="<?php echo route('admin.subscriptionType.update', 'SUBSCRIPTION_TYPE')  ?>"
                                   edit-url="<?php echo route('admin.subscriptionType.edit', 'SUBSCRIPTION_TYPE') ?>"
                ></subscriptiontypes>
            </div>
            <!-- /.box -->
        </div>
        <!-- /.col -->
    </div>
</section>
@stop

@section('script')
<script>

  /*  Vue.component('modal', {
        template: '#modal-template'
    })*/

    new Vue({
        el: '#subscription-Types-grid',

    })
</script>
@stop