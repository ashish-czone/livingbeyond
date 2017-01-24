@extends('admin::layouts.default')
@section('content')
<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>
        Contacts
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

            <div class="box" id="contacts-grid">

                <div class="box-header">
                    <button type="button" class="btn btn-primary btn-flat" style="float: right"  @click="createContact()">Add New</button>
                    @if(Session::has('message'))
                    <p class="alert {{ Session::get('alert-class', 'alert alert-success') }} js-fadeout-message">{{ Session::get('message') }}</p>
                    @endif
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                    <table id="ticketList" class="table table-bordered table-striped">
                        <thead>
                        <tr>
                            <th>Sno</th>
                            <th>User</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Address</th>
                            <th>Update</th>
                            <th>Delete</th>
                        </tr>
                        </thead>
                        <tbody>

                        <tr v-for="(contact, index) in contacts">
                            <td>@{{ index+1 }}</td>
                            <td>@{{ contact.user_id }}</td>
                            <td>@{{ contact.phone }}</td>
                            <td>@{{ contact.email }}</td>
                            <td>@{{ contact.address }}</td>

                            <td align="center">

                                <a href="#">Update</a>
                            </td>
                            <td align="center">

                                <a href="#"><i class="fa fa-fw fa-trash-o"></i></a>
                            </td>
                        </tr>

                        <tr v-if="contacts.length == 0">
                            <td colspan="7" align="center">No Contacts found.</td>
                        </tr>


                    </table>
                </div>
                <!-- /.box-body -->

                <modal v-if="showModal">
                    <h3 slot="header">@{{ modalTitle }}</h3>

                    <div slot="body">
                        <form method="POST" @submit.prevent="saveContact">

                            <div class="form-group">
                                <label>User</label>
                                <p class="control has-icon has-icon-right">
                                    <select name="user_id" v-model="contact.user_id">
                                        <option value="0">Select User</option>
                                        <option v-for="option in users" v-bind:value="option.id">
                                            @{{ option.name }}
                                        </option>
                                    </select>
                                </p>
                            </div>

                            <div class="form-group">
                                <label>Phone</label>
                                <p class="control has-icon has-icon-right">
                                    <input type="text" name="phone" class="form-control"  value="" v-model="contact.phone">
                                </p>
                            </div>

                            <div class="form-group">
                                <label>Email</label>
                                <p class="control has-icon has-icon-right">
                                    <input type="text" v-model="contact.email" name="email" class="form-control" value="">
                                </p>
                            </div>

                            <div class="form-group">
                                <label>Address</label>
                                <p class="control has-icon has-icon-right">
                                    <input type="text" name="address" v-model="contact.address" class="form-control" value="">
                                </p>
                            </div>

                            <button class="btn btn-primary" @click.prevent="showModal = false"> Cancel</button>
                            <button type="submit" class="btn btn-primary"> Submit</button>
                        </form>

                        <div v-if="this.deleteUrl">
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
        <!-- testing vue -->

        <!-- testing vue -->
    </div>
</section>
@stop

@section('script')
<script>
    document.currentScript.src ='';
    Vue.component('modal', {
        template: '#modal-template'
    })

   var tmp= new Vue({
        el: '#contacts-grid',
        data: {
            contacts:{!! $contacts !!},
            saveUrl: '{!! $saveUrl !!}',
            errors: {},
            showModal: false,
            deleteUrl: '',
            updateUrl: '',
            index:'',
            modalTitle: '',
            contact: {},
            users:{!! $users !!}
    },
        methods: {
            createContact: function () {
                        this.showModal = true;
                        this.modalTitle = 'Add Contact';
                        this.contact = {};

            },

            saveContact: function(){
                var url=this.saveUrl;

                $.ajax({
                    url: url,
                    data:this.contact,
                    method: 'POST',
                    success: function (data) {
                        console.log(data);
                       if(data.result)
                       {
                           console.log("hello");
                           this.contacts=data.contacts;
                       }
                    },
                    error: function (error) {
                        console.log(data)
                    }
                });

            }
        }

    })
</script>
@stop