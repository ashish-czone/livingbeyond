@extends('admin::layouts.default')
@section('content')
<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>
        Contacts
    </h1>
</section>
<style>
    .error{
        color:#f00;
    }
</style>
<!-- template for the modal component -->
<script type="text/x-template" id="modal-template">
    <transition name="modal">
        <div class="modal-mask">
            <div class="modal-wrapper">
                <div class="modal-container">

                    <div class="modal-header">
                        <slot name="header">
                            Delete Contact
                        </slot>
                    </div>

                    <div class="modal-body">
                        <slot name="body">
                            Are you sure want to delete this contact.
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
                            <td>@{{ contact.name }}</td>
                            <td>@{{ contact.phone }}</td>
                            <td>@{{ contact.email }}</td>
                            <td>@{{ contact.address }}</td>

                            <td align="center">

                                <a href="#" @click.prevent="editContact(contact.edit_url,contact.id)">Update</a>
                            </td>
                            <td align="center">

                                <a href="#" @click.prevent="deleteConfirmation(contact.delete_url)"><i class="fa fa-fw fa-trash-o"></i></a>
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


                        <form method="POST" v-on:submit.prevent="saveContact" v-if="!this.deleteUrl">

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
                                <p class="error" v-show="!validation.user_id">Please select an user.</p>
                            </div>

                            <div class="form-group">
                                <label>Phone</label>
                                <p class="control has-icon has-icon-right">
                                    <input type="text" name="phone" class="form-control"  value="" v-model="contact.phone">
                                </p>
                                <p class="error" v-show="!validation.phone">Phone cannot be empty.</p>
                            </div>

                            <div class="form-group">
                                <label>Email</label>
                                <p class="control has-icon has-icon-right">
                                    <input type="text" v-model="contact.email" name="email" class="form-control" value="">
                                </p>
                                <p class="error" v-show="!validation.email">Please provide a valid email address.</p>
                            </div>

                            <div class="form-group">
                                <label>Address</label>
                                <p class="control has-icon has-icon-right">
                                    <input type="text" name="address" v-model="contact.address" class="form-control" value="">

                                </p>
                                <p class="error" v-show="!validation.address">Address cannot be empty.</p>
                            </div>

                            <button class="btn btn-primary" @click.prevent="showModal = false"> Cancel</button>
                            <button type="submit" class="btn btn-primary"> Submit</button>

                        </form>


                        <div v-if="this.deleteUrl">
                            Are you sure want to delete this contact.

                            <div>
                                <button class="btn btn-primary" @click="showModal = false"> Cancel</button>
                                <button class="btn btn-primary" @click.prevent="deleteContact"> Ok</button>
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
<!--<script src="https://cdn.jsdelivr.net/vue.validator/2.1.3/vue-validator.min.js"></script>-->

<script>
    //form validation
    //Vue.use(VueValidator);
    var emailRE = /^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/
    //form validation

    Vue.component('modal', {
        template: '#modal-template'
    })

   var tmp= new Vue({
            el: '#contacts-grid',
            data: {
                contact: {user_id:'',phone:'', email: '', address:''},
                contacts:{!! $contacts !!},
                saveUrl: '{!! $saveUrl !!}',
                errors: {},
                showModal: false,
                deleteUrl: '',
                updateUrl: '',
                index:'',
                modalTitle: '',
                users:{!! $users !!}
        },
        computed: {
            validation: function () {

                return {
                    user_id: this.contact.user_id!='0' && this.contact.user_id!=''?true:false,
                    phone: !!this.contact.phone,
                    email: emailRE.test(this.contact.email),
                    address: !!this.contact.address,
                }
            },
            isValid: function () {

                var validation = this.validation
                return Object.keys(validation).every(function (key) {
                    return validation[key]
                })
            }
        },

        methods: {
            createContact: function () {
                        this.showModal = true;
                        this.modalTitle = 'Add Contact';
                        this.contact= {user_id:'',phone:'', email: '', address:''};
            },

            saveContact: function () {
       if(this.isValid){
                    var url=this.saveUrl;
                    this.$http.post(url, this.contact).then((response)=> {
                        if(response.body.result){
                        this.contacts=response.body.data.contacts;
                        this.showModal = false;
                    }else{
                        console.log("Error");
                    }

                }, (response) => {
                        // error callback
                        console.log("Error");
                    });



                }
            },

            editContact:function(url,id){
                    //console.log('edit - ',url,' - ',id);
                this.deleteUrl = '';
                this.$http.get(url).then((response)=> {
                    //console.log(response);
                    if(response.body.result){
                        this.contact=response.body.data.contact[0];

                }else{
                    console.log("Error");
                }
                this.modalTitle="Edit Contact";
                this.showModal = true;

            }, (response) => {
                    // error callback
                    console.log("Error");
                });
            },

            deleteContact:function(){
                //console.log('delete - ',url,' - ',id);
                this.$http.post(this.deleteUrl).then((response)=> {
                    //console.log(response);
                    if(response.body.result){
                    this.contacts=response.body.data.contacts;
                        this.showModal = false;
                }else{
                    console.log("Error");
                }

            }, (response) => {
                    // error callback
                    console.log("Error");
                });

                this.deleteUrl = '';
            },
            deleteConfirmation: function(url){
                this.modalTitle = 'Delete Contact';
                this.deleteUrl = url;
                this.showModal = true;
            }
        }//end of methods attribute

    })
</script>
@stop