@extends('theme.layouts.default')
@section('content')

<template id="admin-documents-template">
    <div class="row">
        <div class="col-xs-12" >

            <!-- /.box -->

            <div class="box">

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
                            <td><a href="#" @click="editDocument(doc.document_id,index)">update</a></td>
                            <td><a href="#" @click="confirmDelete(index)"><i class="fa fa-fw fa-trash-o"></i></a></td>
                        </tr>
                        <tr v-if="documents.length==0"><td colspan="7">Records Not Found</td></tr>
                        </tbody>
                    </table>
                </div>
                <!-- /.box-body -->

                <!--POPUP CODE START---->
                <modal v-if="showModal">
                    <h3 slot="header">@{{ modalTitle }}</h3>

                    <div slot="body">
                        <p v-if="message">@{{message}}</p>
                        <form method="POST" enctype="multipart/form-data" @submit.prevent="saveDocument(document.document_id)" v-if="modalTitle!='Delete Document'">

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

                            <div class="form-group">
                                <label class="control-label col-md-4">The epilogue</label>
                                <div class="col-md-8">
                                    <input type="radio" v-model="document.epilogue" value="yes">Yes
                                    <input type="radio" v-model="document.epilogue" value="no">No
                                </div>
                            </div>

                            <button class="btn btn-primary" @click.prevent="showModal = false"> Cancel</button>
                            <button type="submit" class="btn btn-primary"> Submit</button>

                        </form>


                        <div v-if="modalTitle=='Delete Document'">
                            Are you sure to delete this document.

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
    <div id="documents-grid">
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

