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
                        <td><a @click="confirmDelete(account.financial_account_id, index)">delete</a></td>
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
                        <button type="button" class="btn btn-default btn-block"  @click="callAddForm">Add New</button>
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

                        <div v-if="!showAddForm">
                            <form method="POST" @submit.prevent="updateFinclosure" class="form-horizontal" v-if="id_to_delete==0">

                                <div class="form-group">
                                    <label class="control-label col-md-4">Account Type</label>
                                    <div class="col-md-8">
                                        <p v-if="selected_account_type=='bank_account'">
                                            Bank Accounts
                                        </p>
                                        <p v-else-if="selected_account_type=='demat_account'">
                                            DEMAT Account
                                        </p>
                                        <p v-else-if="selected_account_type=='mutual_fund'">
                                            Online Mutual Fund Investment Accounts
                                        </p>
                                        <p v-else-if="selected_account_type=='locker'">
                                            LOCKERS/VAULTS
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
                        </div>


                        <div v-if="showAddForm">
                            <form method="POST" class="form-horizontal" @submit.prevent="saveFinclosure">
                                <div class="col-md-12">
                                    <h3 class="heading">HOLDING ACCOUNTS</h3>
                                </div>
                                <div class="text-center col-md-3">
                                    <h4 class=" text-center form-heading-top">
                                        <input v-model="selected_account_type" type="radio" value="bank_account" id="bank_account"><label for="bank_account">Bank Accounts</label>&nbsp;
                                    </h4>
                                </div>

                                <div class="text-center col-md-3">
                                    <h4 class="form-heading-top">
                                        <input v-model="selected_account_type" type="radio" value="demat_account" id="demat_account"><label for="demat_account">DEMAT Account</label>
                                    </h4>
                                </div>

                                <div class="text-center col-md-3">
                                    <h4 class="form-heading-top">
                                        <input id="mutual_fund" v-model="selected_account_type" type="radio" value="mutual_fund"><label for="mutual_fund">Online Mutual Fund Investment Accounts</label>
                                    </h4>
                                </div>

                                <div class="text-center col-md-3">
                                    <h4 class="form-heading-top">
                                        <input id="lockers" v-model="selected_account_type" type="radio" value="locker"><label for="lockers">LOCKERS/VAULTS</label>
                                    </h4>
                                </div>

                                <?php echo view('beyond.finclosure.bank_accounts') ?>
                                <?php echo view('beyond.finclosure.demat_accounts') ?>
                                <?php echo view('beyond.finclosure.mutual_funds') ?>
                                <?php echo view('beyond.finclosure.lockers') ?>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-default btn-block js-submit">Submit</button>
                                        <button type="button" @click="callAddForm" class="btn btn-default btn-block js-submit">Cancel</button>

                                    </div>
                                </div>
                            </form>
                        </div>


                        <div class="btn-group" v-if="id_to_delete">
                            <div >
                                <label class="control-label"> Are you sure want to delete this account.
                                </label>

                                <button class="btn btn-default" @click="deleteFinclosure" > Ok</button>
                                <button class="btn btn-default" @click.prevent="showModal = false; id_to_delete = 0; index = ''" > Cancel</button>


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
        bank_account: {},
        demat_account: {},
        mutual_fund: {},
        locker: {},
        updateUrl: '{{route("finclosure.update", "HOLDINGACCOUNT")}}',
        deleteUrl: '{{ route("finclosure.delete", "HOLDINGACCOUNT") }}',
        editUrl: '{{ route("finclosure.edit", "HOLDINGACCOUNT") }}',
        saveUrl: '{{ route("finclosure.save") }}',
        bank_radio: 0,
        demat_radio: 0,
        mutual_radio: 0,
        locker_radio: 0,
        id_to_delete: 0,
        index: '',
        showAddForm: false,
    },
    methods:{
        editFinclosure: function(id, index){
            console.log(this.editUrl+''+id);
            var url = this.routeUrl(this.editUrl, {HOLDINGACCOUNT: id});
            this.$http.get(url).then(function(response){
                //success
                console.log('success => ', response);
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
                var id = 0;
                switch(this.selected_account_type)
                {
                    case 'bank_account':
                        this.bank_account.type = this.selected_account_type;
                        data = this.bank_account;
                        id = this.bank_account.financial_account_id;
                        break;
                    case 'demat_account':
                        this.demat_account.type = this.selected_account_type;
                        data = this.demat_account;
                        id = this.demat_account.financial_account_id;
                        break;
                    case 'mutual_fund':
                        this.mutual_fund.type = this.selected_account_type;
                        data = this.mutual_fund;
                        id = this.mutual_fund.financial_account_id;
                        break;
                    case 'locker':
                        this.locker.type = this.selected_account_type;
                        data = this.locker;
                        id = this.locker.financial_account_id;
                        break;
                }

                if(data && id)
                {
                    this.errors = {};
                    //reset errors

                    if(id){
                        var url = this.routeUrl(this.updateUrl, {HOLDINGACCOUNT: id});
                    }

                    this.$http.post(url, data).then(function(response){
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

        deleteFinclosure: function(){

            this.$http.post(this.deleteUrl, {financial_account_id:this.id_to_delete}).then(function(response){
                //success
                console.log('success => ', response);
                if(response.body.success==1)
                {
                    this.financial_accounts.splice(this.index, 1);
                    this.id_to_delete = 0;
                    this.index = '';
                }
            }, function(response){
                //failed
                console.log('failed => ', response);
                errors = response.body;
            });
        },

        confirmDelete: function(id,index){
            this.id_to_delete = id;
            this.index=index;
            this.modalTitle="Delete Account";
            this.showModal=true;

        },//end of confirmDelete

        callAddForm: function(){
            this.modalTitle = 'Add Account';
            this.showModal = this.showModal ? false : true;
            this.showAddForm = this.showAddForm ? false : true;
            this.selected_account_type = '';
            this.bank_account = {};

            this.demat_account = {};

            this.mutual_fund = {};
            this.locker = {};

        },

        saveFinclosure: function () {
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

                    this.$http.post(this.saveUrl, data).then(function(response){
                        //success
                        console.log('success => ',response);
                        if(response.body.success==1)
                        {
                            this.financial_accounts = response.body.data;
                        }
                    }, function(response){
                        //failed
                        console.log('failed => ',response);
                        this.errors = response.body;
                        window.scrollTo(0, 0);
                    });
                }
            }
        }, //end of saveFinclosure

        addNominee: function (appendTo) {
            switch (appendTo) {
                case 'bank':
                    this.bank_radio ? this.bank_account.nominees.push({name: ''}) : '';
                    break;
                case 'demat':
                    this.demat_radio ? this.demat_account.nominees.push({name: ''}) : '';
                    break;
                case 'mutual':
                    this.mutual_radio ? this.mutual_fund.nominees.push({name: ''}) : '';
                    break;
                case 'locker':
                    this.locker_radio ? this.locker.nominees.push({name: ''}) : '';
                    break;
            }
        }, //end of addNominee

        removeNominee: function (id, index, from) {
            switch (from) {
                case 'bank':
                    this.bank_account.nominees.splice(index, 1);
                    if(id)
                    {
                        this.bank_account.delete_nominees = this.bank_account.delete_nominees instanceof Array  ? this.bank_account.delete_nominees : [] ;
                        this.bank_account.delete_nominees.push(id);
                    }
                    break;
                case 'demat':
                    this.demat_account.nominees.splice(index, 1);
                    if(id)
                    {
                        this.demat_account.delete_nominees = this.demat_account.delete_nominees instanceof Array  ? this.demat_account.delete_nominees : [] ;
                        this.demat_account.delete_nominees.push(id);
                    }
                    break;
                case 'mutual':
                    this.mutual_fund.nominees.splice(index, 1);
                    if(id)
                    {
                        this.mutual_fund.delete_nominees = this.mutual_fund.delete_nominees instanceof Array  ? this.mutual_fund.delete_nominees : [] ;
                        this.mutual_fund.delete_nominees.push(id);
                    }
                    break;
                case 'locker':
                    this.locker.nominees.splice(index, 1);
                    if(id)
                    {
                        this.locker.delete_nominees = this.locker.delete_nominees instanceof Array  ? this.locker.delete_nominees : [] ;
                        this.locker.delete_nominees.push(id);
                    }
                    break;
            }
        }, // end of removeNominee

        addJointAccount: function (appendTo) {

            switch (appendTo) {
                case 'bank':
                    this.bank_account.joint_account_holders.push({name: ''});
                    break;
                case 'demat':
                    this.demat_account.joint_account_holders.push({name: ''});
                    break;
            }

        }, //end of addJointAccount

        removeJointAccount: function (id, index, from) {
            console.log('id- ', id, ' ind- ', index, ' from- ', from);
            switch (from) {
                case 'bank':
                    this.bank_account.joint_account_holders.splice(index, 1);
                    if(id)
                    {
                        this.bank_account.delete_joint_account_holders = this.bank_account.delete_joint_account_holders instanceof Array  ? this.bank_account.delete_joint_account_holders : [] ;
                        this.bank_account.delete_joint_account_holders.push(id);
                    }
                    break;
                case 'demat':
                    this.demat_account.joint_account_holders.splice(index, 1);
                    if(id)
                    {
                        this.demat_account.delete_joint_account_holders = this.demat_account.delete_joint_account_holders instanceof Array  ? this.demat_account.delete_joint_account_holders : [] ;
                        this.demat_account.delete_joint_account_holders.push(id);
                    }
                    break;
            }
        }, // end of removeJointAccount
    }
    });

    //# sourceURL=list_accounts.js
</script>
@stop