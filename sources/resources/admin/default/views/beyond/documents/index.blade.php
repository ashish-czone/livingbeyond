@extends('theme.layouts.default')
@section('content')

<template id="admin-documents-template" xmlns:v-bind="http://www.w3.org/1999/xhtml">
    <div class="row">
                <div class="col-md-12 text-right">
                    <div class="box-header">
                        <button type="button" class="btn btn-primary" style="float: right" @click="showPopUp">Add New</button>
                        @if(Session::has('message'))
                        <p class="alert {{ Session::get('alert-class', 'alert alert-success') }} js-fadeout-message">{{ Session::get('message') }}</p>
                        @endif

                    </div>
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                    <div id="no-more-tables">
                        <table class="col-md-12 no-padding table-responsive table-bordered table-striped table-condensed cf">
                            <thead class="cf">
                            <tr>
                                <th class="numeric">S.No.</th>
                                <th class="numeric">Title</th>
                                <th class="numeric">Type</th>
                                <th class="numeric">Image</th>
                                <th class="numeric">Owner</th>
                                <th class="numeric">Update</th>
                                <th class="numeric">Delete</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr  v-for="(doc,index) in documents">
                                <td data-title="S.No.">@{{ index+1 }}</td>
                                <td data-title="Title">@{{ doc.title }}</td>
                                <td data-title="Type">@{{ doc.type }}</td>
                                <td data-title="Image"><img v-bind:src="path+'/'+doc.file_path" width="50" /></td>
                                <td data-title="Owner">@{{ doc.owner_name }}</td>
                                <td data-title="Update"><a href="#" @click="editDocument(doc.document_id,index)">update</a></td>
                                <td data-title="Delete:"><a href="#" @click="confirmDelete(index)"><i class="fa fa-fw fa-trash-o"></i></a></td>
                            </tr>
                            <tr v-if="documents.length==0"><td colspan="7">Records Not Found</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- /.box-body -->
                <!--POPUP CODE START---->
                <modal v-if="showModal">
                    <h3 slot="header">@{{ modalTitle }}</h3>

                    <div slot="body">
                        <p v-if="message">@{{message}}</p>
                        <form method="POST" enctype="multipart/form-data" @submit.prevent="saveDocument(document.document_id)" v-if="modalTitle!='Delete Document'">
                            <div class="form-group">
                                <label class="control-label" for="document-user">Document User:</label>
                                    <select name="user" v-model="document.user" id="document-user" class="form-control">
                                        <option value="">Select User</option>
                                        <option v-for="user in users" :value="user.id">
                                            @{{ user.name }}
                                        </option>
                                    </select>
                                <p class="errors" v-if="errors.user"> @{{ errors.user[0] }}</p>
                            </div>
                            <div class="form-group">
                                <label for="document">Document Type:</label>
                                    <select name="type" v-model="document.type" class="form-control" id="document">
                                        <option value="">Select Type</option>
                                        <option v-for="(documentType,index) in documentTypes" :value="index">
                                            @{{ documentType }}
                                        </option>
                                    </select>
                                <p class="errors" v-if="errors.type"> @{{ errors.type[0] }}</p>
                            </div>
                            <div class="form-group">
                                <label class="control-label" for="title">Title:</label>
                                    <input type="text" name="title" class="form-control" v-model="document.title" id="title" placeholder="Title:">
                                <p class="errors" v-if="errors.title"> @{{ errors.title[0] }}</p>
                            </div>
                            <div class="form-group" v-if="document.file_path">
                                <label class="control-label" for="file">File:</label>
                                <img v-bind:src="path+'/'+document.file_path" width="50" height="50" class="img-circle"/>
                            </div>
                            <div class="form-group">
                                <label class="control-label">Choose File:</label>
                                <span class="btn btn-default btn-image">
                                    <input type="file" name="file" class="form-control"  @change="onFileChange"  style="display: none;"/>
                                    Browse image
                                    </span>
                                <p class="errors" v-if="errors.file"> @{{ errors.file[0] }}</p>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-12 no-padding">The epilogue:</label>
                                <div class="col-md-12 no-padding">
                                    <label class="radio-inline" for="yes">
                                        <input type="radio" v-model="document.epilogue" value="yes" id="yes">Yes
                                    </label>
                                    <label class="radio-inline" for="no">
                                        <input type="radio" v-model="document.epilogue" value="no" id="no">No
                                    </label>
                                </div>
                            </div>
                            <div class="form-group document">
                                    <button class="btn btn-primary btn-cancle" @click.prevent="showModal = false"> Cancel</button>
                                    <button type="submit" class="btn btn-primary"> Submit</button>
                            </div>
                        </form>


                            <div v-if="modalTitle=='Delete Document'">
                               <p> Are you sure to delete this document.</p>

                                <div class="margin-top">
                                    <button class="btn btn-primary btn-cancle" @click="showModal = false"> Cancel</button>
                                    <button class="btn btn-primary" @click.prevent="deleteDocument"> Ok</button>
                                </div>
                            </div>

                    </div>
                </modal>
                <!--POPUP CODE END---->
        <!-- testing vue -->
        <!-- testing vue -->
    </div>
</template>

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
    <div id="documents-grid" class="box">
        <admindocument path='<?php echo asset("/storage") ?>'
                        :users='<?php echo json_encode($users) ?>'
                       :documents='<?php echo json_encode($documents) ?>'
                       :document-types='<?php echo json_encode($documentTypes) ?>'
                       :image='<?php echo json_encode($mediaTypes) ?>'
                       save-url='<?php echo route("admin.documents.store") ?>'
                       edit-url='<?php echo route("admin.documents.edit", "DOCUMENT") ?>'
                       update-url='<?php echo route("admin.documents.update", "DOCUMENT") ?>'
                       delete-url='<?php echo route("admin.documents.destroy", "DOCUMENT") ?>'
        >

        </admindocument>
    </div>
</section>

@stop

@section('script')
<script>

    /*Vue.component('modal', {
        template: '#modal-template'
    })*/
    new Vue({
        el:"#documents-grid"
    });

</script>
@stop

