@extends('admin::layouts.default')
@section('content')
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

                <div class="box-header">
                    @can('add', \Czone\Subscriptions\Models\SubscriptionType::class)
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
                <!-- /.box-body -->

                <modal v-if="showModal">
                    <h3 slot="header">@{{ modalTitle }}</h3>

                    <div slot="body">
                        <form method="POST" @submit.prevent="saveSubscription(subscriptionType.subscription_type_id)" v-if="!this.showDeleteModal">

                            <div class="form-group">
                                <label>Title</label>
                                <p class="control has-icon has-icon-right">
                                    <input type="text" name="title" class="form-control" v-model="subscriptionType.title" value="">
                                </p>
                            </div>

                            <div class="form-group">
                                <label>Description</label>
                                <p class="control has-icon has-icon-right">
                                    <input type="text" name="title" class="form-control" v-model="subscriptionType.description" value="">
                                </p>
                            </div>

                            <div class="form-group">
                                <label>Duration Type</label>
                                <p class="control has-icon has-icon-right">
                                    <select v-model="subscriptionType.duration_type" class="form-control">
                                        <option v-for="(durationType, index) in durationTypes" :value="index">
                                            @{{ durationType }}
                                        </option>
                                    </select>
                                </p>
                            </div>

                            <div class="form-group">
                                <label>Duration</label>
                                <p class="control has-icon has-icon-right">
                                    <input type="text" name="title" class="form-control" v-model="subscriptionType.duration" value="">
                                </p>
                            </div>

                            <div class="form-group">
                                <label>Amount</label>
                                <p class="control has-icon has-icon-right">
                                    <input type="text" name="title" class="form-control" v-model="subscriptionType.amount" value="">
                                </p>
                            </div>

                            <button class="btn btn-primary" @click.prevent="showModal = false"> Cancel</button>
                            <button type="submit" class="btn btn-primary"> Submit</button>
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
        el: '#subscription-Types-grid',
        data: {
            subscriptionTypes: {!! $subscription_types or '' !!},
            durationTypes: {!! $durationTypes or '' !!},
            createUrl: '{!! route('admin.subscriptionType.create') !!}',
            saveUrl: '{!! route('admin.subscriptionType.store') !!}',
            deleteUrl: '{!! route('admin.subscriptionType.delete', 'SUBSCRIPTION_TYPE') !!}',
            updateUrl: '{!! route('admin.subscriptionType.update', 'SUBSCRIPTION_TYPE') !!}',
            editUrl: '{!! route('admin.subscriptionType.edit', 'SUBSCRIPTION_TYPE') !!}',
            errors: [],
            showModal: false,
            showDeleteModal: false,
            index: '',
            modalTitle: '',
            subscriptionType: {}
        },
        methods: {
            createSubscription: function(){

                this.$http.get(this.createUrl, {}).then(function (response) {
                    if(response.body.success){
                        this.showModal = true;
                        this.modalTitle = 'Add Subscription Type';
                        this.subscriptionType = {};
                        this.subscriptionType.duration_type = 'M';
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
                    var url = this.routeUrl(this.updateUrl, {SUBSCRIPTION_TYPE: id});
                }else{
                    var url = this.saveUrl;
                }

                this.$http.post(url, this.subscriptionType).then((response) => {
                    if(response.body.success){
                        this.showModal = false;
                        if(id){
                            this.subscriptionTypes[this.index] = response.body.subscriptionType;
                        }else{
                            this.subscriptionTypes.push(response.body.subscriptionType);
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

                var url = this.routeUrl(this.editUrl, {SUBSCRIPTION_TYPE: id});

                this.$http.get(url).then((response) => {
                    if(response.body.success){
                        this.modalTitle = 'Edit Subscription Type';
                        this.showModal = true;
                        this.subscriptionType = response.body.subscriptionType;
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

                var subscriptionTypeId= this.subscriptionTypes[this.index].subscription_type_id;
                var url = this.routeUrl(this.deleteUrl, {SUBSCRIPTION_TYPE: subscriptionTypeId});

                this.$http.post(url, {}).then(function (response) {

                    if(response.body.success){
                        this.subscriptionTypes.splice(this.index, 1);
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
                this.modalTitle = 'Delete Subscription Type';
                this.index = index;
                this.showModal = true;
                this.showDeleteModal = true;
            }
        }
    })
</script>
@stop