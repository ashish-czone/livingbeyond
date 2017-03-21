@extends('theme.layouts.inner_layout')
@section('content')

<script type="text/x-template" id="modal-template">
    <transition name="modal">
        <div class="modal-mask">
            <div class="modal-wrapper">
                <div class="modal-container">
                    <button type="button " class="close" aria-label="Close">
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
    <div class="container">
        <div class="row" id="financialAccounts">
            <?php
            //-- including common side menu
            echo view('core.users.side_menu');
            //--
            ?>

            <div class="col-md-9">
                <section class="form-heading">
                    <h4 class="text-center">HOLDING ACCOUNTS</h4>
                </section>
                <table class="table table-bordered table-responsive">
                    <thead>
                    <tr class="active">
                        <th>Sno</th>
                        <th>Institution Name</th>
                        <th>Account Type</th>
                        <th>Account Number</th>
                        <th>Update</th>
                        <th>Delete</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr v-for="(account, index) in modelList">
                        <td>@{{ index+1 }}</td>
                        <td>@{{ account.institution_name }}</td>
                        <td>@{{ accountTypes[account.type] }}</td>
                        <td>@{{ account.account_number }}</td>
                        <td><a  href="#" @click="editAccount({HOLDINGACCOUNT: account.financial_account_id}, index)">update</a></td>
                        <td><a href="#" @click="confirmDelete(index)"><i class="fa fa-trash-o"></i> </a></td>
                    </tr>
                    <tr v-if="!modelList.length">
                        <td colspan="5">
                            Records not found
                        </td>
                    </tr>
                    </tbody>
                </table>
                <div class="col-md-2 nopadding">
                    <div class="form-group">
                        <button type="button" class="btn btn-default btn-block"  @click="callShowPopUp">Add New</button>
                    </div>
                </div>


            <!--POPUP CODE START---->
            <div class="col-md-9">
                <modal v-if="showModal">

                    <h4 slot="header" class="text-center">@{{ modalTitle }}</h4>

                    <div slot="body">

                        <div v-if="errors">
                            <div v-for="(error,index) in errors">
                                <p v-if="error" class="alert alert-danger"> @{{ error[0] }} <a href="#" class="close" data-dismiss="alert">&times;</a></p>
                            </div>
                        </div>

                            <form method="POST" class="form-horizontal" @submit.prevent="saveFinclosure(model.financial_account_id)" v-if="modalTitle!='Delete Account'">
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

                                            <div class="form-group">
                                                        <label class="control-label col-md-4" for="jointaccount">Joint Account Holders, if any:</label>
                                                        <div class="col-md-8">
                                                            <div class="input-group">
                                                                <input type="text" class="form-control form-add" id="jointaccount" placeholder="Joint Account Holders, if any:">
                                                        <span class="input-group-btn">
                                                            <button type="button" @click="addRow('joint_account_holders')" class="btn btn-default btn-adddetail"><i class="fa fa-plus" aria-hidden="true"></i></button>
                                                        </span>
                                                            </div>
                                                        </div>
                                                    </div>

                                            <div class="form-group" v-for="(joint_account, index) in model.joint_account_holders">
                                                <div class="col-md-offset-4 col-md-8">
                                                    <div class="input-group">
                                                        <input type="text" v-model="model.joint_account_holders[index].name" class="form-control form-add" placeholder="Joint Account Holders, if any:">
                                                        <span class="input-group-btn"><button type="button" @click="removeRow(joint_account.joint_account_id, index, 'joint_account_holders')" class="btn btn-default btn-cancle"><i class="fa fa-minus" aria-hidden="true"></i></button></span></div>
                                                </div>
                                            </div>

                                        </div>


                                        <div class="form-group">
                                                    <label class="control-label col-md-4" for="nomineeupdate">Nominee Updated:</label>
                                                    <div class="col-md-8">
                                                        <div class="input-group">
                                                            <input type="text" class="form-control form-add" id="nomineeupdate" placeholder="Nominee Updated:">
                                                    <span class="input-group-btn">
                                                        <button type="button" @click="addRow('nominees', {name: ''})" class="btn btn-default btn-adddetail"><i class="fa fa-plus" aria-hidden="true"></i></button>
                                                    </span>
                                                        </div>
                                                    </div>
                                                </div>

                                            <div v-for="(nominee,index) in model.nominees" class="form-group">
                                            <div class="col-md-offset-4 col-md-8">
                                                <div class="input-group">
                                                    <input type="text" v-model="model.nominees[index].name" class="form-control form-add" placeholder="Nominee Updated:">
                                                    <span class="input-group-btn"><button type="button" @click="removeRow(nominee.nominee_id, index, 'nominees')" class="btn btn-default btn-cancle"><i class="fa fa-minus"></i> </button></span>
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
                                        </div></div>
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

    </div>
</section>

@stop
@section('script')
<script src="<?php echo asset('frontend/js/mixins/mixins.js'); ?>"></script>
<script>

    Vue.component('modal', {
        template: '#modal-template'
    })

    var gridComponent = Vue.extend({
        mixins: [gridMixin]
    });

    defaultModel = function() {
       return {
            type: 'bank_account',
                bank_account
        :
            {
            }
        ,
            demat_account:{
                depository:''
            }
        ,
            mutual_fund:{
            }
        ,
            locker:{
            }
        ,
            delete_joint_account_holders:[],
                delete_nominees
        :
            [],
        };
    }

    var app = new gridComponent({
        el: '#financialAccounts',
        data: {
            modelList: {!! $financialAccounts !!},
            model: $.extend({}, {}, defaultModel),
            defaultModel: defaultModel,
            accountTypes: {!! json_encode($accountTypes) !!},
            showModal: false,
            errors: {},
            index:'',
            modalTitle:'',

            //model.type: 'bank_account'
        },
        updateUrl: '{{route("finclosure.update", "HOLDINGACCOUNT")}}',
        deleteUrl: '{{ route("finclosure.delete", "HOLDINGACCOUNT") }}',
        editUrl: '{{ route("finclosure.edit", "HOLDINGACCOUNT") }}',
        saveUrl: '{{ route("finclosure.save") }}',
        methods:{
            callShowPopUp: function(){
                this.modalTitle = 'Add Account';
                this.showPopUp();
            },

            editAccount: function (params, index) {

                //this.model.;
                this.edit(this.$options.editUrl,params, index);
                this.modalTitle = 'Edit Account';
                this.showModal = true;
            },
        confirmDelete: function(index){
            this.index=index;
            this.modalTitle="Delete Account";
            this.showModal=true;
        },//end of confirmDelete

        saveFinclosure(financial_account_id)
        {
            var url = financial_account_id ? this.routeUrl(this.$options.updateUrl, {HOLDINGACCOUNT: financial_account_id}) : this.$options.saveUrl;
            this.save(url);
        },

        deleteFinclosure()
        {
            var financial_account_id = this.modelList[this.index].financial_account_id;
            var url = financial_account_id ? this.routeUrl(this.$options.deleteUrl, {HOLDINGACCOUNT: financial_account_id}) : '';
            this.remove(url);
        },

        addRow: function (property) {
            if(!this.model[property])
            {
                this.$set(this.model, property, [{name:''}]);
            }
            else {
                this.model[property].push({name: ''});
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

    //# sourceURL=list_accounts.js
</script>
@stop