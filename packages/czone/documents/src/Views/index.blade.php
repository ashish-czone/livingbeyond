@extends('frontend::layouts.default')
@section('content')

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

    <div id="documents-grid">
        <button type="button" class="btn btn-primary btn-flat" style="float: right" @click="showPopUp()">Add New</button>
        <form method="POST" @submit.prevent="">
        <table class="table table-bordered">
            <thead>
            <tr>
                <th>Select</th>
                <th>Subscription</th>
                <th>Duration Type</th>
                <th>Type</th>
                <th>Price</th>
                <th></th>
            </tr>
            </thead>
            <tbody>

            <tr>

                <td>testing</td>
                <td>testing</td>
                <td>testing</td>
                <td>testing</td>
                <td>testing</td>
                <td>testing</td>

            </tr>
            </tbody>
        </table>
        </form>

        <!--POPUP CODE START---->
        <modal v-if="showModal">
            <h3 slot="header">@{{ modalTitle }}</h3>

            <div slot="body">


                <form method="POST" enctype="multipart/form-data" @submit.prevent="saveDocument">

                    <div class="form-group">
                        <label>Document Type</label>
                        <p class="control has-icon has-icon-right">
                            <select name="type" v-model="document.type">
                                <option value="0">Select Type</option>
                                <option v-for="(docType,index) in docTypes" :value="index">
                                    @{{ docType }}
                                </option>
                            </select>
                        </p>
                        <p class="error">Please select a type.</p>
                    </div>

                    <div class="form-group">
                        <label>Title</label>
                        <p class="control has-icon has-icon-right">
                            <input type="text" name="title" class="form-control" v-model="document.title">
                        </p>

                    </div>

                    <div class="form-group">
                        <label>Choose</label>
                        <p class="control has-icon has-icon-right">
                            <input type="file" name="doc" class="form-control"  @change="onFileChange" />
                        </p>

                    </div>

                    <button class="btn btn-primary" @click.prevent="showModal = false"> Cancel</button>
                    <button type="submit" class="btn btn-primary"> Submit</button>

                </form>


                <div v-if="this.deleteUrl">
                    Are you sure want to delete this contact.

                    <div>
                        <button class="btn btn-primary" @click="showModal = false"> Cancel</button>
                        <button class="btn btn-primary" @click.prevent=""> Ok</button>
                    </div>
                </div>
            </div>
        </modal>
        <!--POPUP CODE END---->
    </div>

@stop

@section('script')

    <script>
        Vue.component('modal', {
            template: '#modal-template'
        })
            new Vue({
                el:"#documents-grid",
                data:{
                    formData: new FormData(),
                    document:{type:'',title:'',doc:''},
                    saveUrl:'{!! $saveUrl !!}',
                    showModal:false,
                    modalTitle:'',
                    docTypes:{!! $doc_types or '' !!}
                },
                methods:{
                    showPopUp: function(){
                        this.modalTitle="Add Document";
                        this.showModal=true;
                        document={type:'',title:'',doc:''}
                    },//end of showPopUp
                    saveDocument: function(){
                        for(var i in this.document){
                            this.formData.append(i, this.document[i]);
                            console.log(i);
                        }
                        console.log(this.formData);
                        return 0;
                        this.$http.post(this.saveUrl,this.formData).then(function(response){
                            console.log('success: ',response);
                        },function(response){
                            console.log('error: ',response);
                        });
                    },//end of saveDocument
                    onFileChange(e) {
                        console.log(e);
                        var files = e.target.files || e.dataTransfer.files;
                        if (!files.length)
                            return;
                        this.formData.append('doc', files[0]);
                    },
                }
            });

    </script>

@stop