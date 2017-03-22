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
        <div class="row" id="user-details-grid">
            <?php
            //-- including common side menu
            echo view('core.users.side_menu');
            //--
            ?>

            <div class="col-md-9" id="b_section">
                <section class="form-heading">
                    <h4 class="text-center">CONSULTANTS</h4>
                </section>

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
                        <td>@{{ serviceProviderTypes[account.service_provider] }}</td>
                        <td>@{{ account.name }}</td>
                        <td>@{{ account.mobile }}</td>
                        <td><a href="#" @click="editConsultant(account.consultant_id, index)">update</a></td>
                        <td><a href="#" @click="confirmDelete(index)"><i class="fa fa-trash-o"></a></td>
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
                    <h4 slot="header" class="text-center">@{{modalTitle}}</h4>

                    <div slot="body">

                        <form method="POST" class="form-horizontal" @submit.prevent="saveBSection(obj.consultant_id)" v-if="modalTitle!='Delete Consultant'">
                            <div class="row">
                                <div class="col-md-12">

                                    <div v-if="errors" class="col-md-12">
                                        <div v-for="(error,index) in errors">
                                            <p v-if="error" class="alert alert-danger"> <a href="#" class="close" data-dismiss="alert">&times;</a>@{{ error[0] }}</p>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label col-md-4" for="service_provider">Service Provider Type:</label>
                                        <div class="col-md-8">
                                            <select class="form-control" v-model="obj.service_provider" id="service_provider">
                                                <option value="">Select Service Provider Type</option>
                                                <option v-for="(type, key) in serviceProviderTypes" v-bind:value="key" >@{{ type }}</option>

                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group" v-if="obj.service_provider=='other'">
                                        <label class="control-label col-md-4">Specify:</label>
                                        <div class="col-md-8">
                                            <input class="form-control" placeholder="Specify other" type="text" v-model="obj.others">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="control-label col-md-4" for="name">Name:</label>
                                        <div class="col-md-8">
                                            <input type="text" v-model="obj.name" name="Name" placeholder="Name:" class="form-control" id="name">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label col-md-4" for="designation">Designation:</label>
                                        <div class="col-md-8">
                                            <input type="text" v-model="obj.designation" name="designation" placeholder="Designation:" class="form-control" id="designation">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="control-label col-md-4" for="regulatory-membership">Regulatory Membership No/ Code:</label>
                                        <div class="col-md-8">
                                            <input type="text" v-model="obj.regulatory_membership_number" name="Regulatory Membership No/Code" placeholder="Regulatory Membership No/ Code:" class="form-control" id="regulatory-membership">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label col-md-4" for="firm-name">Firm/ Organisation Name:</label>
                                        <div class="col-md-8">
                                            <input type="text" v-model="obj.organisation_name" name="firm-name" placeholder="Firm/ Organisation Name:" class="form-control" id="firm-name">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label col-md-4" for="office-address">Office Address:</label>
                                        <div class="col-md-8">
                                            <input type="text" v-model="obj.office_address" name="office-address" placeholder="Office Address:" class="form-control" id="office-address">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label col-md-4" for="mobile-no">Mobile No:</label>
                                        <div class="col-md-8">
                                            <input type="text" v-model="obj.mobile" name="mobile-no" placeholder="Mobile No:" class="form-control" id="mobile-no">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label col-md-4" for="fixed-landline">Fixed Landline No:</label>
                                        <div class="col-md-8">
                                            <input type="text" v-model="obj.landline" name="fixed-landline" placeholder="Fixed Landline No:" class="form-control" id="fixed-landline">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label col-md-4" for="official-mail">Official Mail ID:</label>
                                        <div class="col-md-8">
                                            <input type="text" v-model="obj.office_email" name="official-mail" placeholder="Official Mail ID:" class="form-control" id="official-mail">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label col-md-4" for="personal-mail">Personal Mail ID:</label>
                                        <div class="col-md-8">
                                            <input type="text" v-model="obj.personal_email" name="personal-mail" placeholder="Personal Mail ID:" class="form-control" id="personal-mail">
                                        </div>
                                    </div>

                                    <div class=" col-md-offset-4 col-md-8">
                                        <div class="form-group margin-top">
                                            <button type="submit" class="btn btn-default js-submit">Submit</button>
                                            <button type="button" class="btn btn-default cancle-button" @click="showModal = false"> Cancel</button>
                                        </div>
                                    </div>

                                </div>
                            </div>

                        </form>

                        <div class="form-group">
                            <div v-if="modalTitle=='Delete Consultant'">
                                <label class="control-label col-md-12 text-center"> Are you sure want to delete this consultant.
                                </label>
                                <div class="col-md-12 text-center margin-top">
                                    <button class="btn btn-default" @click.prevent="deleteConsultant"> Ok</button>
                                    <button class="btn btn-default cancle-button" @click="showModal = false"> Cancel</button>
                                </div>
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
            obj: {service_provider:''},
            saveUrl: '{!! route("consultant.save") !!}',
            editUrl: '{!! route("consultant.edit", "CONSULTANT") !!}',
            deleteUrl: '{!! route("consultant.delete", "CONSULTANT") !!}',
            updateUrl: '{!! route("consultant.update", "CONSULTANT") !!}',
            showModal: false,
            errors: {},
            modalTitle: '',
            index: '',
            serviceProviderTypes: {!! json_encode($serviceProviderTypes); !!}

     },

     methods: {
         showPopUp: function(){
                    this.modalTitle = 'Add Consultant';
                    this.showModal = true;
                    this.errors = {};
                    this.obj = {service_provider:''};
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
                         if(response.status==422){
                             this.errors = response.body;
                         }
                         //console.log(document.getElementsByClassName('modal-body')[0].scrollTop);
                         document.getElementsByClassName('modal-body')[0].scrollTop=0;
                         window.scrollTo(0, 0);
                     });
         },

         editConsultant: function(id, index){
             this.errors= {};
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
                 console.log('failed: ', response);
             });
         },

         deleteConsultant: function(){
             var id= this.bSections[this.index].consultant_id;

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


