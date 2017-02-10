@extends('admin::layouts.default')
@section('content')

<section class="content-header">
    <h1>
        Documents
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
                            Delete Document
                        </slot>
                    </div>

                    <div class="modal-body">
                        <slot name="body">
                            Are you sure want to delete this document.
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

            <div class="box" id="documents-grid">

                <div class="box-header">
                    <button type="button" class="btn btn-primary btn-flat" style="float: right" @click="showPopUp">Add New</button>
                    @if(Session::has('message'))
                    <p class="alert {{ Session::get('alert-class', 'alert alert-success') }} js-fadeout-message">{{ Session::get('message') }}</p>
                    @endif

                </div>
                <!-- /.box-header -->
                <div class="box-body">
                    <table class="table table-bordered">
                        <thead>
                        <tr>
                            <td>Sno</td>
                            <th>Title</th>
                            <th>Type</th>
                            <th>Image</th>
                            <th>Owner</th>
                            <th>Created By</th>
                            <th>Updated By</th>
                            <th>Update</th>
                            <th>Delete</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr  v-for="(doc,index) in documents">
                            <td>@{{ index+1 }}</td>
                            <td>@{{ doc.title }}</td>
                            <td>@{{ doc.type }}</td>
                            <td><img v-bind:src="path+'/'+doc.file_path" width="100" /></td>
                            <td>@{{ doc.owner_name }}</td>
                            <td>@{{ doc.created_name }}</td>
                            <td>@{{ doc.updated_name }}</td>
                            <td><a href="#" @click="editDocument(doc.adminEditUrl,doc.adminUpdateUrl,index)">update</a></td>
                            <td><a href="#" @click="confirmDelete(doc.adminDeleteUrl,index)"><i class="fa fa-fw fa-trash-o"></i></a></td>
                        </tr>
                        <tr v-if="documents.length==0"><td colspan="8">Records Not Found</td></tr>
                        </tbody>
                    </table>
                </div>
                <!-- /.box-body -->

                <!--POPUP CODE START---->
                <modal v-if="showModal">
                    <h3 slot="header">@{{ modalTitle }}</h3>

                    <div slot="body">
                        <p v-if="message">@{{message}}</p>
                        <form method="POST" enctype="multipart/form-data" @submit.prevent="saveDocument" v-if="!deleteUrl">

                            <div class="form-group">
                                <label>Document User</label>
                                <p class="control has-icon has-icon-right">
                                    <select name="user" v-model="document.user">
                                        <option value="">Select User</option>
                                        <option v-for="user in users" :value="user.id">
                                            @{{ user.name }}
                                        </option>
                                    </select>
                                </p>
                                <p class="errors" v-if="errors.user"> @{{ errors.user[0] }}</p>
                            </div>

                            <div class="form-group">
                                <label>Document Type</label>
                                <p class="control has-icon has-icon-right">
                                    <select name="type" v-model="document.type">
                                        <option value="">Select Type</option>
                                        <option v-for="(documentType,index) in documentTypes" :value="index">
                                            @{{ documentType }}
                                        </option>
                                    </select>
                                </p>
                                <p class="errors" v-if="errors.type"> @{{ errors.type[0] }}</p>
                            </div>

                            <div class="form-group">
                                <label>Title</label>
                                <p class="control has-icon has-icon-right">
                                    <input type="text" name="title" class="form-control" v-model="document.title">
                                </p>
                                <p class="errors" v-if="errors.title"> @{{ errors.title[0] }}</p>
                            </div>

                            <div class="form-group" v-if="document.file_path">
                                <label>File</label>
                                <p class="control has-icon has-icon-right">
                                    <img v-bind:src="path+'/'+document.file_path" width="100" />
                                </p>
                            </div>

                            <div class="form-group">
                                <label>Choose</label>
                                <p class="control has-icon has-icon-right">
                                    <input type="file" name="file" class="form-control"  @change="onFileChange" />
                                </p>
                                <p class="errors" v-if="errors.file"> @{{ errors.file[0] }}</p>
                            </div>

                            <button class="btn btn-primary" @click.prevent="showModal = false"> Cancel</button>
                            <button type="submit" class="btn btn-primary"> Submit</button>

                        </form>


                        <div v-if="this.deleteUrl">
                            Are you sure want to delete this contact.

                            <div>
                                <button class="btn btn-primary" @click="showModal = false"> Cancel</button>
                                <button class="btn btn-primary" @click.prevent="deleteDocument"> Ok</button>
                            </div>
                        </div>
                    </div>
                </modal>
                <!--POPUP CODE END---->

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

    Vue.component('modal', {
        template: '#modal-template'
    })
    var app=new Vue({
        el:"#documents-grid",
        data:{
            path:'<?php echo asset("/storage") ?>',
            users: {!! $users !!},
            errors:{user:'',type:'',title:'',file:''},
            formData: new FormData(),
            document:{user:'',type:'',title:'',file_path:'',created_name:'',updated_name:''},
            documents:{!! $documents !!},
            saveUrl:'{!! route("admin.documents.store") !!}',
            updateUrl:'',
            deleteUrl:'',
            index:'',
            showModal:false,
            modalTitle:'',
            message:'',
            documentTypes:{!! json_encode($documentTypes) !!}
    },
    methods:{
        showPopUp: function(){
            this.clearProps()
            this.modalTitle="Add Document";
            this.showModal=true;
            this.document={type:'',title:''};
            this.errors={type:'',title:'',file:''};
        },//end of showPopUp

        editDocument: function(url,updturl,index){
            this.clearProps();
            this.modalTitle="Edit Document";
            this.updateUrl=updturl;
            this.index=index;
            if(url!='')
            {

                this.$http.get(url).then((response)=>{
                    //success
                    //for handling any exception thrown by laravel
                    if(response.body.message)
                    {
                        this.message=response.body.message;
                        return true;
                    }
                    //console.log(response.body.document);
                    if(response.body.success==1)
                    {
                        this.document=response.body.document;
                        this.showModal = true;
                        this.deleteUrl = '';
                    }else{
                        console.log("Error",response);
                    }
                    //console.log('success',response);

                },(response)=>{
                    //failed
                    this.errors=response.data;
                    console.log('fail',response);
                });

            }
            //console.log(this.deleteUrl);

        },//end of editDocument

        confirmDelete: function(url,index){
            this.deleteUrl=url;
            this.index=index;
            this.modalTitle="Delete Document";
            this.showModal=true;

        },//end of confirmDelete

        deleteDocument: function(){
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
                    if(response.body.success==1)
                    {
                        this.documents.splice(this.index, 1);
                        this.clearProps()
                    }else{
                        console.log("Error",response);
                    }
                    //console.log('success',response);

                },(response)=>{
                    //failed
                    this.errors=response.data;
                    console.log('fail',response);
                });

            }
            //console.log(this.deleteUrl);
        },//end of deleteDocument

        saveDocument: function(){
            for(var i in this.document){
                this.formData.append(i, this.document[i]);
            }

            var url= this.updateUrl?this.updateUrl:this.saveUrl;

            this.$http.post(url,this.formData).then(function(response){
                console.log('success: ',response);
                //  SUCCESS
                //for handling any exception thrown by laravel
                if(response.body.message)
                {
                    this.message=response.body.message;
                    return true;
                }

                if(response.body.success==1)
                {
                    if(this.document.document_id)
                    {
                        this.documents[this.index] = response.body.document;
                        this.clearProps()
                    }
                    else
                    {
                        this.documents.push(response.body.document);
                        this.clearProps()
                    }
                }
            },function(response){

                //  FAILED
                this.errors=response.data;
                console.log('error: ',response);
            });
        },//end of saveDocument

        onFileChange:function(e) {
            var files = e.target.files || e.dataTransfer.files;
            if (!files.length)
            {
                return false;
            }
            this.formData.append('file', files[0]);
        },// end of on file change method

        clearProps()
        {
            this.showModal = false
            this.updateUrl=''
            this.deleteUrl=''
            this.formData=new FormData()
            this.document={user:'',type:'',title:'',file_path:'',created_name:'',updated_name:''}
            this.errors={type:'',title:'',file:''}
            index:''
            this.modalTitle=''
            this.message=''
        }// end of clearprops
    }//end of methods
    });

</script>
@stop

