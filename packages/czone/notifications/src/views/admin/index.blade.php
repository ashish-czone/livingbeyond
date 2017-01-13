@extends('admin::layouts.default')
@section('content')

        <!-- template for the modal component -->
<script type="text/x-template" id="modal-template">
    <transition name="modal">
        <div class="modal-mask">
            <div class="modal-wrapper">
                <div class="modal-container">

                    <div class="modal-header">
                        <slot name="header">
                            Edit Template
                        </slot>
                    </div>

                    <div class="modal-body">
                        <slot name="body">
                            default body
                        </slot>
                    </div>

                    {{--<div class="modal-footer">
                        <slot name="footer">
                            default footer
                            <button class="modal-default-button" @click="">
                            OK
                            </button>
                        </slot>
                    </div>--}}
                </div>
            </div>
        </div>
    </transition>
</script>

        <!-- Content Header (Page header) -->
<section class="content-header">
    <h1>
        Manage Templates
    </h1>
</section>

<!-- Main content -->
<section class="content">

    <div class="row">
        <div class="col-xs-12">

            <!-- /.box -->

            <div class="box" id="templates-grid">

                <div class="box-header">
                    <!--  <h3 class="box-title">Tickets</h3>-->
                    @if(Session::has('message'))
                        <p class="alert {{ Session::get('alert-class', 'alert alert-success') }} js-fadeout-message">{{ Session::get('message') }}</p>
                    @endif
                </div>
                <textarea
                        class="form-control"
                        id="editor"
                        rows="10"
                        placeholder="Content"
                        v-tinymce-editor="">
                                </textarea>
                <!-- /.box-header -->
                <div class="box-body">
                    <table id="ticketList" class="table table-bordered table-striped">
                        <thead>
                        <tr>
                            <th>Name</th>
                            <th>Channel</th>
                            <th>Subject</th>
                            <th>Update</th>

                        </tr>
                        </thead>
                        <tbody>


                        <tr v-for="(template, index) in templates">
                            <td>@{{template.name}}</td>
                            <td>@{{template.channel}}</td>
                            <td>@{{template.subject}}</td>
                            <td>

                                <a href="#" @click.prevent="editTemplate(template.edit_url, template.save_url)">Update</a>
                            </td>
                        </tr>

                    </table>
                </div>
                <!-- /.box-body -->

                <modal v-if="showModal" @close="showModal = false">
                <div slot="body">
                    <form method="POST" @submit.prevent="updateTemplate">

                        <div class="form-group">
                            <label>Event : @{{ template.name }}</label>
                        </div>

                        <div class="form-group">
                            <label>Channel : @{{ template.channel }}</label>
                        </div>

                        <div class="form-group">
                            <label>Subject</label>
                            <p class="control has-icon has-icon-right">
                                <input type="text" name="subject" class="form-control" v-model="template.subject" value="">
                            </p>
                        </div>

                        <div class="form-group">
                            <label>Body</label>
                            <p class="control has-icon has-icon-right">

                            </p>
                        </div>



                        <button class="btn btn-primary" @click.prevent="showModal = false"> Cancel</button>
                        <button type="submit" class="btn btn-primary"> Submit</button>
                    </form>
                </div>
                </modal>

            </div>
            <!-- /.box -->
        </div>
        <!-- /.col -->
    </div>
</section>

@stop

@section('script')
    <script>

        // tinymce directive
        Vue.directive('tinymce-editor',{
            twoWay: true,
            bind: function() {
                var self = this;
                tinymce.init({
                    selector: '#editor',
                    setup: function(editor) {

                        // init tinymce
                        editor.on('init', function() {
                            tinymce.get('editor').setContent(self.value);
                        });

                        // when typing keyup event
                        editor.on('keyup', function() {

                            // get new value
                            var new_value = tinymce.get('editor').getContent(self.value);

                            // set model value
                            self.set(new_value)
                        });
                    }
                });
            },
            update: function(newVal, oldVal) {
                // set val and trigger event
                $(this.el).val(newVal).trigger('keyup');
            }

        })

        Vue.component('modal', {
            template: '#modal-template'
        })

        new Vue({
            el: '#templates-grid',
            data: {
                templates: {!! $templates !!},
                errors: [],
                showModal: false,
                saveUrl: '',
                index: '',
                template: {}
            },
            methods: {
                updateTemplate: function () {

                    this.$http.post(this.deleteUrl, {}).then(function (response) {
                        if(response.body.success){
                            this.tickets.splice(this.index, 1);
                        }else{
                            this.$set(this, 'errors', response.body.message);
                        }
                        this.showModal = false;

                    }, (response) => {
                        // error callback
                        this.$set(this, 'errors', response.data);
                    });
                },

                editTemplate: function(edit_url, save_url){

                    this.$http.get(edit_url).then((response) => {
                        if(response.body.success){
                            this.showModal = true;
                            this.saveUrl = save_url;
                            this.template = response.body.template;
                        }else{
                            this.$set(this, 'errors', response.body.message);
                        }


                    }, (response) => {
                        // error callback
                        this.$set(this, 'errors', response.data);
                    });
                }
            }
        })
    </script>
@stop