@extends('theme.layouts.inner_layout')
@section('content')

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
                            Are you sure to delete this document.
                        </slot>
                    </div>

                </div>
            </div>
        </div>
    </transition>
</script>

<section id="login">
    <div class="container">
        <div class="row" id="user-details-grid">
            <?php
            //-- including common side menu
            echo view('core.users.side_menu');
            //--
            ?>

            <div class="col-md-9" id="b_section">
                <div class="col-md-12"> <h3 class="heading">Consultants</h3></div>

                <table class="table table-bordered table-responsive">
                    <thead>
                    <tr class="active">
                        <th>Sno</th>
                        <th>Service Provider</th>
                        <th>Name</th>
                        <th>Mobile</th>
                        <th>Update</th>
                        <th>Delete</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr v-for="(account, index) in bSections">
                        <td>@{{ index+1 }}</td>
                        <td>@{{ account.service_provider }}</td>
                        <td>@{{ account.name }}</td>
                        <td>@{{ account.mobile }}</td>
                        <td><a @click="editConsultant(account.consultant_id, index)">update</a></td>
                        <td><a @click="confirmDelete(index)">delete</a></td>
                    </tr>
                    <tr v-if="!bSections.length">
                        <td colspan="6">
                            Records not found
                        </td>
                    </tr>
                    </tbody>
                </table>
                <div class="col-md-2 nopadding">
                    <div class="form-group">
                        <button type="button" @click="showPopUp" class="btn btn-default btn-block">Add New</button>
                    </div>
                </div>
                <!--POPUP CODE START---->

                <modal v-if="showModal">
                    <h3 slot="header" class="text-center">@{{modalTitle}}</h3>

                    <div slot="body">
                        <p v-if="message" class="text-center">Message</p>

                        <form method="POST" class="form-horizontal" @submit.prevent="saveBSection(obj.consultant_id)" v-if="modalTitle!='Delete Consultant'">
                            <table border="1" class="table table-bordered table-responsive">
                                <tbody>
                                <tr>
                                    <td>
                                        <div class="text-center"><h4 class=" text-center form-heading-top">Details</h4></div>
                                        <div v-if="errors">
                                            <div v-for="(error,index) in errors">
                                                <p v-if="error"> @{{ error[0] }}</p>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="form-group margin-top">
                                            <label class="control-label col-md-3">Service Provider Type:</label>
                                            <div class="col-md-9">
                                                <select class="form-control" v-model="obj.service_provider">
                                                    <option value="">Select Service Provider Type</option>
                                                    <option value="consultant">Consultants</option>
                                                    <option value="professional">Professionals</option>
                                                    <option value="advisor">Advisors</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="control-label col-md-3">Name:</label>
                                            <div class="col-md-9">
                                                <input type="text" v-model="obj.name" name="Name" placeholder="Name:" class="form-control">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="control-label col-md-3">Designation:</label>
                                            <div class="col-md-9">
                                                <input type="text" v-model="obj.designation" name="Designation" placeholder="Designation:" class="form-control">
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label class="control-label col-md-3">Regulatory Membership No/Code:</label>
                                            <div class="col-md-9">
                                                <input type="text" v-model="obj.regulatory_membership_number" name="Regulatory Membership No/Code" placeholder="Regulatory Membership No/Code:" class="form-control">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="control-label col-md-3">Firm/Organisation Name:</label>
                                            <div class="col-md-9">
                                                <input type="text" v-model="obj.organisation_name" name="Firm/Organisation Name" placeholder="Firm/Organisation Name:" class="form-control">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="control-label col-md-3">Office Address:</label>
                                            <div class="col-md-9">
                                                <input type="text" v-model="obj.office_address" name="Office Address" placeholder="Office Address:" class="form-control">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="control-label col-md-3">Mobile Phone No:</label>
                                            <div class="col-md-9">
                                                <input type="text" v-model="obj.mobile" name="Mobile Phone No" placeholder="Mobile Phone No:" class="form-control">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="control-label col-md-3">Fixed Landline No:</label>
                                            <div class="col-md-9">
                                                <input type="text" v-model="obj.landline" name="Fixed Landline No" placeholder="Fixed Landline No:" class="form-control">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="control-label col-md-3">Official Mail ID:</label>
                                            <div class="col-md-9">
                                                <input type="text" v-model="obj.office_email" name="Official Mail ID" placeholder="Official Mail ID:" class="form-control">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="control-label col-md-3">Personal Mail ID:</label>
                                            <div class="col-md-9">
                                                <input type="text" v-model="obj.personal_email" name="Personal Mail ID" placeholder="Personal Mail ID:" class="form-control">
                                            </div>
                                        </div>
                                    </td>
                                <tr>
                                    <td>

                                        <div class=" col-md-offset-3 col-md-3">
                                            <div class="form-group margin-top">
                                                <button type="submit" class="btn btn-default btn-block js-submit">Submit</button>
                                                <button type="button" class="btn btn-default" @click="showModal = false"> Cancel</button>
                                            </div>
                                        </div>
                                    </td></tr>
                                </tbody>
                            </table>

                        </form>

                        <div class="btn-group">
                            <div v-if="modalTitle=='Delete Consultant'">
                                <label class="control-label"> Are you sure want to delete this consultant.
                                </label>

                                <button class="btn btn-default" @click.prevent="deleteConsultant"> Ok</button>
                                <button class="btn btn-default" @click="showModal = false"> Cancel</button>


                            </div>
                        </div>
                    </div>
                </modal>

                <!--POPUP CODE END---->
            </div>


            </div>

        </div>
    </div>
</section>

@stop
@section('script')

<script>

    Vue.component('modal', {
        template: '#modal-template'
    })

 var app = new Vue({
     el: "#b_section",
     data: {
            bSections: {!! $bSection !!},
            obj: {},
            saveUrl: '{!! route("consultant.save") !!}',
            editUrl: '{!! route("consultant.edit", "CONSULTANT") !!}',
            deleteUrl: '{!! route("consultant.delete", "CONSULTANT") !!}',
            updateUrl: '{!! route("consultant.update", "CONSULTANT") !!}',
            showModal: false,
            errors: {},
            modalTitle: '',
            index: ''

     },

     methods: {
         showPopUp: function(){
                    this.modalTitle = 'Add Consultant';
                    this.showModal = true;
                    this.errors = {};
                    this.obj = {};
                    this.index = '';

         },

         saveBSection: function(id){
                     this.errors = {};
                     if(id){
                         var url = this.routeUrl(this.updateUrl, {CONSULTANT: id});
                     }else{
                         var url = this.saveUrl;
                     }
                     this.$http.post(url, this.obj).then(function(response){
                         //SUCCESS
                         if(id)
                         {
                             this.bSections[this.index] = response.body.success ? response.body.data : this.bSections[this.index];
                             this.index = '';
                             this.showModal = false;
                         }
                         else {

                             response.body.success ? this.bSections.push(response.body.data) : '';
                             this.showModal = false;
                         }
                         console.log('success: ', response);
                        }, function(response){
                         //FAILED
                         console.log('failed: ', response);
                         this.errors = response.body;
                     });
         },

         editConsultant: function(id, index){
             var url = this.routeUrl(this.editUrl, {CONSULTANT: id});
             this.index = index;
             this.$http.get(url).then(function(response){
                 //success
                 console.log('success: ', response);
                 if(response.body.success==1)
                 {
                     this.obj = response.body.data;
                     this.modalTitle = 'Edit Consultant';
                     this.showModal = true;
                 }
             },function(response){
                 //fail
                 this.errors = response.body;
                 console.log('failed: ', response);
             });
         },

         deleteConsultant: function(){
             var id= this.bSections[this.index].b_section_id;
             var url = this.routeUrl(this.deleteUrl, {CONSULTANT: id});
             this.$http.post(url).then(function(response){
                 console.log('success: ', response);
                 if(response.body.success==1)
                 {
                     this.bSections.splice(this.index, 1);
                     this.index = '';
                     this.showModal = false;
                 }

             },function(response){
                 console.log('failed: ', response);
             });
         },

         confirmDelete: function(index){
             this.index = index;
             this.modalTitle = "Delete Consultant";
             this.showModal = true;

         },//end of confirmDelete
     }
 });
    //# sourceURL=b_section.js
</script>

@stop
<!-----DOCUMENT END------>


