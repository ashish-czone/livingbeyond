@extends('theme.layouts.inner_layout')
@section('content')

    <script type="text/x-template" id="modal-template">
        <transition name="modal">
            <div>
                <div class="modal-bg"></div>
            <div class="modal-mask">
                <div class="modal-wrapper">
                    <div class="modal-container">
                        <button type="button " class="close" aria-label="Close" v-on:click="closePopUp">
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
                </div>
        </transition>
    </script>
<template id="documents-template">

    <div class="row">
        <!--POPUP CODE START---->
        <modal v-if="showModal" v-on:closepopup="showModal=false">
            <h4 slot="header" class="text-center">@{{modalTitle}}</h4>

            <div slot="body">
                <validation-errors :messages="validationErrors"></validation-errors>
                <form method="POST" @submit.prevent="saveDocument(document.document_id)" v-if="modalTitle=='Add Document' || modalTitle == 'Edit Document'" class="form-horizontal">

                    <div class="form-group" v-if="!investmentsDocType[document.type]">
                        <label class="control-label col-md-4" for="documenttype">Document Type</label>
                        <div class="col-md-8">
                            <select name="type" @change="checkType" v-model="document.type" class="form-control" id="documenttype">
                                <option value="">Select Type</option>
                                <option v-for="(documentType,index) in documentTypes" :value="index" >
                                    @{{documentType}}
                                </option>
                            </select>

                        </div>
                        <div class="col-md-8">
                            @{{ investmentsDocType[document.type] }}
                        </div>
                    </div>

                    <div class="form-group" v-if="document.type!=theEpilogueLetter">
                        <label class="control-label col-md-4" for="title">Title</label>
                        <div class="col-md-8">
                            <input type="text" name="title" class="form-control" v-model="document.title" placeholder="Name:" id="title">

                        </div>

                    </div>

                    <div class="form-group" v-if="document.file_path">
                        <label class="control-label col-md-4" for="file">File</label>
                        <div class="col-md-8">
                            <div v-if="image.indexOf(document.meta_data.extension)!=-1">
                                <img v-bind:src="path+'/'+documents[index].thumbnails.SMALL_IMAGE" width="50" height="50"  class="img-bordered"/>
                            </div>
                            <div v-else>
                                <img v-bind:src="path+'/uploads/pdf_default.png'" width="50" height="50"  class="img-bordered"/>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-md-4" for="choosefile">Add File</label>
                        <div class="col-md-8">
                            <input @change="onFileChange" type="file" class="file">
                            <div class="input-group">
                                <span class="input-group-btn">
                                    <button class="browse btn btn-default btn-image" type="button"> Browse
                                    </button>
                                </span>
                                <input type="text" class="form-control form-image choose" placeholder="No File Chosen" @change="onFileChange" disabled>
                            </div>
                            <div v-if="previewImage" class="col-xs-12 col-sm-12 col-md-12 nopadding img-top">
                                <img width="85" v-bind:src="previewImage" class="img-thumbnail">
                                <button type="button" @click="removeImage">x</button>
                            </div>
                        </div>

                    </div>

                    <div class="form-group" v-if="(document.type!=theEpilogueLetter && documentTypes.hasOwnProperty(document.type)) || document.type==''">
                        <label class="control-label col-md-4">Add to 'The Epilogue'</label>
                        <div class="col-md-8">
                            <label class="radio-inline" for="yes">
                                <input type="radio" v-model="document.epilogue" value="yes" id="yes">Yes</label>
                            <label class="radio-inline" for="no">
                                <input type="radio" v-model="document.epilogue" value="no" id="no">No
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="col-md-offset-4 col-md-8">
                            <button type="submit" class="btn btn-default"> Submit</button>
                            <button class="btn btn-default cancle-button" @click.prevent="showModal = false"> Cancel</button>
                        </div>
                    </div>
                    <!--<pulse-loader :loading="true"></pulse-loader>-->
                </form>

                <div class="col-md-12">

                    <div v-if="modalTitle=='Delete Document'" class="form-group">
                        <label class="control-label col-md-12 text-center"> Are you sure want to delete this document.
                        </label>
                        <div class="col-md-12 text-center margin-top">
                            <button class="btn btn-default" @click.prevent="deleteDocument"> Ok</button>
                            <button class="btn btn-default cancle-button" @click.prevent="showModal = false"> Cancel</button>
                        </div>

                    </div>
                </div>

                <div v-if="modalTitle=='Share Document' && document"  class="form-horizontal document-e">
                    <form id="shareForm" @submit.prevent="download" method="post" :action="document_download_url">
                        <input type="hidden" name="document_id" v-model="document.document_id">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="col-md-4 control-label">Email: </label>
                                    <div class="col-md-8">
                                        <input name="email" v-model="share.email" class="form-control" placeholder="Email:" type="text">

                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-4 ">Watermark: </label>
                                    <div class="col-md-8">
                                        <input name="watermark" v-model="share.watermark" class="form-control" type="text" placeholder="Enter watermark">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="col-md-4 control-label">Doc</label>
                                    <div class="col-md-8">
                                        <a target="_blank" v-bind:href="path+'/'+document.file_path" title="click to preview">
                                            <div v-if="image.indexOf(document.meta_data.extension)!=-1">
                                                <img v-bind:src="path+'/'+getSrc(document)" width="50" height="50"  class="img-bordered"/>

                                            </div>
                                            <div v-else>
                                                <img v-bind:src="path+'/uploads/pdf_default.png'" width="50" height="50"  class="img-bordered"/>
                                            </div>
                                            <div>@{{ document.title }}</div>
                                        </a>
                                    </div>
                                </div>

                                <div class="col-md-offset-4 col-md-8 margin-top">
                                    <button type="submit" id="onlyfordownload" class="btn btn-default">Download</button>
                                    <button class="btn btn-default" @click.prevent="mailIt">Mail</button>
                                    <button class="btn btn-default cancle-button" @click.prevent="showModal = false">Cancel</button>
                                </div>

                            </div>
                        </div>
                    </form>

                </div>

            </div>
        </modal>
        <!--POPUP CODE END---->
        <?php
        //-- including common side menu
        echo view('core/users.side_menu');
        //--
        ?>

        <div class="col-md-9">
            <div class="holding-account">
                <div class="col-md-10">
                    <h4 class="text-center">Dox-e</h4>
                </div>
                <div class=" col-md-2 text-center">
                    <button type="button" class="btn btn-default"  @click="showPopUp()">Add New</button>
                </div>


            </div>

            <table class="table table-bordered table-responsive document">
                <thead>
                <tr class="active">
                    <th>S. No.</th>
                    <th>Type</th>
                    <th>Title</th>
                    <th>Image</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                <tr  v-for="(doc,index) in documents">
                    <td data-title="S. No." class="vert-align">@{{ laravelData.from+index }}</td>
                    <td data-title="Type" class="vert-align">@{{ documentTypes[doc.type]?documentTypes[doc.type]:investmentsDocType[doc.type] }}</td>
                    <td data-title="Title" class="vert-align">@{{ doc.title }}</td>
                    <td data-title="Image" class="vert-align">
                        <a target="_blank" v-bind:href="path+'/'+doc.file_path">
                        <div v-if="image.indexOf(doc.meta_data.extension)!=-1">
                            <img v-bind:src="path+'/'+getSrc(doc)" width="50" height="50"  class="img-bordered"/>
                        </div>
                        <div v-else>
                            <img v-bind:src="path+'/uploads/pdf_default.png'" width="50" height="50"  class="img-bordered"/>
                        </div>
                            </a>
                    </td>
                    <td data-title="Actions" class="vert-align">
                        <a title="update" href="#" @click="editDocument(doc.document_id,index)" class="update">
                            <i class="fa fa-pencil-square-o" aria-hidden="true"></i>
                        </a>
                        <a title="share" @click="showShare(index)" href="#" class="share">
                            <i class="fa fa-share-alt" aria-hidden="true"></i>
                        </a>
                        <a title="delete" href="#" @click="confirmDelete(index)" class="delete">
                            <i class="fa fa-fw fa-trash-o"></i>
                        </a>

                    </td>
                </tr>
                <tr v-if="documents.length==0"><td colspan="5">Records Not Found</td></tr>
                </tbody>
            </table>
            <pagination :data="laravelData" v-on:pagination-change-page="getResults"></pagination>
        </div>
    </div>
</template>
        <section id="login">
            <div class="container" id="document-grid1">

                <documents path="<?php echo asset("/storage") ?>"
                           save-url="{!! route('documents.store') !!}"
                            share-url= "<?php echo route('documents.share', 'DOCUMENT') ?>"
                            download-url= "<?php echo route('documents.download', 'DOCUMENT') ?>"
                            update-url="{!! route('documents.update', 'DOCUMENT') !!}"
                            delete-url="{!! route('documents.delete', 'DOCUMENT') !!}"
                            edit-url="{!! route('documents.edit', 'DOCUMENT') !!}"
                            fetch-url="{!! route('documents.fetch') !!}"
                            :document-types='<?php echo json_encode($documentTypes) ?>'
                            :image='<?php echo json_encode($mediaTypes) ?>'
                           :investments-doc-type='<?php echo json_encode($investmentsDocType) ?>'
                           the-epilogue-letter="<?php echo \Beyond\Documents\Services\DocumentService::TYPE_THE_EPILOGUE_LETTER ?>"
                    ></documents>

            </div>

        </section>
<iframe id="my_iframe" style="display:none;"></iframe>
@stop
@section('script')
<script>

    // create a root instance
    new Vue({
        el: '#document-grid1'
    })
</script>

@endsection