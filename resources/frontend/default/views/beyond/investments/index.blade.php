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
                        <form method="POST" class="form-horizontal" @submit.prevent="">
                            <button type="button" @click="showModal=false" style="float: right;">X</button>
                            <div v-if="errors">
                                <div v-for="(error,index) in errors">
                                    <p v-if="error"> @{{ error[0] }}</p>
                                </div>
                            </div>

                            <div>
                                <div class="form-group">
                                     <label class="control-label col-md-3" for="investment">
                                         Investment Type:
                                     </label>
                                     <div class="col-md-9">
                                        <select class="form-control" id="investment" v-model="model.investmentType">
                                            <option value="">Select Investment Type:</option>
                                            <option v-for="(type,key) in investmentTypes" v-bind:value="key">@{{ type }}</option>
                                        </select>
                                     </div>
                                </div>
                                 <div v-if="model.investmentType=='fixed_deposit'">
                                     <?php echo view('beyond.investments.fixed_deposit'); ?>
                                 </div>

                                <div v-if="model.investmentType=='corporate_deposit'">
                                    <?php echo view('beyond.investments.corporate_deposit'); ?>
                                </div>
                                <div v-if="model.investmentType=='bonds_debentures'">
                                    <?php echo view('beyond.investments.bonds_debentures'); ?>
                                </div>
                                <div v-if="model.investmentType=='recurring_deposit'">
                                    <?php echo view('beyond.investments.recurring_deposit'); ?>
                                </div>
                                <div v-if="model.investmentType=='equity_shares_listed'">
                                    <?php echo view('beyond.investments.equity_shares_listed'); ?>
                                </div>
                                <div v-if="model.investmentType=='equity_shares_unlisted'">
                                    <?php echo view('beyond.investments.equity_shares_unlisted'); ?>
                                </div>
                                <div v-if="model.investmentType=='mutual_funds'">
                                    <?php echo view('beyond.investments.mutual_funds'); ?>
                                </div>
                                <div v-if="model.investmentType=='credit_cards'">
                                    <?php echo view('beyond.investments.credit_cards'); ?>
                                </div>
                                <div v-if="model.investmentType=='loans_given'">
                                    <?php echo view('beyond.investments.loans_given'); ?>
                                </div>
                                <div v-if="model.investmentType=='loans_taken'">
                                    <?php echo view('beyond.investments.loans_taken'); ?>
                                </div>
                                <div v-if="model.investmentType=='insurance_products'">
                                    <?php echo view('beyond.investments.insurance_products'); ?>
                                </div>
                                <div v-if="model.investmentType=='nsc'">
                                    <?php echo view('beyond.investments.nsc'); ?>
                                </div>
                                <div v-if="model.investmentType=='pf'">
                                    <?php echo view('beyond.investments.pf'); ?>
                                </div>
                                <div v-if="model.investmentType=='nps'">
                                    <?php echo view('beyond.investments.nps'); ?>
                                </div>
                                <div v-if="model.investmentType=='others'">
                                    <?php echo view('beyond.investments.others'); ?>
                                </div>
                                     <div class=" col-md-offset-3 col-md-3">
                                        <div class="form-group margin-top">
                                          <button type="submit" class="btn btn-default btn-block js-submit">Submit</button>
                                        </div>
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

    var gridMixin = {
        created: function(){
            console.log('mixin');
        },
        methods: {
            reset: function(){
                this.model = $.extend({}, {}, this.defaultModel);
            },
            showPopUp: function () {
                this.errors={};
                this.reset();
                this.modalTitle = 'Investments';
                this.showModal=true;

            },

            save: function(url){
                this.errors = {};
                //reset errors

                //var url = id ? this.routeUrl(this.$options.updateUrl, {this.placeHolder: id}) : this.$options.saveUrl;

                this.$http.post(url, this.model).then(function(response){
                    //success
                    console.log('success => ',response);
                    if(response.body.success==1)
                    {
                        if(this.index >= 0)
                        {
                            this.modelList[this.index] = response.body.data;
                            this.index='';
                        }
                        else {
                            this.modelList.push(response.body.data);
                        }

                        this.showModal = false;
                    }
                }, function(response){
                    //failed
                    console.log('failed => ',response);
                    this.errors = response.body;
                    window.scrollTo(0, 0);
                });
            },
            edit: function(params, index){
                this.reset();
                this.errors = {};

                var url = this.routeUrl(this.$options.editUrl, params);

                this.index = index;
                this.$http.get(url).then(function(response) {
                    this.model = response.body.data;
                    this.showModal = true;


                }, function (response){
                    console.log("Error: ", response);
                })

            },

            remove: function(url){

                console.log(url);
                this.$http.post(url).then(function(response){
                    //success
                    console.log('success => ', response);
                    if(response.body.success==1)
                    {
                        this.modelList.splice(this.index, 1);
                        this.index = '';
                        this.showModal = false;
                    }
                }, function(response){
                    //failed
                    console.log('failed => ', response);
                    errors = response.body;
                });
            },

        }
    };

    var gridComponent = Vue.extend({
        mixins: [gridMixin]
    });

    var defaultModel = {
        investmentType: '',
        fixed_deposit:{},
        corporate_deposit:{},
        bond_debenture:{},
        recurring_deposit:{},
        equity_share_listed:{},
        equity_share_unlisted:{},
        mutual_fund:{},
        credit_card:{},
        loan_given:{},
        load_taken:{},
        insurance_product:{},
        nps:{},
        pf:{},
        nsc:{},
        others:{},
        delete_joint_account_holders:[],
        delete_nominees:[],
    };

    var app = new gridComponent({
        el:"#investmentPage",
        data: {
            showModal: false,
            modalTitle: '',
            errors:{},
            model: $.extend({}, {}, defaultModel),
            defaultModel: defaultModel,
            investmentTypes: {!! json_encode($investmentTypes) !!}

        }
    });

    app.showPopUp();
    //# sourceURL=investments.js
</script>

@stop
<!-----DOCUMENT END------>