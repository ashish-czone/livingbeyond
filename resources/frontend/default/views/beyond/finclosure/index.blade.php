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
                    <tr v-for="(account, index) in modelList">
                        <td>@{{ index+1 }}</td>
                        <td>@{{ account.type }}</td>
                        <td>@{{ account.account_number }}</td>
                        <td>@{{ account.holder_name }}</td>
                        <td><a @click="editAccount({HOLDINGACCOUNT: account.financial_account_id}, index)">update</a></td>
                        <td><a @click="confirmDelete(index)">delete</a></td>
                    </tr>
                    <tr v-if="!modelList.length">
                        <td colspan="6">
                            Records not found
                        </td>
                    </tr>
                    </tbody>
                </table>
                <div class="col-md-2 nopadding">
                    <div class="form-group">
                        <button type="button" class="btn btn-default btn-block"  @click="showPopUp">Add New</button>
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


                        <div>
                            <form method="POST" class="form-horizontal" @submit.prevent="save(model.financial_account_id)" v-if="modalTitle != 'Delete Account'">
                                <div class="col-md-12">
                                    <h3 class="heading">HOLDING ACCOUNTS</h3>
                                </div>

                                <div v-if="!model.financial_account_id">

                                    <div class="text-center col-md-3">
                                        <h4 class=" text-center form-heading-top">
                                            <input v-model="model.type" type="radio" value="bank_account" id="bank_account"><label for="bank_account">Bank Accounts</label>
                                        </h4>
                                    </div>

                                    <div class="text-center col-md-3">
                                        <h4 class="form-heading-top">
                                            <input v-model="model.type" type="radio" value="demat_account" id="demat_account"><label for="demat_account">DEMAT Account</label>
                                        </h4>
                                    </div>

                                    <div class="text-center col-md-3">
                                        <h4 class="form-heading-top">
                                            <input id="mutual_fund" v-model="model.type" type="radio" value="mutual_fund"><label for="mutual_fund">Online Mutual Fund Investment Accounts</label>
                                        </h4>
                                    </div>

                                    <div class="text-center col-md-3">
                                        <h4 class="form-heading-top">
                                            <input id="lockers" v-model="model.type" type="radio" value="locker"><label for="lockers">LOCKERS/VAULTS</label>
                                        </h4>
                                    </div>

                                </div>


                                <?php echo view('beyond.finclosure.bank_accounts') ?>
                                <?php echo view('beyond.finclosure.demat_accounts') ?>
                                <?php echo view('beyond.finclosure.mutual_funds') ?>
                                <?php echo view('beyond.finclosure.lockers') ?>

                                <div class="form-group">

                                    <label class="control-label col-md-3">Joint Account Holders, if any:</label>
                                    <div class="col-md-9" v-for="(joint_account, index) in model.joint_account_holders">
                                        <input type="text" v-model="model.joint_account_holders[index].name">
                                        <button type="button" @click="removeJointAccount(joint_account.joint_account_id, index, 'bank')" class="btn btn-default">X</button>
                                    </div>

                                    <button type="button" @click="addJointAccount('bank')" class="btn btn-default">Add Detail</button>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3">Nominee Updated</label>
                                    <div class="col-md-9">
                                        <label class="checkbox-inline"><input type="radio" value="1"> YES</label>
                                        <label class="checkbox-inline"><input type="radio" value="0"> NO</label>
                                        <div v-for="(nominee,index) in model.nominees">
                                            <input type="text" v-model="model.nominees[index].name"><button type="button" @click="removeNominee(nominee.nominee_id, index, 'bank')" class="btn btn-default">X</button>
                                        </div>
                                        <button type="button" @click="addNominee('bank')" class="btn btn-default">Add Detail</button>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-default btn-block js-submit">Submit</button>
                                        <button type="button" @click="showModal=false; index = ''" class="btn btn-default btn-block js-submit">Cancel</button>

                                    </div>
                                </div>
                            </form>
                        </div>


                        <div class="btn-group" v-if="modalTitle=='Delete Account'">
                            <div >
                                <label class="control-label"> Are you sure want to delete this account.
                                </label>

                                <button class="btn btn-default" @click="remove" > Ok</button>
                                <button class="btn btn-default" @click.prevent="showModal = false; index = ''" > Cancel</button>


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

    var gridMixin = {
        created: function(){
            console.log('mixin');
        },
        methods: {
            reset: function(){
                //this.model = {};
            },
            showPopUp: function () {
                this.reset();
                this.modalTitle = 'Add Account';
                this.showModal=true;

            },

            save: function(id){
                this.errors = {};
                //reset errors

                var url = id ? this.routeUrl(this.$options.updateUrl, {HOLDINGACCOUNT: id}) : this.$options.saveUrl;

                this.$http.post(url, this.model).then(function(response){
                    //success
                    console.log('success => ',response);
                    if(response.body.success==1)
                    {
                        if(id)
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

                this.errors = {};
                this.modalTitle = 'Edit';
                var url = this.routeUrl(this.$options.editUrl, params);

                this.index = index;
                this.$http.get(url).then(function(response) {
                    this.model = response.body.financial_account;
                    this.showModal = true;
                    switch(this.model.type)
                    {
                        case 'bank_account':
                            this.model.name = this.model.bank_account[0].name;
                            this.model.address = this.model.bank_account[0].address;
                            this.model.contact = this.model.bank_account[0].contact;
                            this.model.email = this.model.bank_account[0].email;
                            this.model.account_type = this.model.bank_account[0].account_type;
                            this.model.ifsc = this.model.bank_account[0].ifsc;
                            break;
                        case 'demat_account':
                            this.model.depository = this.model.demat_account[0].depository;
                            this.model.depository_participant = this.model.demat_account[0].depository_participant;
                            this.model.depository_participant_id = this.model.demat_account[0].depository_participant_id;
                            break;
                        case 'mutual_fund':
                            this.model.organisation_name = this.model.mutual_fund[0].organisation_name;
                            break;
                        case 'locker':
                            this.model.bank_model_agency = this.model.locker[0].bank_model_agency;
                            this.model.address = this.model.locker[0].address;
                            break;
                    }

                }, function (response){
                    console.log("Error: ", response);
                })

            },

            remove: function(){
                id = this.modelList[this.index].financial_account_id;
                var url = this.routeUrl(this.$options.deleteUrl, {HOLDINGACCOUNT: id});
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
            addJointAccount: function () {
                if(!this.model.joint_account_holders)
                {
                    this.$set(this.model, 'joint_account_holders', [{name:''}]);
                }
                else {
                    this.model.joint_account_holders.push({name: ''});
                }

            }, //end of addJointAccount

            removeJointAccount: function (id = 0, index) {

                this.model.joint_account_holders.splice(index, 1);
                   if(id)
                   {
                      if(!this.model.delete_joint_account_holders)
                      {
                         this.$set(this.model, 'delete_joint_account_holders', []);
                          this.model.delete_joint_account_holders.push(id);
                      }
                      else {
                          this.model.delete_joint_account_holders.push(id);
                      }

                   }

            }, // end of removeJointAccount

            addNominee: function () {

                if(!this.model.nominees)
                {
                    this.$set(this.model, 'nominees', [{name:''}]);
                }
                else {
                    this.model.nominees.push({name: ''});
                }

            }, //end of addNominee

            removeNominee: function (id = 0, index) {

                this.model.nominees.splice(index, 1);
                  if(id)
                  {
                      if(!this.model.delete_nominees)
                      {
                          this.$set(this.model, 'delete_nominees', []);
                          this.model.delete_nominees.push(id);
                      }
                      else {
                          this.model.delete_nominees.push(id);
                      }
                  }

            }, // end of removeNominee


        }
    };

    var gridComponent = Vue.extend({
        mixins: [gridMixin]
    })
    var app = new gridComponent({
        el: '#financialAccounts',
        data: {
            modelList: {!! $financialAccounts !!},
            model: {
                type: 'bank_account'
            },

            showModal: false,
            errors: {},
            //model.type: 'bank_account'
        },
        updateUrl: '{{route("finclosure.update", "HOLDINGACCOUNT")}}',
        deleteUrl: '{{ route("finclosure.delete", "HOLDINGACCOUNT") }}',
        editUrl: '{{ route("finclosure.edit", "HOLDINGACCOUNT") }}',
        saveUrl: '{{ route("finclosure.save") }}',
        methods:{
            editAccount: function (params, index) {

                //this.model.type = this.modelList[index].type;
                this.edit(params, index);
                this.modalTitle = 'Edit Account';
            },
        confirmDelete: function(index){
            this.index=index;
            this.modalTitle="Delete Account";
            this.showModal=true;


        },//end of confirmDelete
        }

    });
    /*var app = new Vue({
        el: '#financialAccounts',
        data: {
            financial_accounts: {!! $financialAccounts !!},
        financial_account: '',
        showModal: false,
        errors: {},
        model.type: '',
        joint_account_holders:[],
        delete_joint_account_holders:[],
        nominees:[],
        delete_nominess:[]},
        demat_account: {joint_account_holders:[],delete_joint_account_holders:[], nominees:[], delete_nominess:[]},
        mutual_fund: {nominees:[], delete_nominess:[]},
        locker: {nominees:[], delete_nominess:[]},
        updateUrl: '{{route("finclosure.update", "HOLDINGACCOUNT")}}',
        deleteUrl: '{{ route("finclosure.delete", "HOLDINGACCOUNT") }}',
        editUrl: '{{ route("finclosure.edit", "HOLDINGACCOUNT") }}',
        saveUrl: '{{ route("finclosure.save") }}',
        bank_radio: 0,
        demat_radio: 0,
        mutual_radio: 0,
        locker_radio: 0,
        index: '',
    },
    methods:{
        clearitup: function(){
            this.bank_account= {joint_account_holders:[],delete_joint_account_holders:[], nominees:[], delete_nominess:[]}
            this.demat_account= {joint_account_holders:[],delete_joint_account_holders:[], nominees:[], delete_nominess:[]}
            this.mutual_fund={nominees:[], delete_nominess:[]}
            this.locker={nominees:[], delete_nominess:[]}
            this.model.type= '',
                this.errors ={}
        },

        showPopUp: function () {
            this.clearitup();
            this.modalTitle = 'Add Account';
            this.showModal=true;

        },
        editFinclosure: function(id, index){
            this.errors = {}
            var url = this.routeUrl(this.editUrl, {HOLDINGACCOUNT: id});
            this.index=index;
            this.$http.get(url).then(function(response){
                //success
                console.log('success => ', response);
                if(response.body.success==1)
                {
                    this.financial_account = response.body.financial_account;
                    this.model.type = this.financial_account.type;
                    switch(this.model.type)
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
            if (this.model.type) {
                var data    =   0;
                var id = 0;
                switch(this.model.type)
                {
                    case 'bank_account':
                        this.bank_account.type = this.model.type;
                        data = this.bank_account;
                        id = this.bank_account.financial_account_id;
                        break;
                    case 'demat_account':
                        this.demat_account.type = this.model.type;
                        data = this.demat_account;
                        id = this.demat_account.financial_account_id;
                        break;
                    case 'mutual_fund':
                        this.mutual_fund.type = this.model.type;
                        data = this.mutual_fund;
                        id = this.mutual_fund.financial_account_id;
                        break;
                    case 'locker':
                        this.locker.type = this.model.type;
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
                            this.financial_accounts[this.index] = response.body.data;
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
            var id= this.financial_accounts[this.index].financial_account_id;
            var url = this.routeUrl(this.deleteUrl, {HOLDINGACCOUNT: id});
            console.log(url);
            this.$http.post(url).then(function(response){
                //success
                console.log('success => ', response);
                if(response.body.success==1)
                {
                    this.financial_accounts.splice(this.index, 1);
                    this.index = '';
                    this.showModal = false;
                }
            }, function(response){
                //failed
                console.log('failed => ', response);
                errors = response.body;
            });
        },

        confirmDelete: function(index){
            this.index=index;
            this.modalTitle="Delete Account";
            this.showModal=true;

        },//end of confirmDelete

        saveFinclosure: function () {
            if (this.model.type) {
                var data    =   0;
                switch(this.model.type)
                {
                    case 'bank_account':
                        this.bank_account.type = this.model.type;
                        data = this.bank_account;
                        break;
                    case 'demat_account':
                        this.demat_account.type = this.model.type;
                        data = this.demat_account;
                        break;
                    case 'mutual_fund':
                        this.mutual_fund.type = this.model.type;
                        data = this.mutual_fund;
                        break;
                    case 'locker':
                        this.locker.type = this.model.type;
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
                            this.financial_accounts.push(response.body.data);
                            this.showModal = false;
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
                        this.bank_account.delete_nominees.push(id);
                    }
                    break;
                case 'demat':
                    this.demat_account.nominees.splice(index, 1);
                    if(id)
                    {
                        this.demat_account.delete_nominees.push(id);
                    }
                    break;
                case 'mutual':
                    this.mutual_fund.nominees.splice(index, 1);
                    if(id)
                    {
                        this.mutual_fund.delete_nominees.push(id);
                    }
                    break;
                case 'locker':
                    this.locker.nominees.splice(index, 1);
                    if(id)
                    {
                        this.locker.delete_nominees.push(id);
                    }
                    break;
            }
        }, // end of removeNominee

        addJointAccount: function (appendTo) {

            switch (appendTo) {
                case 'bank':
                    //this.bank_account.joint_account_holders = this.bank_account.joint_account_holders instanceof Array  ? this.bank_account.joint_account_holders : [] ;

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
                        this.bank_account.delete_joint_account_holders.push(id);
                    }
                    break;
                case 'demat':
                    this.demat_account.joint_account_holders.splice(index, 1);
                    if(id)
                    {
                        this.demat_account.delete_joint_account_holders.push(id);
                    }
                    break;
            }
        }, // end of removeJointAccount
    }
    });*/

    //# sourceURL=list_accounts.js
</script>
@stop