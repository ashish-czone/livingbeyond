@extends('admin::layouts.default')
@section('content')
<section class="content-header">
    <h1>
        <?php echo $title; ?>
    </h1>
</section>
<style>.errors{
        color: #ff0000;
    }</style>
<!-- template for the modal component -->
<script type="text/x-template" id="modal-template">
    <transition name="modal">
        <div class="modal-mask">
            <div class="modal-wrapper">
                <div class="modal-container">

                    <div class="modal-header">
                        <slot name="header">
                            Delete Client
                        </slot>
                    </div>

                    <div class="modal-body">
                        <slot name="body">
                            Are you sure want to delete this client.
                        </slot>
                    </div>

                </div>
            </div>
        </div>
    </transition>
</script>

<section class="content">

    <div class="row">
        <div class="col-xs-12">

            <!-- /.box -->

            <div class="box" id="clients-grid">

                <div class="box-header">
                    <button type="button" class="btn btn-primary btn-flat" style="float: right"  @click="showCreatePopUp()">Add New</button>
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
                            <th>Client Name</th>
                            <th>Phone</th>
                            <th>Contact Person</th>
                            <th>Email</th>
                            <th>Website</th>
                            <th>Address</th>
                            <th>Office</th>
                            <th>Reff</th>
                            <th>Update</th>
                            <th>Delete</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr v-for="(cnt,ind) in clients">
                            <td>@{{ ind+1 }}</td>
                            <td>@{{ cnt.name }}</td>
                            <td>@{{ cnt.phone }}</td>
                            <td>@{{ cnt.contact_person }}</td>
                            <td>@{{ cnt.email }}</td>
                            <td>@{{ cnt.website }}</td>
                            <td>@{{ cnt.address }}</td>
                            <td>@{{ cnt.office_address }}</td>
                            <td>@{{ cnt.reffrence }}</td>
                            <td align="center">
                                <a href="#" @click.prevent="editClient(cnt.edit_url)">Update</a>
                            </td>
                            <td align="center">
                                <a href="#" @click.prevent="deleteConfirmation(cnt.delete_url)"><i class="fa fa-fw fa-trash-o"></i></a>
                            </td>
                        </tr>

                        <tr>
                            <td colspan="11" align="center" v-if="clients.length==0">No Clients Found.</td>
                        </tr>


                    </table>
                </div>
                <!-- /.box-body -->

                <modal v-if="showModal">
                    <h3 slot="header">@{{ modalTitle }}</h3>

                    <div slot="body">
                        <!-- if user is not authorized to add clients message will be displayed -->
                        <p class="errors" v-if="message">@{{ message }}</p>
                        <form method="POST" @submit.prevent="saveClient()" v-if="!deleteUrl">

                            <div class="form-group">
                                <label>Client Name</label>
                                <p class="control has-icon has-icon-right">
                                    <input type="text" class="form-control" name="name" v-model="client.name" />
                                </p>
                                <p class="errors" v-if="errors.name"> @{{ errors.name[0] }}</p>
                            </div>

                            <div class="form-group">
                                <label>Phone</label>
                                <p class="control has-icon has-icon-right">
                                    <input type="text" name="phone" class="form-control"  value="" v-model="client.phone" >
                                </p>
                                <p class="errors" v-if="errors.phone"> @{{ errors.phone[0] }}</p>
                            </div>
                            <div class="form-group">
                                <label>Contact Person</label>
                                <p class="control has-icon has-icon-right">
                                    <input type="text" name="contact_person" class="form-control" v-model="client.contact_person"  value="" >
                                </p>
                                <p class="errors" v-if="errors.contact_person"> @{{ errors.contact_person[0] }}</p>
                            </div>
                            <div class="form-group">
                                <label>Email</label>
                                <p class="control has-icon has-icon-right">
                                    <input type="text"  name="email" class="form-control" v-model="client.email" value="">
                                </p>
                                <p class="errors" v-if="errors.email"> @{{ errors.email[0] }}</p>
                            </div>
                            <div class="form-group">
                                <label>Website</label>
                                <p class="control has-icon has-icon-right">
                                    <input type="text" v-model="client.website"  name="website" class="form-control" value="">
                                </p>
                                <p class="errors" v-if="errors.website"> @{{ errors.website[0] }}</p>
                            </div>

                            <div class="form-group">
                                <label>Address</label>
                                <p class="control has-icon has-icon-right">
                                    <input type="text" name="address" v-model="client.address"  class="form-control" value="">
                                </p>
                                <p class="errors" v-if="errors.address"> @{{ errors.address[0] }}</p>
                            </div>
                            <div class="form-group">
                                <label>Office Address</label>
                                <p class="control has-icon has-icon-right">
                                    <input type="text" name="office_address" v-model="client.office_address"  class="form-control" value="">
                                </p>
                                <p class="errors" v-if="errors.office_address"> @{{ errors.office_address[0] }}</p>
                            </div>
                            <div class="form-group">
                                <label>Type</label>
                                <p class="control has-icon has-icon-right">
                                    <span v-for="type in types"><input type="radio"  v-model="client.type" name="type" v-bind:value="type" :checked="client.type == type">@{{ type }}</span>
                                </p>
                                <p class="errors" v-if="errors.type"> @{{ errors.type[0] }}</p>
                            </div>
                            <div class="form-group">
                                <label>Reffrence</label>
                                <p class="control has-icon has-icon-right">
                                    <input type="text" name="reffrence" v-model="client.reffrence"  class="form-control" value="">
                                </p>
                                <p class="errors" v-if="errors.reffrence"> @{{ errors.reffrence[0] }}</p>
                            </div>

                            <button class="btn btn-primary" @click.prevent="showModal = false"> Cancel</button>
                            <button type="submit" class="btn btn-primary"> Submit</button>

                        </form>


                        <div v-if="this.deleteUrl">
                            Are you sure want to delete this client.

                            <div>
                                <button class="btn btn-primary" @click="showModal = false"> Cancel</button>
                                <button class="btn btn-primary" @click.prevent="deleteClient"> Ok</button>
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
<script src="<?php //echo asset('czone/clients/clients.js');?>"></script>
<script>
    // write your costom javascript here
    Vue.component('modal', {
        template: '#modal-template'
    })

  var clientApp= new Vue({
        el: '#clients-grid',
        data: {
                    clients:{!! $clients !!},
                    client:{name:'',phone:'',contact_person:'',email:'',website:'',address:'',office_address:'',type:'',reffrence:''},
                    types: {!! $types !!},
                    showModal: false,
                    modalTitle: '',
                    saveUrl: '{!! $saveUrl !!}',
                //errors shows validation errors of laravel
                    errors:{name:'',phone:'',contact_person:'',email:'',website:'',address:'',office_address:'',type:'',reffrence:''},
                    message:'',
                    deleteUrl:''
            },
    methods: {
        showCreatePopUp: function(){
            this.showModal= true;
            this.modalTitle= 'Add Client';
            this.client={name:'',phone:'',contact_person:'',email:'',website:'',address:'',office_address:'',type:this.types[0],reffrence:''};
            errors={name:'',phone:'',contact_person:'',email:'',website:'',address:'',office_address:'',type:'',reffrence:''};
        },
        saveClient: function()
        {
            this.$http.post(this.saveUrl,this.client).then((response)=>{
                //success
                //for handling any exception thrown by laravel
                if(response.body.message)
                {
                    this.message=response.body.message;
                    return true;
                }
                if(response.body.result==1)
                {
                    this.clients=response.body.data.clients;
                    this.showModal = false;
                }else{
                    console.log("Error",response);
                }
                console.log('success',response);
            },(response)=>{
                //failed
                this.errors=response.data;
                console.log('fail',response);
            });
        },//end of saveClient

        editClient: function(editUrl)
        {
            console.log(editUrl);
            this.modalTitle= 'Edit Client';
            this.showModal = true;
            this.$http.post(editUrl).then((response)=>{
                //success
                //for handling any exception thrown by laravel
                if(response.body.message)
                {
                    this.message=response.body.message;
                    return true;
                }
                if(response.body.result==1)
                {
                    this.client=response.body.data.client;
                }else{
                    console.log("Error",response);
                }
                console.log('success',response);

            },(response)=>{
                //failed
                this.errors=response.data;
                console.log('fail',response);
            });
        },// end of editClient
        deleteClient: function()
        {
            if(this.deleteUrl!='')
            {

                this.$http.post(this.deleteUrl).then((response)=>{
                    //success
                    //for handling any exception thrown by laravel
                    if(response.body.message)
                    {
                        this.message=response.body.message;
                        return true;
                    }
                    if(response.body.result==1)
                    {
                        this.clients=response.body.data.clients;
                        this.deleteUrl='';
                        this.showModal = false;
                    }else{
                        console.log("Error",response);
                    }
                    console.log('success',response);

                },(response)=>{
                    //failed
                    this.errors=response.data;
                    console.log('fail',response);
                });

            }
            console.log(this.deleteUrl);

        },//end of deleteClient
        deleteConfirmation: function(url){
            this.modalTitle = 'Delete Client';
            this.deleteUrl = url;
            this.showModal = true;
        }

    }// end of methods
    })
</script>
@stop