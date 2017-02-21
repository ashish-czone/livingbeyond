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
        <div class="row" id="financialAccounts">
            <?php
            //-- including common side menu
            echo view('core.users.side_menu');
            //--
            ?>

            <div class="col-md-9">
                <table class="table table-bordered table-responsive">
                    <thead>
                    <tr class="active">
                        <th>Sno</th>
                        <th>Account Type</th>
                        <th>Account Number</th>
                        <th>Account Holder</th>
                        <th>Update</th>
                        <th>Delete</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr v-for="(account, index) in financial_accounts">
                        <td>@{{ index+1 }}</td>
                        <td>@{{ account.type }}</td>
                        <td>@{{ account.account_number }}</td>
                        <td>@{{ account.holder_name }}</td>
                        <td><a @click="editFinclosure(account.financial_account_id, index)">update</a></td>
                        <td><a @click="deleteFinclosure(account.financial_account_id, index)">delete</a></td>
                    </tr>
                    <tr v-if="!financial_accounts.length">
                        <td colspan="6">
                            Records not found
                        </td>
                    </tr>
                    </tbody>
                </table>
                <div class="col-md-2 nopadding">
                    <div class="form-group">
                        <button type="button" class="btn btn-default btn-block"  @click="showModal=true">Add New</button>
                    </div>
                </div>
            </div>

            <!--POPUP CODE START---->
            <div class="col-md-9">
                <modal v-if="showModal">
                    <h3 slot="header" class="text-center">@{{ modalTitle }}</h3>

                    <div slot="body">
                        <div v-if="errors">
                            <div v-for="(error,index) in errors">
                                <p v-if="error"> @{{ error[0] }}</p>
                            </div>
                        </div>

                        <form method="POST" @submit.prevent="updateFinclosure" class="form-horizontal">

                            <div class="form-group">
                                <label class="control-label col-md-4">Account Type</label>
                                <div class="col-md-8">
                                    <p v-if="selected_account_type=='bank_account'">
                                        <input v-model="selected_account_type" type="radio" value="bank_account">&nbsp;Bank Accounts
                                    </p>
                                    <p v-else-if="selected_account_type=='demat_account'">
                                        <input v-model="selected_account_type" type="radio" value="demat_account">&nbsp;DEMAT Account
                                    </p>
                                    <p v-else-if="selected_account_type=='mutual_fund'">
                                        <input v-model="selected_account_type" type="radio" value="mutual_fund">&nbsp;Online Mutual Fund Investment Accounts
                                    </p>
                                    <p v-else-if="selected_account_type=='locker'">
                                        <input v-model="selected_account_type" type="radio" value="locker">&nbsp;LOCKERS/VAULTS
                                    </p>
                                </div>

                            </div>

                            <div v-if="selected_account_type=='bank_account'">
                                <?php echo view('beyond.finclosure.bank_accounts') ?>
                            </div>
                            <div v-else-if="selected_account_type=='demat_account'">
                                <?php echo view('beyond.finclosure.demat_accounts') ?>
                            </div>
                            <div v-else-if="selected_account_type=='mutual_fund'">
                                <?php echo view('beyond.finclosure.mutual_funds') ?>
                            </div>
                            <div v-else-if="selected_account_type=='locker'">
                                <?php echo view('beyond.finclosure.lockers') ?>
                            </div>



                            <div class="form-group">
                                <div class="col-md-offset-4 col-md-8">
                                    <button type="submit" class="btn btn-default"> Submit</button>
                                    <button class="btn btn-default" @click.prevent="showModal = false"> Cancel</button>
                                </div>
                            </div>
                        </form>

                        <div class="btn-group">
                            <div >
                                <label class="control-label"> Are you sure want to delete this contact.
                                </label>

                                <button class="btn btn-default" > Ok</button>
                                <button class="btn btn-default" > Cancel</button>


                            </div>
                        </div>
                    </div>
                </modal>
            </div>
            <!--POPUP CODE END---->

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
        el: '#financialAccounts',
        data: {
            financial_accounts: {!! $financialAccounts !!},
    financial_account: '',
        showModal: false,
        errors: {},
    selected_account_type: '',
        bank_account: {name:'', address:'', contact:'', email:'', account_number:'', holder_name:'', account_type:'', ifsc:'', joint_account_holders:[], nominees:[]},
    demat_account: {depository:'', depository_participant:'', depository_participant_id:'' , account_number:'', holder_name:'', joint_account_holders:[], nominees:[]},
    mutual_fund: {organisation_name:'', account_number:'', nominees:[]},
    locker: {bank_locker_agency:'', account_number:'', address:'', nominees:[]},
    updateUrl: '{{route("finclosure.update")}}',
        deleteUrl: '{{ route("finclosure.delete") }}',
        editUrl: '{{ route("finclosure.edit") }}',
        bank_radio: 0,
        demat_radio: 0,
        mutual_radio: 0,
        locker_radio: 0,
    },
    methods:{
        editFinclosure: function(id, index){
            console.log(this.editUrl+''+id);
            this.$http.get(this.editUrl+'?financial_account_id='+ id).then(function(response){
                //success
                //console.log('success => ', response);
                if(response.body.success==1)
                {
                    this.financial_account = response.body.financial_account;
                    this.selected_account_type = this.financial_account.type;
                    switch(this.selected_account_type)
                    {
                        case 'bank_account':
                            this.bank_account = this.financial_account.bank_account[0];
                            this.bank_account.account_number = this.financial_account.account_number;
                            this.bank_account.holder_name = this.financial_account.holder_name;
                            this.bank_account.nominees = this.financial_account.nominees;
                            this.bank_account.joint_account_holders = this.financial_account.joint_account_holders;
                            break;
                        case 'demat_account':

                            this.demat_account = this.financial_account.demat_account[0];
                            this.demat_account.account_number = this.financial_account.account_number;
                            this.demat_account.holder_name = this.financial_account.holder_name;
                            this.demat_account.nominees = this.financial_account.nominees;
                            this.demat_account.joint_account_holders = this.financial_account.joint_account_holders;
                            break;
                        case 'mutual_fund':
                            this.mutual_fund = this.financial_account.mutual_fund[0];
                            this.mutual_fund.account_number = this.financial_account.account_number;
                            this.mutual_fund.nominees = this.financial_account.nominees;
                            break;
                        case 'locker':
                            this.locker = this.financial_account.locker[0];
                            this.locker.account_number = this.financial_account.account_number;
                            this.locker.nominees = this.financial_account.nominees;
                            break;
                    }
                    this.modalTitle = 'Edit Account'
                    this.showModal = true;
                }
            }, function(response){
                //failed
                //console.log('failed => ', response);
                errors = response.body;
            });
        },

        updateFinclosure: function () {
            if (this.selected_account_type) {
                var data    =   0;
                switch(this.selected_account_type)
                {
                    case 'bank_account':
                        this.bank_account.type = this.selected_account_type;
                        data = this.bank_account;
                        break;
                    case 'demat_account':
                        this.demat_account.type = this.selected_account_type;
                        data = this.demat_account;
                        break;
                    case 'mutual_fund':
                        this.mutual_fund.type = this.selected_account_type;
                        data = this.mutual_fund;
                        break;
                    case 'locker':
                        this.locker.type = this.selected_account_type;
                        data = this.locker;
                        break;
                }

                if(data)
                {
                    this.errors = {};
                    //reset errors

                    this.$http.post(this.updateUrl, data).then(function(response){
                        //success
                        console.log('success => ',response);
                        if(response.body.success==1)
                        {
                            this.financial_accounts = response.body.data;
                            this.showModal = false;
                            return true;
                        }
                        return false;
                    }, function(response){
                        //failed
                        console.log('failed => ',response);
                        this.errors = response.body;
                        window.scrollTo(0, 0);
                    });
                }
            }// end of if cheking for seleted_account_type
        }, //end of saveFinclosure

        deleteFinclosure: function(id, index){
            console.log(id, ' -- ', index);
            this.$http.post(this.deleteUrl, {financial_account_id:id}).then(function(response){
                //success
                console.log('success => ', response);
            }, function(response){
                //failed
                console.log('failed => ', response);
                errors = response.body;
            });
        }
    }
    });
</script>
@stop