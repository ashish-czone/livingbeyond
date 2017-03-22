@extends('theme.layouts.inner_layout')
@section('content')

<!--suppress JSAnnotator, JSAnnotator -->
<script type="text/x-template" id="modal-template">
    <transition name="modal">
        <div class="modal-mask">
            <div class="modal-wrapper">
                <div class="modal-container">
                    <button type="button " aria-label="Close" class="close"><span>×</span></button>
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
        <div class="row" id="investmentPage">
            <?php
            //-- including common side menu
            echo view('core.users.side_menu');
            //--
            ?>
            <div class="col-md-9">
                <section class="form-heading"><h4 class="text-center">Select Investment</h4></section>
                <section class="form-heading-invest">
                    <div class="row">
                        <div class="form-group">
                            <div class="col-xs-12 col-sm-12 col-md-10">
                                <select id="selectInvestment" class="form-control" v-model="investmentSelector" @change="loadInvestment" style="height:40px;">
                                    <option value="">Select Investment Type:</option>
                                    <option v-for="(type,key) in investmentTypes" v-bind:value="key">@{{ type }}</option>
                                </select>
                            </div>
                            <div class="col-xs-3 col-sm-3 col-md-2">
                                <button @click="callShowPopUp" class="btn btn-default investment-btn" type="button">Add New</button>
                            </div>
                        </div>
                    </div>
                </section>
                <table class="table table-bordered table-responsive" v-if="investmentSelector">
                    <thead>
                            <tr>

                                <th v-for="header in tableHeaders[investmentSelector]">@{{ header }}</th>
                                <th>Update</th>
                                <th>Delete</th>
                            </tr>
                    </thead>
                    <tbody>
                            <tr v-for="(item, index) in modelList">

                                <td v-for="(header, key) in tableHeaders[investmentSelector]">@{{ key=='maturity_date'||key == 'date_of_maturity'?formatDate(item[key]):item[key]  }}</td>
                                <td class="vert-align"><a href="#" @click="editInvestment({INVESTMENT_ID:item.investment_id}, index)">update</a></td>
                                <td class="vert-align"><a href="#" @click="confirmDelete(index)"><i class="fa fa-fw fa-trash-o"></i></a></td>
                            </tr>
                            <tr v-if="modelList.length==0"><td colspan="6">Records Not Found</td></tr>
                    </tbody>
                </table>
            </div>
            <!-------Pop up ---->
            <div class="col-md-9">
                <modal v-if="showModal">
                    <h4 slot="header" class="text-center">@{{ modalTitle }}</h4>
                    <div slot="body">

                        <form v-if="modalTitle!='Delete Investment'" class="form-horizontal" @submit.prevent="saveInvestment(model.investment_id)">
                            <div v-if="errors" class="col-md-12">
                                <div v-for="(error,index) in errors">
                                    <p v-if="error" class="alert alert-danger"> @{{ error[0] }}
                                        <a href="#" data-dismiss="alert" class="close">×</a>
                                    </p>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                <div class="form-group">
                                     <label class="control-label col-md-3" for="investment">
                                         Investment Type:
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

                            <div v-if="model.documents">
                                <div v-for="(doc, inx) in model.documents">
                                    <div  class="form-group">
                                        <label class="control-label col-md-3">
                                            Files Title:
                                        </label>
                                        <div class="col-md-9">
                                            <div class="input-group">
                                                <input type="text" v-model="model.documents[inx].title" class="form-control">
                                                <span class="input-group-btn">
                                                    <button type="button" @click="removeRow(doc.document_id, inx, 'documents')" class="btn btn-default btn-cancle"><i class="fa fa-minus"></i> </button>
                                                </span>
                                                <a target="_blank" v-bind:href="path+'/'+doc.media.file_path">@{{ doc.title }}</a>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-----------   FILES   ----------->
                            <div v-if="model.investment_type!=''">
                                <div v-for="(title,ind) in model.file_titles">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">File Title:</label>
                                        <div class="col-md-9">
                                            <input type="text" class="form-control" v-model="model.file_titles[ind].title">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="control-label col-md-3">File:</label>
                                        <div class="col-md-9">
                                            <label class="input-group-btn">
                                        <span class="btn btn-default btn-image">
                                        <input ref="fileInput" type="file" style="display: none;" />
                                           Browse image
                                        </span>
                                            </label>

                                            <button title="Remove File" v-if="ind<(model.file_titles.length-1)" type="button" @click="removeRow(0, ind, 'file_titles')" class="btn btn-default btn-cancle"><i class="fa fa-minus"></i> </button>

                                            <button title="Add File" v-if="ind==(model.file_titles.length-1)" type="button" @click="addRow('file_titles',{title:''})" class="btn btn-default btn-adddetail"><i class="fa fa-plus"></i></button>

                                            <p class="text-warning">If file not attached title will be ignored.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!----------- END FILES   ----------->

                            <!-----------------NOTES-------------->
                            <div class="form-group" v-if="model.investment_type!=''">
                                <label class="control-label col-md-3">Notes:</label>
                                <div class="col-md-9">
                                    <input type="text" class="form-control" v-model="model.notes">
                                </div>
                            </div>
                            <!-----------------END NOTES-------------->
                                <div class=" col-md-offset-3 col-md-4">
                                    <div class="form-group margin-top">
                                        <button type="submit" class="btn btn-default">Submit</button>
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
    </div>
</section>

@stop
@section('script')
<script src="<?php echo asset('frontend/js/mixins/mixins.js'); ?>"></script>
<script>

    Vue.component('modal', {
        template: '#modal-template'
    });

    var gridComponent = Vue.extend({
        mixins: [gridMixin]
    });

    defaultModel = function()
    {
        return {
            file_titles:[{title:''}],
            delete_documents: [],
            // above obj will help to remove attached documents with investment
            notes:'',
        investment_type: '',
            fixed_deposit :{
            bank_name:'',
        }
    ,
        corporate_deposit:{
        }
    ,
        bond_debenture:{
        }
    ,
        recurring_deposit:{
            bank_name:'',
        }
    ,
        equity_shares_listed:{
            demat_account_number: ''
        }
    ,
        equity_shares_unlisted:{
        }
    ,
        mutual_fund:{
        }
    ,
        credit_card:{
            issuer_bank:''
        }
    ,
        loan_given:{
            interest_calculation_method:'simple',
                rate_pa_pm
        :
            'pm'
        }
    ,
        loan_taken:{
            interest_calculation_method:'simple',
                rate_pa_pm
        :
            'pm'
        }
    ,
        insurance_product:{
            service_provider_personnel:'',
        }
    ,
        nps:{
        }
    ,
        pf:{
            pf_type:''
        }
    ,
        nsc:{
        }
    ,
        other:{
        }
    ,
        delete_nominees:[],
            nominees : [{name: ''}],
            mode :
        {
            mode_type: 'online', financial_account
        :
            '0', consultant
        :
            '0', stored_other
        :
            '', online_account_type
        :
            '',
                physical_account_type
        :
            ''
        }
    ,
            certificates: {certificate_number: '', amount: ''},
            delete_certificates:[]
        };
    };

    var app = new gridComponent({
        el:"#investmentPage",
        data: {
            path:'<?php echo asset("/storage") ?>',
            form_data: new FormData(),
            bankName: '',
            showModal: false,
            modalTitle: '',
            index:'',
            errors:{},
            modelList: [],
            model: defaultModel(),
            defaultModel: defaultModel,
            investmentTypes: {!! json_encode($investmentTypes) !!},
            banks: {!! json_encode($banks) !!},
            lockers: {!! json_encode($lockers) !!},
            consultants: {!! json_encode($consultants) !!},
            demats: {!! json_encode($demats) !!},
            mutual_funds: {!! json_encode($mutual_funds) !!},
            saveUrl: '{!! route("investments.save"); !!}',
            updateUrl: '{!! route("investments.update", "INVESTMENT_ID"); !!}',
            editUrl: '{!! route("investments.edit", "INVESTMENT_ID"); !!}',
            deleteUrl: '{!! route("investments.delete", "INVESTMENT_ID"); !!}',
            loadInvestmentsOfTypeUrl: '{!! route("investments.load", "INVESTMENT_TYPE") !!}',
            investmentSelector:'',
            tableHeaders: {
                            fixed_deposit:{bank_name: 'Bank Name', deposit_number: "Deposit Number", amount: 'Amount', maturity_date: 'Maturity Date'},
                            corporate_deposit:{corporate_name: 'Corporate Name', holder_name: "Name Of Account Holder", booking_date: "Booking Date", maturity_date: 'Maturity Date'},
                            bond_debenture:{
                                bond_debenture_name: 'Name Of The Company', holder_name: "Name Of Account Holder", booking_date: "Booking Date"
                            },
                            recurring_deposit:{
                                bank_name: 'Bank Name', deposit_number: "Deposit Number", amount: 'Amount'
                            },
                            equity_shares_listed:{
                                demat_account_no: 'Demat A/c No', depository_participant: 'DP Name', share_name: 'Name Of Share', number_of_shares_held: 'No Of Shares Held'
                            },
                            equity_shares_unlisted:{
                                company_name: 'Name of the Company', corporate_identification_number: 'Company CIN', number_of_shares_held:'No of Shares Held', share_certificate_number:'Share Certificate Nos'
                            },
                            mutual_fund:{
                                fund_house_name:'Fund House Name', scheme_name: 'Scheme', units_held: 'Units Held'
                            },
                            credit_card:{
                                issuer_bank:'Issuer Bank', credit_card_number: 'Card Number',  card_type: 'Type'
                            },
                            loan_given:{
                                borrower_name:'Borrower Name', amount_due:'Amount Due', witness: 'Witness'
                            },
                            loan_taken:{
                                lender_name:'Lender Name', amount_due:'Amount Due', witness: 'Witness'
                            },
                            insurance_product:{
                                insurance_company_name: 'Name of the Insurance Co',policy_name: 'Policy Name', policy_number:'Policy Number', insured_name: 'Insured Name', sum_assured: 'Sum Assured'
                            },
                            nps:{holder_name: 'Name Of Account Holder', permanent_retirement_account_number: 'PRAN', pension_fund_manager: 'Fund Manager' },
                            pf:{
                                holder_name: 'Name Of Account Holder', pf_membership_number: 'PF Membership No.', 	pf_type: 'PF Type'
                            },
                            nsc:{ holder_name: 'Name Of Account Holder', certificate_number:'Certificate No.', amount: 'Amount'},
                            other:{investor_name: 'Investor Name', type_of_investment: 'Investment Type', date_of_maturity: 'Maturity Date'}
                         }
        },


        methods: {
            saveInvestment: function(investment_id){

                if(this.model.investment_type)
                {
                    url = investment_id ? this.routeUrl(this.updateUrl, {INVESTMENT_ID: investment_id}) : this.saveUrl;
                    var obj = this.removeEmpty();

                    let formData = toFormData(obj);
                    if(this.$refs.fileInput)
                    {
                        for(var i = 0; i < this.$refs.fileInput.length; i++){
                            //console.log(this.$refs.fileInput[i].files);
                            if(this.$refs.fileInput[i].files.length){
                                formData.append('image['+i+']', this.$refs.fileInput[i].files[0]);
                                formData.append('file_titles['+i+']', this.model.file_titles[i].title);
                            }
                        }
                    }


                    //return 0;
                    this.save(url, formData);
                }
                else {
                    console.log('Please select investment type first');
                }
            }, //save investment end

            callShowPopUp: function(){
                this.modalTitle = 'Add Investment';
                this.showPopUp();
            },

            formatDate: function(date){
                return siteDateFormat(date);
            },

            confirmDelete: function(index){
                this.index=index;
                this.modalTitle="Delete Investment";
                this.showModal=true;
            },//end of confirmDelete

            deleteInvestment: function(){
                var investment_id = this.modelList[this.index].investment_id;
                var url = investment_id ? this.routeUrl(this.deleteUrl, {INVESTMENT_ID: investment_id}) : '';
                this.remove(url);
            },

            editInvestment: function(params, index){
                this.modalTitle = 'Edit Investment';
                this.edit(this.editUrl, params, index);
            },

            afterEdit: function(data){
                /*this method fills default values in model so that it show fields with check or loop
                this method is getting called by mixings edit method if available in methods mixin will call it automatically otherwise it is optional*/

                var obj = defaultModel();

                this.$set(this.model, data.investment_type, data[data.investment_type]);
                this.$set(this.model, 'mode', data.mode == null ? obj.mode : data.mode);


                this.$set(this.model, 'nominees', data.nominees.length ? data.nominees : obj.nominees );


                this.$set(this.model, 'certificates', data.certificate ? data.certificate : obj.certificates);
                //didnt remove certificates 's' to stay safe from any kind of name confiliction

                this.$set(this.model, 'documents', data.documents ? data.documents : null);

                this.$set(this.model, 'notes', data.notes ? data.notes : obj.notes);

                this.$set(this.model, 'investment_type', data.investment_type);
                this.$set(this.model, 'investment_id', data.investment_id);

            },

            loadInvestment: function(){

                this.investmentSelector = this.model.investment_type!='' ? this.model.investment_type : this.investmentSelector
                var url = this.investmentSelector ? this.routeUrl(this.loadInvestmentsOfTypeUrl, {INVESTMENT_TYPE: this.investmentSelector}) : '';
                if(url)
                {
                    this.$http.get(url).then((response) => {
                        //success
                    //console.log('success: ', response);
                        if(response.body.success==1)
                        {
                            this.$set(this, 'modelList', response.body.data);
                        }
                },(response) => {
                    //failed
                    console.log('fail: ', response);
                });
                }
            },

            setFinancialAccount: function(modelObj, eve){
                //console.log(eve.target.value, ' - ', modelObj);
                modelObj.financial_account = eve.target.value;

            },

            removeEmpty: function(){
                var obj = {nominees:[], certificates:[], mode:null};
                //console.log('Before : ', obj.mode);

                if(this.model.mode.mode_type == 'online' && this.model.mode.financial_account != 0)
                {
                    obj.mode = this.model.mode;
                }else if(this.model.mode.mode_type == 'physical' && (this.model.mode.consultant != 0 || this.model.mode.stored_other != '' || this.model.mode.financial_account != 0)){
                    obj.mode = this.model.mode;
                }



                obj.certificates = this.model.certificates;


                /*if(Array.isArray(this.model.certificates) && this.model.certificates.length)
                {
                    for(ind in this.model.certificates)
                    {
                        if(this.model.certificates[ind].certificate_number != '' && this.model.certificates[ind].amount != '')
                        {
                            obj.certificates.push(this.model.certificates[ind]);
                        }
                    }
                    obj.delete_certificates = this.model.delete_certificates;
                }*/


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


          /* addCertificate: function(){
                this.model.certificates.push({certificate_number: '', amount: ''});
            },

            removeCertificate: function(id, index, property) {

                this.model.certificates.splice(index, 1);
                if(id)
                {
                    this.model['delete_'+property].push(id);
                }
            },*/

        },



    });

    //app.showPopUp();
    //# sourceURL=investments.js
</script>

@stop
<!-----DOCUMENT END------>