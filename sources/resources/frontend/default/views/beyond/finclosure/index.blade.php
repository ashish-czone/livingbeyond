@extends('theme.layouts.inner_layout')
@section('content')

<template id="finclosure-template">
    <div class="row">
        <?php
        //-- including common side menu
        echo view('core.users.side_menu');
        //--
        ?>

        <div class="col-md-9 holding-account-tabel">

            <div class="holding-account">
                <div class="col-md-10">
                    <h4 class="text-center">HOLDING ACCOUNTS</h4>
                </div>
                <div class="col-md-2 text-center">
                        <button type="button" class="btn btn-default"  @click="callShowPopUp">Add New</button>
                </div>

            </div>
            <table class="table table-bordered table-responsive finclosure ">
                <thead>
                <tr class="active">
                    <th>S. No.</th>
                    <th>Institution Name</th>
                    <th>Account Type</th>
                    <th>Account Number</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                <tr v-for="(account, index) in modelList">
                    <td data-title="S. No.">@{{ index+1 }}</td>
                    <td data-title="Institution Name">@{{ account.institution_name }}</td>
                    <td data-title="Account Type">@{{ accountTypes[account.type] }}</td>
                    <td data-title="Account Number">@{{ account.account_number }}</td>
                    <td data-title="Actions" class="vert-align">
                        <a title="update" href="#" @click="editAccount({HOLDINGACCOUNT: account.financial_account_id}, index)" class="update">
                            <i class="fa fa-pencil-square-o" aria-hidden="true"></i>
                        </a>
                        <a title="delete" href="#" @click="confirmDelete(index)" class="delete">
                            <i class="fa fa-trash-o"></i>
                        </a>
                    </td>
                </tr>
                <tr v-if="!modelList.length">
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
            <div class="col-md-9">
                <modal v-if="showModal" v-on:closepopup="showModal=false">

                    <h4 slot="header" class="text-center">@{{ modalTitle }}</h4>

                    <div slot="body">

                        <form method="POST" class="form-horizontal" @submit.prevent="saveFinclosure(model.financial_account_id)" v-if="modalTitle!='Delete Account'">
                            <validation-errors :messages="validationErrors"></validation-errors>
                            <div class="row">

                                <div class="col-md-12">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div v-if="!model.financial_account_id">

                                                <div class="col-md-3">
                                                    <label class=" radio-inline">
                                                        <input v-model="model.type" type="radio" value="bank_account" id="bank_account"><label for="bank_account">Bank Account</label>
                                                    </label>
                                                </div>

                                                <div class="col-md-3">
                                                    <label class="radio-inline">
                                                        <input v-model="model.type" type="radio" value="demat_account" id="demat_account"><label for="demat_account">Demat Account</label>
                                                    </label>
                                                </div>

                                                <div class="col-md-3">
                                                    <label class="radio-inline">
                                                        <input id="lockers" v-model="model.type" type="radio" value="locker"><label for="lockers">Locker/ Vault</label>
                                                    </label>
                                                </div>
                                                <div class="col-md-3">
                                                    <label class="radio-inline">
                                                        <input id="mutual_fund" v-model="model.type" type="radio" value="mutual_fund"><label for="mutual_fund">Online Mutual Fund Investment Account</label>
                                                    </label>
                                                </div>

                                            </div>

                                            <div v-if="model.type=='bank_account'">
                                                <?php echo view('beyond.finclosure.bank_accounts') ?>
                                            </div>
                                            <div v-if="model.type=='demat_account'">
                                                <?php echo view('beyond.finclosure.demat_accounts') ?>
                                            </div>
                                            <div v-if="model.type=='mutual_fund'">
                                                <?php echo view('beyond.finclosure.mutual_funds') ?>
                                            </div>
                                            <div v-if="model.type=='locker'">
                                                <?php echo view('beyond.finclosure.lockers') ?>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-12">
                                            <div v-if="model.type=='bank_account' || model.type=='demat_account'">
                                                <label class="control-label col-md-4" for="nomineeupdate">Joint Account Holders, if any</label>

                                                <div class="form-group">

                                                    <div class="col-md-8">
                                                        <div class="input-group">

                                                            <span class="input-group-btn">
                                                                <button type="button" @click="addRow('joint_account_holders', {name: ''})" class="btn btn-default btn-adddetail"><i class="fa fa-plus" aria-hidden="true"></i></button>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>


                                    <div class="row">
                                        <div class="col-md-12">
                                            <div v-if="model.type=='bank_account' || model.type=='demat_account'">

                                                <div class="form-group" v-for="(joint_account, index) in model.joint_account_holders">

                                                    <div class="col-md-8 col-md-offset-4">
                                                        <div class="input-group">
                                                            <input type="text" v-model="model.joint_account_holders[index].name" class="form-control form-add" placeholder="Joint Account Holders, if any">
                                                            <span class="input-group-btn">

                                                                <button type="button" @click="removeRow(joint_account.joint_account_id, index, 'joint_account_holders')" class="btn btn-default btn-cancle"><i class="fa fa-minus" aria-hidden="true"></i></button>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                            </div>
                                        </div>

                                    <div class="row">
                                        <div class="col-md-12">
                                            <label class="control-label col-md-4" for="nomineeupdate">Nominees Update</label>
                                            <div class="form-group">
                                                <div class="col-md-8">

                                                    <div class="input-group">

                                                        <span class="input-group-btn">
                                                            <button type="button" @click="addRow('nominees', {name: ''})" class="btn btn-default btn-adddetail"><i class="fa fa-plus" aria-hidden="true"></i></button>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>


                                        <div class="row">
                                            <div class="col-md-12">
                                            <div v-for="(nominee,index) in model.nominees" class="form-group">
                                                <div class="col-md-8 col-md-offset-4">

                                                    <div class="input-group">
                                                        <input type="text" v-model="model.nominees[index].name" class="form-control form-add" placeholder="Nominee Updated">
                                                        <span class="input-group-btn">

                                                            <button type="button" @click="removeRow(nominee.nominee_id, index, 'nominees')" class="btn btn-default btn-cancle"><i class="fa fa-minus"></i> </button>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>

                                            </div>
                                        </div>

                                            <div class="col-md-offset-4 col-md-8 margin-top">
                                                <div class="form-group">
                                                    <button type="submit" class="btn btn-default js-submit">Submit</button>
                                                    <button type="button" @click="showModal=false; index = ''" class="btn btn-default cancle-button js-submit">Cancel</button>

                                                </div>
                                            </div>


                                </div>
                            </div>
                        </form>
                        <div class="form-group" v-if="modalTitle=='Delete Account'">
                            <div class="col-md-12">
                                <label class="control-label col-md-12 text-center"> Are you sure want to delete this account.
                                </label>
                                <div class="col-md-12 text-center margin-top">
                                    <button class="btn btn-default" @click="deleteFinclosure" > Ok</button>
                                    <button class="btn btn-default cancle-button" @click.prevent="showModal = false; index = ''" > Cancel</button></div>
                            </div>
                        </div>
                    </div>
                </modal>
            </div>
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
    <div class="container" id="financialAccounts">
       <finclosure :model-list='<?php echo $financialAccounts ?>'
                   update-url= '<?php echo route("finclosure.update", "HOLDINGACCOUNT") ?>'
                    delete-url= '<?php echo route("finclosure.delete", "HOLDINGACCOUNT") ?>'
                    edit-url= '<?php echo route("finclosure.edit", "HOLDINGACCOUNT") ?>'
                   fetch-url="{!! route('finclosure.fetch') !!}"
                    save-url= '<?php echo route("finclosure.save") ?>'
                   :account-types= '<?php echo json_encode($accountTypes)?>'
        ></finclosure>
    </div>
</section>

@stop
@section('script')

<script>

   /* Vue.component('modal', {
        template: '#modal-template'
    })*/


     new Vue({
        el: '#financialAccounts'
    });


</script>
@stop