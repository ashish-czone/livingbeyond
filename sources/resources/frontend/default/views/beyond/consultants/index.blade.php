@extends('theme.layouts.inner_layout')
@section('content')

<template id="consultants-template">
    <div class="row">
        <?php
        //-- including common side menu
        echo view('core.users.side_menu');
        //--
        ?>

        <div class="col-md-9 consult-tabel" id="b_section">
            <div class="holding-account">
                <div class="col-md-10">
                    <h4 class="text-center">Service Provider Personnels</h4>
                </div>
                <div class=" col-md-2 text-center">
                        <button type="button" @click="showPopUp" class="btn btn-default">Add New</button>
                </div>


            </div>

            <table class="table table-bordered table-responsive consult">
                <thead>
                <tr class="active">
                    <th>S.No.</th>
                    <th>Service Provider Type</th>
                    <th>Name</th>
                    <th>Mobile No.</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                <tr v-for="(account, index) in consultants">
                    <td data-title="S. No.">@{{ laravelData.from+index }}</td>
                    <td data-title="Service Provider">@{{ serviceProviderTypes[account.service_provider] }}</td>
                    <td data-title="Name">@{{ account.name }}</td>
                    <td data-title="Mobile No.">@{{ account.mobile }}</td>
                    <td data-title="Actions">
                        <a title="update" href="#" @click="editConsultant(account.consultant_id, index)" class="update">
                            <i class="fa fa-pencil-square-o" aria-hidden="true"></i>
                        </a>
                        <a title="delete" href="#" @click="confirmDelete(index)" class="delete">
                            <i class="fa fa-trash-o"></i>
                        </a>
                    </td>
                </tr>
                <tr v-if="!consultants.length">
                    <td colspan="5">
                        Records not found
                    </td>
                </tr>
                </tbody>
            </table>
            <div class="col-md-12">
                <pagination :data="laravelData" v-on:pagination-change-page="getResults"></pagination>
            </div>
            <!--POPUP CODE START---->

            <modal v-if="showModal" v-on:closepopup="showModal=false">
                <h4 slot="header" class="text-center">@{{modalTitle}}</h4>

                <div slot="body">
                    <form method="POST" class="form-horizontal" @submit.prevent="saveBSection(obj.consultant_id)" v-if="modalTitle!='Delete Service Provider'">
                        <validation-errors :messages="validationErrors"></validation-errors>
                        <div class="row">
                            <div class="col-md-12">

                                <div class="form-group">
                                    <label class="control-label col-md-4" for="service_provider">Service Provider Type</label>
                                    <div class="col-md-8">
                                        <select class="form-control" v-model="obj.service_provider" id="service_provider">
                                            <option value="">Select Service Provider Type</option>
                                            <option v-for="(type, key) in serviceProviderTypes" v-bind:value="key" >@{{ type }}</option>

                                        </select>
                                    </div>
                                </div>

                                <div class="form-group" v-if="obj.service_provider=='other'">
                                    <label class="control-label col-md-4">Specify</label>
                                    <div class="col-md-8">
                                        <input class="form-control" placeholder="Specify other" type="text" v-model="obj.others">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-4" for="name">Name</label>
                                    <div class="col-md-8">
                                        <input type="text" v-model="obj.name" name="Name" placeholder="Name" class="form-control" id="name">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-4" for="designation">Designation</label>
                                    <div class="col-md-8">
                                        <input type="text" v-model="obj.designation" name="designation" placeholder="Designation" class="form-control" id="designation">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-4" for="regulatory-membership">Regulatory Membership No./ Code</label>
                                    <div class="col-md-8">
                                        <input type="text" v-model="obj.regulatory_membership_number" name="Regulatory Membership No/Code" placeholder="Regulatory Membership No./ Code" class="form-control" id="regulatory-membership">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-4" for="firm-name">Firm/ Organisation Name</label>
                                    <div class="col-md-8">
                                        <input type="text" v-model="obj.organisation_name" name="firm-name" placeholder="Firm/ Organisation Name" class="form-control" id="firm-name">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-4" for="office-address">Office Address</label>
                                    <div class="col-md-8">
                                        <input type="text" v-model="obj.office_address" name="office-address" placeholder="Office Address" class="form-control" id="office-address">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-4" for="office-address"></label>
                                    <div class="col-md-3">
                                        <input type="text" v-model="obj.city" placeholder="City" class="form-control">
                                    </div>
                                    <div class="col-md-3">
                                        <input type="text" v-model="obj.state" placeholder="State" class="form-control">
                                    </div>
                                    <div class="col-md-2">
                                        <input type="text" v-model="obj.pin" placeholder="Pin" class="form-control">
                                    </div>
                                </div>


                                <div class="form-group">
                                    <label class="control-label col-md-4" for="mobile-no">Mobile No.</label>
                                    <div class="col-md-8">
                                        <input type="text" v-model="obj.mobile" name="mobile-no" placeholder="Mobile No." class="form-control" id="mobile-no">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-4" for="fixed-landline">Fixed Landline No.</label>
                                    <div class="col-md-8">
                                        <input type="text" v-model="obj.landline" name="fixed-landline" placeholder="Fixed Landline No." class="form-control" id="fixed-landline">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-4" for="official-mail">Official Mail ID</label>
                                    <div class="col-md-8">
                                        <input type="text" v-model="obj.office_email" placeholder="Official Mail ID" class="form-control" id="official-mail">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-4" for="personal-mail">Personal Mail ID</label>
                                    <div class="col-md-8">
                                        <input type="text" v-model="obj.personal_email" name="personal-mail" placeholder="Personal Mail ID" class="form-control" id="personal-mail">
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
                        <div v-if="modalTitle=='Delete Service Provider'">
                            <label class="control-label col-md-12 text-center"> Are you sure want to delete this service provider.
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
</template>

<script type="text/x-template" id="modal-template">
    <transition name="modal">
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
    </transition>
</script>

<section id="login">
    <div class="container" id="user-details-grid">
            <consultants
                            save-url='<?php echo route("consultant.save") ?>'
                            edit-url='<?php echo route("consultant.edit", "CONSULTANT") ?>'
                            delete-url='<?php echo route("consultant.delete", "CONSULTANT") ?>'
                            update-url='<?php echo route("consultant.update", "CONSULTANT") ?>'
                            fetch-url="{!! route('consultant.fetch') !!}"
                            :service-provider-types='<?php echo json_encode($serviceProviderTypes); ?>' >
            </consultants>

        </div>
    </div>
</section>

@stop
@section('script')

<script>

   /* Vue.component('modal', {
        template: '#modal-template'
    })*/

   new Vue({
       el: '#user-details-grid'
   })

</script>

@stop
<!-----DOCUMENT END------>


