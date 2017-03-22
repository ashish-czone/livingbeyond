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
<template id="documents-template">
    <div class="row" id="documents-grid"
         data-path="<?php echo asset("/storage") ?>"
         data-save-url="<?php echo route("documents.store"); ?>"
         data-update-url="<?php echo  route("documents.update", "DOCUMENT"); ?>"
         data-delete-url="<?php echo route("documents.delete", "DOCUMENT") ; ?>"
         data-edit-url="<?php echo route("documents.edit", "DOCUMENT"); ?>"
         data-documents='<?php echo json_encode($documents) ; ?>'
         data-document-types='<?php echo json_encode($documentTypes); ?>'
         data-media-types='<?php echo json_encode($mediaTypes); ?>'
        >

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
</template>
        <section id="login">
            <div class="container" id="document-grid1">

                <documents path="<?php echo asset("/storage") ?>"
                           save-url="{!! route("documents.store") !!}"
                            update-url="{!! route("documents.update", "DOCUMENT") !!}"
                            delete-url="{!! route("documents.delete", "DOCUMENT") !!}"
                            edit-url="{!! route("documents.edit", "DOCUMENT") !!}'"
                            :document-types='<?php echo json_encode($documentTypes) ?>'
                            :image='<?php echo json_encode($mediaTypes) ?>'
                            :documents='<?php echo json_encode($documents) ?>'
                    ></documents>

            </div>

        </section>

<?php
/*
  :saveUrl="{!! route("documents.store") !!}"
                    :updateUrl="{!! route("documents.update", "DOCUMENT") !!}"
                    :deleteUrl="{!! route("documents.delete", "DOCUMENT") !!}"
                    :editUrl="{!! route("documents.edit", "DOCUMENT") !!}'"
  :documentTypes='<?php echo json_encode($documentTypes) ?>'
                    :image='<?php echo json_encode($mediaTypes) ?>'
                    :documents='<?php echo json_encode($documents) ?>'
 */

?>
@stop
@section('script')
<script>
    // create a root instance
    new Vue({
        el: '#document-grid1'
    })
</script>
@endsection