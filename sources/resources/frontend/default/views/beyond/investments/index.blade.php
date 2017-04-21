@extends('theme.layouts.inner_layout')
@section('content')

<template id="investments-template">
    <div class="row">
        <?php
        //-- including common side menu
        echo view('core.users.side_menu');
        //--
        ?>
        <div class="col-md-9 select-investment">

            <section class="form-heading"><h4 class="text-center">Investments</h4></section>
            <section class="form-heading-invest">
                <div class="row">
                    <div class="form-group">
                        <div class="col-xs-12 col-sm-12 col-md-10">
                            <select id="selectInvestment" class="form-control" v-model="investmentSelector" @change="loadInvestment" style="height:40px;">
                                <option value="">Select Investment Type</option>
                                <option v-for="(type,key) in investmentTypes" v-bind:value="key">@{{ type }}</option>
                            </select>
                        </div>
                        <div class="col-xs-12 col-sm-3 col-md-2">
                            <button @click="callShowPopUp" class="btn btn-default investment-btn" type="button">Add New</button>
                        </div>
                    </div>
                </div>
            </section>
            <table class="table table-bordered table-responsive investment" v-if="investmentSelector">
                <thead>
                <tr>
                    <th>S. No.</th>
                    <th v-for="header in tableHeaders[investmentSelector]">@{{ header }}</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                <tr v-for="(item, index) in modelList">
                    <td data-title="S. No.">@{{ laravelData.from+index }}</td>

                    <td v-bind:data-title="header" v-for="(header, key) in tableHeaders[investmentSelector]">@{{ key=='maturity_date'||key == 'date_of_maturity'?formatDate(item[key]):item[key]  }}</td>
                    <td data-title="Actions" class="vert-align">
                        <a title="update" href="#" @click="editInvestment({INVESTMENT_ID:item.investment_id}, index)" class="update">
                            <i class="fa fa-pencil-square-o" aria-hidden="true"></i>
                        </a>
                        <a href="#" @click="confirmDelete(index)" title="delete" class="delete">
                            <i class="fa fa-fw fa-trash-o"></i>
                        </a>
                    </td>
                </tr>
                <tr v-if="modelList.length==0"><td colspan="7">Records Not Found</td></tr>
                </tbody>
            </table>
            <pagination :data="laravelData" v-on:pagination-change-page="getResults"></pagination>
        </div>
        <!-------Pop up ---->
        <div class="col-md-9">
            <modal v-if="showModal" v-on:closepopup="showModal=false">
                <h4 slot="header" class="text-center">@{{ modalTitle }}</h4>
                <div slot="body">

                    <form v-if="modalTitle!='Delete Investment'" class="form-horizontal" @submit.prevent="saveInvestment(model.investment_id)">
                        <validation-errors :messages="validationErrors"></validation-errors>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="control-label col-md-3" for="investment">
                                        Investment Type
                                    </label>
                                    <div class="col-md-9">
                                        <select @change="loadInvestment" class="form-control" id="investment" v-model="model.investment_type">
                                            <option value="">Select Investment Type:</option>
                                            <option v-for="(type,key) in investmentTypes" v-bind:value="key">@{{ type }}</option>

                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div v-if="model.investment_type=='fixed_deposit'">
                            <?php echo view('beyond.investments.fixed_deposit'); ?>
                        </div>

                        <div v-if="model.investment_type=='corporate_deposit'">
                            <?php echo view('beyond.investments.corporate_deposit'); ?>
                        </div>
                        <div v-if="model.investment_type=='bond_debenture'">
                            <?php echo view('beyond.investments.bonds_debentures'); ?>
                        </div>
                        <div v-if="model.investment_type=='recurring_deposit'">
                            <?php echo view('beyond.investments.recurring_deposit'); ?>
                        </div>
                        <div v-if="model.investment_type=='equity_shares_listed'">
                            <?php echo view('beyond.investments.equity_shares_listed'); ?>
                        </div>
                        <div v-if="model.investment_type=='equity_shares_unlisted'">
                            <?php echo view('beyond.investments.equity_shares_unlisted'); ?>
                        </div>
                        <div v-if="model.investment_type=='mutual_fund'">
                            <?php echo view('beyond.investments.mutual_funds'); ?>
                        </div>
                        <div v-if="model.investment_type=='credit_card'">
                            <?php echo view('beyond.investments.credit_cards'); ?>
                        </div>
                        <div v-if="model.investment_type=='loan_given'">
                            <?php echo view('beyond.investments.loans_given'); ?>
                        </div>
                        <div v-if="model.investment_type=='loan_taken'">
                            <?php echo view('beyond.investments.loans_taken'); ?>
                        </div>
                        <div v-if="model.investment_type=='insurance_product'">
                            <?php echo view('beyond.investments.insurance_products'); ?>
                        </div>
                        <div v-if="model.investment_type=='nsc'">
                            <?php echo view('beyond.investments.nsc'); ?>
                        </div>
                        <div v-if="model.investment_type=='pf'">
                            <?php echo view('beyond.investments.pf'); ?>
                        </div>
                        <div v-if="model.investment_type=='nps'">
                            <?php echo view('beyond.investments.nps'); ?>
                        </div>
                        <div v-if="model.investment_type=='other'">
                            <?php echo view('beyond.investments.others'); ?>
                        </div>

                        <!-----------   FILES   ----------->
                        <div v-if="model.investment_type!=''">

                            <div class="form-group">
                                <label class="control-label col-md-3" for="file-title">File Title</label>
                                <div class="col-md-9">
                                    <div class="input-group">
                                        <input type="text" class="form-control" id="file-title" placeholder="File Title">
                                        <input type="file" class="file">

                                        <span class="input-group-btn">
                                                <button class="browse btn btn-default btn-image image-margin-left" type="button"> Browse
                                                </button>
                                            </span>
                                        <input type="text" class="form-control form-image choose" disabled placeholder="No File Chosen">


                                        <span class="input-group-btn">
                                                    <button title="Add File" type="button" @click="addRow('file_titles',{title:'', image:''})" class="btn btn-default btn-adddetail-radius"><i class="fa fa-plus"></i></button>
                                        </span>
                                    </div>

                                </div>
                            </div>

                            <div v-for="(title,ind) in model.file_titles">
                                <div class="form-group">
                                    <div class="col-md-9 col-md-offset-3">
                                        <div class="input-group">
                                            <input type="text" class="form-control" v-model="model.file_titles[ind].title" id="file-title" placeholder="File Title:">
                                            <input @change="onFileChange(ind)" ref="fileInput" type="file" class="file">

                                            <span class="input-group-btn">
                                                <button class="browse btn btn-default btn-image image-margin-left" type="button"> Browse
                                                </button>
                                            </span>
                                            <input type="text" class="form-control form-image choose" disabled placeholder="No File Chosen">


                                              <span class="input-group-btn">

                                                        <button title="Remove File" type="button" @click="removeRow(0, ind, 'file_titles')" class="btn btn-default btn-cancle-radius"><i class="fa fa-minus"></i>
                                                        </button>
                                              </span>
                                        </div>


                                        <div v-if="model.file_titles[ind].image">
                                            <img width="85" v-bind:src="model.file_titles[ind].image">
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <!------ PREVIEW ------->
                        <!--<div v-if="model.documents">
                            <div v-for="(doc, inx) in model.documents">
                                <div  class="form-group">
                                    <label class="control-label col-md-3">
                                        Files Title:
                                    </label>
                                    <div class="col-md-9">
                                        <div class="input-group">
                                            <input type="text" v-model="model.documents[inx].title" class="form-control form-add">
                                            <input @change="onFileChange(ind)" ref="fileInput2" type="file" class="file">

                                            <span class="input-group-btn">
                                                <button class="browse btn btn-default btn-image image-margin-left" type="button"> Browse
                                                </button>
                                            </span>
                                            <input type="text" class="form-control form-image choose" disabled placeholder="No File Chosen">
                                            <span class="input-group-btn">
                                             <button type="button" @click="removeRow(doc.document_id, inx, 'documents')" class="btn btn-default btn-cancle"><i class="fa fa-minus"></i> </button>
                                            </button>
                                                </span>

                                        </div>

                                    </div>
                                    <div class="col-md-offset-3 col-md-9">
                                        <img width="85" v-bind:src="path+'/'+doc.media.file_path">
                                    </div>
                                </div>
                            </div>
                        </div>-->
                        <!------ PREVIEW ------->

                        <div v-if="model.documents">

                            <div v-for="(doc, inx) in model.documents">
                                <div  class="form-group">
                                    <!--<label class="control-label col-md-3">
                                        Files Title:
                                    </label>-->
                                    <div class="col-md-9 col-md-offset-3">
                                        <div class="input-group">
                                            <input type="text" v-model="model.documents[inx].title" class="form-control form-add">
                                            <span class="input-group-btn">
                                                    <button type="button" @click="removeRow(doc.document_id, inx, 'documents')" class="btn btn-default btn-cancle"><i class="fa fa-minus"></i> </button>
                                                </span>
                                        </div>

                                    </div>
                                    <div class="col-md-offset-3 col-md-9">
                                        <a target="_blank" v-bind:href="path+'/'+doc.media.file_path"><img width="85" v-bind:src="path+'/'+doc.media.file_path"></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!----------- END FILES   ----------->

                        <!-----------------NOTES-------------->
                        <div class="form-group" v-if="model.investment_type!=''">
                            <label class="control-label col-md-3" for="notes">Notes</label>
                            <div class="col-md-9">
                                <input type="text" class="form-control" v-model="model.notes" id="notes" placeholder="Notes">
                            </div>
                        </div>
                        <!-----------------END NOTES-------------->
                        <div class="col-md-offset-3 col-md-4">
                            <div class="form-group margin-top">
                                <button type="submit" v-if="model.investment_type!=''" class="btn btn-default">Submit</button>
                                <button type="button" @click="showModal=false; reset()" class="btn btn-default cancle-button">Cancel</button>
                            </div>
                        </div>

                    </form>
                    <div class="form-group" v-if="modalTitle=='Delete Investment'">
                        <div >
                            <label class="control-label col-md-12 text-center"> Are you sure want to delete this investment.
                            </label>
                            <div class="col-md-12 text-center margin-top">
                                <button class="btn btn-default" @click="deleteInvestment" > Ok</button>
                                <button class="btn btn-default cancle-button" @click.prevent="showModal = false; index = ''; reset()" > Cancel</button>
                            </div>
                        </div>
                    </div>
                </div>
            </modal>
        </div>
        <!-------Pop up ---->
    </div>
</template>

<!--suppress JSAnnotator, JSAnnotator -->
<script type="text/x-template" id="modal-template">
    <transition name="modal">
        <div class="modal-mask">
            <div class="modal-wrapper">
                <div class="modal-container">
                    <button type="button " aria-label="Close" class="close" v-on:click="closePopUp"><span>&times;</span></button>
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
    <div class="container" id="investmentPage">
        <investments path='<?php echo asset("/storage") ?>'
                     :investment-types='<?php echo json_encode($investmentTypes) ?>'
                     :banks='<?php echo json_encode($banks) ?>'
                     :lockers='<?php echo json_encode($lockers) ?>'
                     :consultants='<?php echo json_encode($consultants) ?>'
                     :demats='<?php echo json_encode($demats) ?>'
                     :mutual_funds='<?php echo json_encode($mutual_funds) ?>'
                     save-url= '<?php echo route("investments.save"); ?>'
                    update-url= '<?php echo route("investments.update", "INVESTMENT_ID"); ?>'
                    edit-url= '<?php echo route("investments.edit", "INVESTMENT_ID"); ?>'
                    delete-url= '<?php echo route("investments.delete", "INVESTMENT_ID"); ?>'
                    load-investments-of-type-url= '<?php echo route("investments.load", "INVESTMENT_TYPE") ?>'
        ></investments>
    </div>
</section>

@stop
@section('script')

<script>

   /* Vue.component('modal', {
        template: '#modal-template'
    });*/

   /* var gridComponent = Vue.extend({
        mixins: [gridMixin]
    });*/

   new Vue({
       el:"#investmentPage"
   });


   /*
    var app = new gridComponent({
        el:"#investmentPage",


           removeEmpty: function(){
                var obj = {nominees:[], mode:null};
                //console.log('Before : ', obj.mode);

                if(this.model.mode.mode_type == 'online' && this.model.mode.financial_account != 0)
                {
                    obj.mode = this.model.mode;
                }else if(this.model.mode.mode_type == 'physical' && (this.model.mode.consultant != 0 || this.model.mode.stored_other != '' || this.model.mode.financial_account != 0)){
                    obj.mode = this.model.mode;
                }

                if(Array.isArray(this.model.nominees) && this.model.nominees.length) {
                    for (ind in this.model.nominees) {
                        if (this.model.nominees[ind].name != '') {
                            obj.nominees.push(this.model.nominees[ind]);
                        }
                    }
                    obj.delete_nominees = this.model.delete_nominees;
                }
                obj.investment_type = this.model.investment_type ? this.model.investment_type : '' ;
                obj.investment_id = this.model.investment_id ? this.model.investment_id : 0;
                obj[this.model.investment_type] = this.model[this.model.investment_type];
                obj.documents = this.model.documents ? this.model.documents : null;

                obj.notes = this.model.notes;

                //console.log('object: ',obj);
                return obj;
            },

        },


    });*/

</script>

@stop
<!-----DOCUMENT END------>