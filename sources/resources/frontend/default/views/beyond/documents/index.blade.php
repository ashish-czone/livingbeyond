@extends('theme.layouts.inner_layout')
@section('content')

    <script type="text/x-template" id="modal-template">
        <transition name="modal">
            <div class="modal-mask">
                <div class="modal-wrapper">
                    <div class="modal-container">
                        <button type="button " class="close" aria-label="Close">
                            <span>&times;</span>
                        </button>
                        <div class="modal-header">
                            <section class="form-heading">
                            <slot name="header">

                            </slot>
                            </section>
                        </div>

                        <div class="modal-body">
                            <slot name="body">

                            </slot>
                        </div>

                    </div>
                </div>
            </div>
        </transition>
    </script>
        <section id="login">
            <div class="container">
                <div class="row" id="documents-grid">

                    <?php
                    //-- including common side menu
                    echo view('core/users.side_menu');
                    //--
                    ?>

                    <div class="col-md-9">
                        <section class="form-heading">
                            <h4 class="text-center">Dox-e</h4>
                        </section>
                        <section class="form-heading-dox">
                            <div class="col-md-2 pull-right margin-top">
                                <div class="form-group">
                                    <button type="button" class="btn btn-default"  @click="showPopUp()">Add New</button>
                                </div>
                            </div>
                        </section>

                            <table class="table table-bordered table-responsive">
                                <thead>
                                <tr class="active">
                                    <th>S.No</th>
                                    <th>Type</th>
                                    <th>Title</th>
                                    <th>Image</th>
                                    <th>Actions</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr  v-for="(doc,index) in documents">
                                    <td class="vert-align">@{{ index+1 }}</td>
                                    <td class="vert-align">@{{ documentTypes[doc.type] }}</td>
                                    <td class="vert-align">@{{ doc.title }}</td>
                                    <td class="vert-align">

                                        <div v-if="image.indexOf(doc.meta_data.extension)!=-1">
                                            <img v-bind:src="path+'/'+doc.file_path" width="70" height="70" />
                                        </div>
                                        <div v-else>
                                            @{{ doc.meta_data.extension }}
                                        </div>
                                    </td>
                                    <td class="vert-align"><a href="#" @click="editDocument(doc.document_id,index)">update</a>
                                        <a title="share" @click="showShare(doc.document_id)" href="#"><i class="fa fa-share-alt" aria-hidden="true"></i></a>
                                        <a title="delete" href="#" @click="confirmDelete(index)"><i class="fa fa-fw fa-trash-o"></i></a>

                                    </td>
                                </tr>
                                <tr v-if="documents.length==0"><td colspan="6">Records Not Found</td></tr>
                                </tbody>
                            </table>
                    </div>

                    <!--POPUP CODE START---->
                    <div class="col-md-9">

                        <modal v-if="showModal">
                            <h4 slot="header" class="text-center">@{{modalTitle}}</h4>

                            <div slot="body">
                                <p v-if="message" class="text-center">Message</p>
                                <form method="POST" @submit.prevent="saveDocument(document.document_id)" v-if="modalTitle=='Add Document' || modalTitle == 'Edit Document'" class="form-horizontal">

                                    <div class="form-group">
                                        <label class="control-label col-md-4" for="documenttype">Document Type:</label>
                                        <div class=" col-md-8">
                                            <select name="type" v-model="document.type" class="form-control" id="documenttype">
                                                <option value="">Select Type</option>
                                                <option v-for="(documentType,index) in documentTypes" :value="index" >
                                                    @{{documentType}}
                                                </option>
                                            </select>
                                            <p class="errors" v-if="errors.type" class="text-center"> @{{ errors.type[0] }}</p>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="control-label col-md-4" for="title">Title:</label>
                                        <div class="col-md-8">
                                            <input type="text" name="title" class="form-control" v-model="document.title" placeholder="Name:" id="title">
                                            <p class="errors" v-if="errors.title"> @{{ errors.title[0] }}</p>
                                        </div>

                                    </div>

                                    <div class="form-group" v-if="document.file_path">
                                        <label class="control-label col-md-4" for="file">File:000</label>
                                        <div class="col-md-8">
                                            <img v-bind:src="path+'/'+document.file_path" width="100" class="img-bordered" id="file"/>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="control-label col-md-4" for="choosefile">Add File:</label>
                                        <div class="col-md-3">
                                            <label class="input-group-btn">
                                                <span class="btn btn-default btn-image">
                                                    <input type="file" id="choosefile" name="file" @change="onFileChange" style="display: none;" multiple/>Browse File
                                                    </span>
                                            </label>
                                            <p class="errors" v-if="errors.file"> @{{ errors.file[0] }}</p>
                                        </div>

                                    </div>

                                    <div class="form-group">
                                        <label class="control-label col-md-4">Add to 'The Epilogue':</label>
                                        <div class="col-md-8">
                                            <label class="radio-inline" for="yes">
                                                <input type="radio" v-model="document.epilouge" value="yes" id="yes">Yes</label>
                                            <label class="radio-inline" for="no">
                                                <input type="radio" v-model="document.epilouge" value="no" id="no">No
                                            </label>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <div class="col-md-offset-4 col-md-8">
                                            <button type="submit" class="btn btn-default"> Submit</button>
                                            <button class="btn btn-default cancle-button" @click.prevent="showModal = false"> Cancel</button>
                                        </div>
                                    </div>
                                </form>

                                <div class="col-md-12">

                                    <div v-if="modalTitle=='Delete Document'" class="form-group">
                                        <label class="control-label col-md-12 text-center"> Are you sure want to delete this document.
                                        </label>
                                        <div class="col-md-12 text-center margin-top">
                                            <button class="btn btn-default" @click.prevent="deleteDocument"> Ok</button>
                                            <button class="btn btn-default cancle-button" @click="showModal = false"> Cancel</button>
                                        </div>

                                    </div>
                                </div>

                                <div v-if="modalTitle=='Share Document'"  class="row">
                                    <div class="form-group">
                                        <label class="col-md-4 control-label">Email: </label>
                                        <div class="col-md-8">
                                            <input v-model="share.email" class="form-group" placeholder="email" type="text">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-md-4 control-label">Watermark: </label>
                                        <div class="col-md-8">
                                            <input v-model="share.watermark" class="form-group" type="text" placeholder="Enter watermark">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-md-4 control-label">Doc</label>
                                        <div class="col-md-8">
                                            <img v-bind:src="path+'/'+document.file_path" width="250" class="img-bordered"/>
                                            <input type="hidden" v-model="share.media_id" v-bind:value="document.media_id">
                                        </div>
                                    </div>

                                    <div class="col-md-12 text-center margin-top">
                                        <button class="btn btn-default" @click.prevent="shareIt"> Ok</button>
                                        <button class="btn btn-default cancle-button" @click="showModal = false"> Cancel</button>
                                    </div>

                                </div>

                            </div>
                        </modal>
                    </div>
                    <!--POPUP CODE END---->
                </div>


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
                    errors:{type:'',title:'',file:''},
                    formData: new FormData(),
                    document:{epilouge: 'yes', type: '', title: '', file_path: ''},
                    documents:{!! json_encode($documents) !!},
                    saveUrl:'{!! route("documents.store") !!}',
                    updateUrl:'{!! route("documents.update", "DOCUMENT") !!}',
                    deleteUrl:'{!! route("documents.delete", "DOCUMENT") !!}',
                    editUrl: '{!! route("documents.edit", "DOCUMENT") !!}',
                    index:'',
                    showModal:false,
                    modalTitle:'',
                    message:'',
                    documentTypes:{!! json_encode($documentTypes) !!},
                    image: {!! json_encode($mediaTypes) !!},
                    share:{}
                },
                methods:{

                    shareIt: function(){

                    },

                    showShare: function(id){
                        var url = this.routeUrl(this.editUrl, {DOCUMENT: id});
                        if(url!='')
                        {

                            this.$http.get(url).then((response)=>{
                                //success
                                //for handling any exception thrown by laravel
                                if(response.body.message)
                            {
                                this.message=response.body.message;
                            }
                            //console.log(response.body.document);
                            if(response.body.success==1)
                            {
                                this.document=response.body.document;
                                this.modalTitle = 'Share Document',
                                this.showModal = true;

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

                        this.errors = {};
                    },
                    showPopUp: function(){
                        this.clearProps()
                        this.modalTitle="Add Document";
                        this.showModal=true;
                        this.document={epilouge: 'yes', type: '', title: '', file_path: ''};
                        this.errors={type:'',title:'',file:''};
                    },//end of showPopUp

                    editDocument: function(id, index){
                        this.clearProps();
                        this.modalTitle="Edit Document";
                        var url = this.routeUrl(this.editUrl, {DOCUMENT: id});
                        console.log(url);
                        this.index = index;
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

                    confirmDelete: function(index){
                        this.index=index;
                        this.modalTitle="Delete Document";
                        this.showModal=true;


                    },//end of confirmDelete

                    deleteDocument: function(){
                        var id= this.documents[this.index].document_id;
                        var url = this.routeUrl(this.deleteUrl, {DOCUMENT: id});
                        console.log(url);

                            this.$http.post(url).then((response)=>{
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


                        //console.log(this.deleteUrl);
                    },//end of deleteDocument

                    saveDocument: function(id){
                        for(var i in this.document){
                            if(i!='file_path')
                            this.formData.append(i, this.document[i]);
                        }

                        if(id){
                            var url = this.routeUrl(this.updateUrl, {DOCUMENT: id});
                        }else{
                            var url = this.saveUrl;
                        }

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

                    clearProps: function()
                                        {
                                            this.showModal = false

                                            this.formData=new FormData()
                                            this.document={epilouge: 'yes', type: '', title: '', file_path: ''}
                                            this.errors={type:'',title:'',file:''}
                                            index:''
                                            this.modalTitle=''
                                            this.message=''
                                        }// end of clearprops
                }//end of methods
            });

        //# sourceURL=document.blade.php.js
    </script>

@stop