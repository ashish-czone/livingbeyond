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
                    <h3 slot="header" class="text-center heading">Investments</h3>
                    <div slot="body">
                        <form method="POST" class="form-horizontal" @submit.prevent="">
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
                                        <select class="form-control" id="investment" v-model="investmentType">
                                            <option value="">Select Investment Type:</option>
                                            <option value="fixed_deposit">Fixed Deposit</option>
                                            <option value="corporate_deposit">Corporate Deposit</option>
                                            <option value="bonds_debentures">Bonds/Debentures</option>
                                            <option value="recurring_deposit">Recurring Deposit</option>
                                            <option value="equity_shares_listed">Equity Shares</option>
                                            <option value="equity_shares_unlisted">Equity Shares – Privately held in Unlisted Companies	</option>
                                            <option value="mutual_funds">Mutual Funds</option>
                                            <option value="credit_cards">Credit Cards</option>
                                            <option value="loans_given">Loan Given</option>
                                            <option value="loans_taken">Loan Taken</option>
                                            <option value="insurance_products">Insurance Products</option>
                                            <option value="nsc">National Savings Certificates</option>
                                            <option value="pf">Provident Fund</option>
                                            <option value="nps">National Pension Scheme</option>
                                            <option value="others">Others</option>
                                        </select>
                                     </div>
                                </div>
                                 <div v-if="investmentType=='fixed_deposit'">
                                     <?php echo view('beyond.investments.fixed_deposit'); ?>
                                 </div>

                                <div v-if="investmentType=='corporate_deposit'">
                                    <?php echo view('beyond.investments.corporate_deposit'); ?>
                                </div>
                                <div v-if="investmentType=='bonds_debentures'">
                                    <?php echo view('beyond.investments.bonds_debentures'); ?>
                                </div>
                                <div v-if="investmentType=='recurring_deposit'">
                                    <?php echo view('beyond.investments.recurring_deposit'); ?>
                                </div>
                                <div v-if="investmentType=='equity_shares_listed'">
                                    <?php echo view('beyond.investments.equity_shares_listed'); ?>
                                </div>
                                <div v-if="investmentType=='equity_shares_unlisted'">
                                    <?php echo view('beyond.investments.equity_shares_unlisted'); ?>
                                </div>
                                <div v-if="investmentType=='mutual_funds'">
                                    <?php echo view('beyond.investments.mutual_funds'); ?>
                                </div>
                                <div v-if="investmentType=='credit_cards'">
                                    <?php echo view('beyond.investments.credit_cards'); ?>
                                </div>
                                <div v-if="investmentType=='loans_given'">
                                    <?php echo view('beyond.investments.loans_given'); ?>
                                </div>
                                <div v-if="investmentType=='loans_taken'">
                                    <?php echo view('beyond.investments.loans_taken'); ?>
                                </div>
                                <div v-if="investmentType=='insurance_products'">
                                    <?php echo view('beyond.investments.insurance_products'); ?>
                                </div>
                                <div v-if="investmentType=='nsc'">
                                    <?php echo view('beyond.investments.nsc'); ?>
                                </div>
                                <div v-if="investmentType=='pf'">
                                    <?php echo view('beyond.investments.pf'); ?>
                                </div>
                                <div v-if="investmentType=='nps'">
                                    <?php echo view('beyond.investments.nps'); ?>
                                </div>
                                <div v-if="investmentType=='others'">
                                    <?php echo view('beyond.investments.others'); ?>
                                </div>
                                     <div class=" col-md-offset-3 col-md-3">
                                        <div class="form-group margin-top">
                                          <button type="submit" class="btn btn-default btn-block js-submit">Submit</button>
                                        </div>
                                     </div>
                            </>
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
    })

    var app = new Vue({
        el:"#investmentPage",
        data: {
            showModal: true,
            modalTitle:'',
            errors:{},
            investmentType:'',

        }
    });
    //# sourceURL=investments.js
</script>

@stop
<!-----DOCUMENT END------>