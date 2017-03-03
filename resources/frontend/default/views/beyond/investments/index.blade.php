@extends('theme.layouts.inner_layout')
@section('content')

<script type="text/x-template" id="modal-template">
    <transition name="modal">
        <div class="modal-mask">
            <div class="modal-wrapper">
                <div class="modal-container">
                    <div class="modal-header">
                        <slot name="header">

                        </slot>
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
                Content Area
            </div>
            <!-------Pop up ---->
            <div class="col-md-9">
                <modal v-if="showModal">
                    <h3 slot="header" class="text-center heading">@{{ modalTitle }}</h3>
                    <div slot="body">
                        <div class="row">
                            <button type="button" @click="showModal=false" style="float: right;">X</button>
                        </div>
                        <form method="POST" class="form-horizontal" @submit.prevent="saveInvestment(0)">
                            <div v-if="errors">
                                <div v-for="(error,index) in errors">
                                    <p v-if="error"> @{{ error[0] }}</p>
                                </div>
                            </div>

                            <div class="row">
                                <div class="form-group">
                                     <label class="control-label col-md-3" for="investment">
                                         Investment Type:
                                     </label>
                                     <div class="col-md-9">
                                        <select class="form-control" id="investment" v-model="model.investment_type">
                                            <option value="">Select Investment Type:</option>
                                            <option v-for="(type,key) in investmentTypes" v-bind:value="key">@{{ type }}</option>

                                        </select>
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

                                <div class=" col-md-offset-3 col-md-3">
                                    <div class="form-group margin-top">
                                        <button type="submit" class="btn btn-default btn-block js-submit">Submit</button>
                                    </div>
                                </div>

                        </form>
                    </div>
                </modal>
            </div>
            <!-------Pop up ---->
        </div>
    </div>
</section>

@stop
@section('script')

<script>
    Vue.component('modal', {
        template: '#modal-template'
    });

    var gridComponent = Vue.extend({
        mixins: [gridMixin]
    });

    var defaultModel = {
        investment_type: '',
        fixed_deposit:{
            bank_name:'',
            mode_type: 'online',
            consultant: '0',
            financial_account: '0'
        },
        corporate_deposit:{
            mode_type: 'demat',
            certificates: [{certificate_number: '', amount: 0}]
        },
        bond_debenture:{
            mode_type: 'demat',
            certificates: [{certificate_number: '', amount: 0}]
        },
        recurring_deposit:{
            bank_name:'',
            mode_type: 'online',
            consultant: '0',
            financial_account: '0'
        },
        equity_shares_listed:{
            demat_account_number: ''
        },
        equity_shares_unlisted:{
            mode_type: 'online',
            consultant: '0',
            financial_account: '0'
        },
        mutual_fund:{
            mode_type: 'online',
            consultant: '0',
            financial_account: '0'
        },
        credit_card:{
            issuer_bank:''
        },
        loan_given:{
            interest_calculation_method:'simple',
            rate_pa_pm:'pm'
        },
        loan_taken:{
            interest_calculation_method:'simple',
            rate_pa_pm:'pm'
        },
        insurance_product:{
            mode_type: 'online',
            consultant: '0',
            financial_account: '0',
            service_provider_personnel:'',

        },
        nps:{},
        pf:{
            pf_type:''
        },
        nsc:{},
        other:{},
        delete_nominees:[],
        nominees:[{name:''}],
    };

    var app = new gridComponent({
        el:"#investmentPage",
        data: {
            showModal: false,
            modalTitle: '',
            errors:{},
            modelList: {},
            model: $.extend({}, {}, defaultModel),
            defaultModel: defaultModel,
            investmentTypes: {!! json_encode($investmentTypes) !!},
            banks: {!! json_encode($banks) !!},
            lockers: {!! json_encode($lockers) !!},
            consultants: {!! json_encode($consultants) !!},
            demats: {!! json_encode($demats) !!},
            mutual_funds: {!! json_encode($mutual_funds) !!},
            saveUrl: '{!! route("investments.save"); !!}',
            updateUrl: '{!! route("investments.update", "INVESTMENT-ID"); !!}',
            editUrl: '{!! route("investments.edit", "INVESTMENT-ID"); !!}',
            deleteUrl: '{!! route("investments.delete", "INVESTMENT-ID"); !!}',
            online_account_type:'',
            physical_account_type:''
        },

        methods: {

            setFinancialAccount: function(modelObj, eve){
                //console.log(eve.target.value, ' - ', modelObj);
                modelObj.financial_account = eve.target.value;

            },

            saveInvestment: function(investment_id){
                if(this.model.investment_type)
                {
                    this.save(this.saveUrl);
                }

            }, //save investment end

           addCertificate: function(){
                this.model.corporate_deposit.certificates.push({certificate_number: '', amount: 0});
            },

            removeCertificate: function(id, index, property) {

                this.model.corporate_deposit.certificates.splice(index, 1);
                if(id)
                {
                    this.model['delete_'+property].push(id);

                }
            },

            addRow: function (property, valueToPush = {name:''}) {

                if(!this.model[property])
                {
                    this.$set(this.model, property, [valueToPush]);
                }
                else {
                    this.model[property].push(valueToPush);
                }

            }, //end of addJointAccount

            removeRow: function (id, index, property) {

                this.model[property].splice(index, 1);
                if(id)
                {
                    this.model['delete_'+property].push(id);

                }

            } // end of removeJointAccount

        }
    });

    app.showPopUp();
    //# sourceURL=investments.js
</script>

@stop
<!-----DOCUMENT END------>