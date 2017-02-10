@extends('admin::layouts.default')
@section('content')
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

                <div>
                    <a @click.prevent="toggleFilter">Filter</a>
                    <div>
                        <form method="POST" @submit.prevent="applyFilter" v-if="this.showFilter">
                            <p>
                                <label>Email</label>
                                <input type="text" class="form-control" v-model="filter.email" value="">
                            </p>
                            <p>
                                <label>Subscription Type</label>
                                <input type="text" class="form-control" v-model="filter.subscription_type" value="">
                            </p>
                            <p>
                                <button class="btn btn-primary"> Search</button>
                            </p>
                        </form>
                    </div>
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

                <div class="box-header">

                    @can('add', \Czone\Subscriptions\Models\Subscription::class)
                    <button type="button" class="btn btn-primary btn-flat" style="float: right"  @click="createSubscription()">Add New</button>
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
                            <td>@{{subscription.email}}</td>
                            <td>@{{subscription.title}}</td>
                            <td>@{{subscription.starting_from}}</td>
                            <td>@{{subscription.expiring_at}}</td>

                            <td align="center">

                                <a href="#" @click.prevent="editSubscription(subscription.subscription_id, index)">Update</a>
                            </td>
                            <td align="center">

                                <a href="#" @click.prevent="deleteConfirmation(index)"><i class="fa fa-fw fa-trash-o"></i></a>
                            </td>
                        </tr>

                        <tr v-if="subscriptions == ''">
                            <td colspan="6" align="center">No Subscriptions found.</td>
                        </tr>


                    </table>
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
                subscriptions: {!! $subscriptions or '' !!},
                subscriptionTypes: {!! $subscriptionTypes or '' !!},
                createUrl: '{!! route('admin.subscription.create') !!}',
                saveUrl: '{!! route('admin.subscription.store') !!}',
                searchUrl: '{!! route('admin.subscription.search') !!}',
                deleteUrl: '{!! route('admin.subscription.delete', 'SUBSCRIPTION') !!}',
                updateUrl: '{!! route('admin.subscription.update', 'SUBSCRIPTION') !!}',
                editUrl: '{!! route('admin.subscription.edit', 'SUBSCRIPTION') !!}',
                errors: [],
                showModal: false,
                showDeleteModal: false,
                index: '',
                modalTitle: '',
                subscription: {},
                filter: {},
                showFilter: false,
                filterApplied: false
            },
            methods: {
                createSubscription: function(){

                    this.$http.get(this.createUrl, {}).then(function (response) {
                        if(response.body.success){
                            this.showModal = true;
                            this.modalTitle = 'Add Subscription';
                            this.subscription = {};
                        }else{
                            this.$set(this, 'errors', response.body.message);
                        }

                    }, (response) => {
                        // error callback
                        this.$set(this, 'errors', response.data);
                    });
                },
                saveSubscription: function(id){

                    if(id){
                        var url = this.routeUrl(this.updateUrl, {SUBSCRIPTION: id});
                    }else{
                        var url = this.saveUrl;
                    }

                    this.$http.post(url, this.subscription).then((response) => {
                        if(response.body.success){
                            this.showModal = false;
                            if(id){
                                this.subscriptions[this.index] = response.body.subscription;
                            }else{
                                this.subscriptions.push(response.body.subscription);
                            }

                        }else{
                            this.$set(this, 'errors', response.body.message);
                        }

                    }, (response) => {
                        // error callback
                        this.$set(this, 'errors', response.data);
                    });
                },
                editSubscription: function(id, index){

                    var url = this.routeUrl(this.editUrl, {SUBSCRIPTION: id});

                    this.$http.get(url).then((response) => {
                        if(response.body.success){
                            this.modalTitle = 'Edit Subscription';
                            this.showModal = true;
                            this.subscription = response.body.subscription;
                            this.index = index;
                        }else{
                            this.$set(this, 'errors', response.body.message);
                        }

                    }, (response) => {
                        // error callback
                        this.$set(this, 'errors', response.data);
                    });

                },

                deleteSubscription: function () {

                    var subscriptionId= this.subscriptions[this.index].subscription_id;
                    var url = this.routeUrl(this.deleteUrl, {SUBSCRIPTION: subscriptionId});

                    this.$http.post(url, {}).then(function (response) {
                        if(response.body.success){
                            this.subscriptions.splice(this.index, 1);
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
                    this.modalTitle = 'Delete Subscription';
                    this.index = index;
                    this.showModal = true;
                    this.showDeleteModal = true;
                },
                toggleFilter: function(){
                    this.showFilter = !this.showFilter;
                },
                applyFilter:function(){
                    if(Object.keys(this.filter).length){
                        this.$http.post(this.searchUrl, this.filter).then( (response) => {
                            if(response.body.success){
                                this.subscriptions = response.body.subscriptions;
                                this.showFilter = !this.showFilter;
                                this.filterApplied = true;
                            }

                        }, (response) => {

                        })
                    }

                },
                removeFilter:function(field){

                    if(field == 'subscription_type'){
                        delete this.filter.subscription_type;
                    }else if(field == 'email'){
                        delete this.filter.email;
                    }

                    this.$http.post(this.searchUrl, this.filter).then( (response) => {
                        if(response.body.success){
                            this.subscriptions = response.body.subscriptions;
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