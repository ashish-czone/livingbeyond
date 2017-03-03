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
                            <h4 class="text-center">ADD HOLDING ACCOUNT</h4>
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
                    <h4 class="text-center">ADD HOLDING ACCOUNT</h4>
                </section>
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
                        <td>@{{ accountTypes[account.type] }}</td>
                        <td>@{{ account.account_number }}</td>
                        <td>@{{ account.holder_name }}</td>
                        <td><a @click="editAccount({HOLDINGACCOUNT: account.financial_account_id}, index)" href="#">update</a></td>
                        <td><a @click="confirmDelete(index)" href="#"><i class="fa fa-fw fa-trash-o"></i></a></td>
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

                                <p v-if="error" class="alert alert-danger"> <a href="#" class="close" data-dismiss="alert">&times;</a>@{{ error[0] }}</p>
                            </div>
                        </div>


                        <div>
                            <form method="POST" class="form-horizontal" @submit.prevent="saveFinclosure(model.financial_account_id)" v-if="modalTitle != 'Delete Account'">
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
                                                            <input id="lockers" v-model="model.type" type="radio" value="locker"><label for="lockers">Lockers/ Vaults</label>
                                                        </label>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label class="radio-inline">
                                                            <input id="mutual_fund" v-model="model.type" type="radio" value="mutual_fund"><label for="mutual_fund">Mutual Fund</label>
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
                                                <div  v-if="model.type=='bank_account' || model.type=='demat_account'">

                                                    <div class="form-group" v-for="(joint_account, index) in model.joint_account_holders">
                                                        <div class="col-md-offset-4 col-md-8">
                                                            <div class="input-group">
                                                                <input type="text" v-model="model.joint_account_holders[index].name" class="form-control form-add" placeholder="Joint Account Holders, if any:">
                                                                <span class="input-group-btn"><button type="button" @click="removeRow(joint_account.joint_account_id, index, 'joint_account_holders')" class="btn btn-default btn-cancle"><i class="fa fa-minus" aria-hidden="true"></i></button></span></div>
                                                        </div>
                                                    </div>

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

                                                </div>
                                                <!--<label class="checkbox-inline"><input type="radio" value="1"> YES</label>
                                                <label class="checkbox-inline"><input type="radio" value="0"> NO</label>-->
                                                <div v-for="(nominee,index) in model.nominees" class="form-group">
                                                    <div class="col-md-offset-4 col-md-8">
                                                        <div class="input-group">
                                                            <input type="text" v-model="model.nominees[index].name" class="form-control form-add" placeholder="Nominee Updated">
                                                            <span class="input-group-btn"><button type="button" @click="removeRow(nominee.nominee_id, index, 'nominees')" class="btn btn-default btn-cancle"><i class="fa fa-minus" aria-hidden="true"></i></button></span>
                                                        </div>
                                                    </div>
                                                </div>


                                                <div class="form-group">
                                                    <label class="control-label col-md-4" for="nomineeupdate">Nominee Updated</label>
                                                    <div class="col-md-8">
                                                        <div class="input-group">
                                                            <input type="text" class="form-control form-add" id="nomineeupdate" placeholder="Nominee Updated">
                                                    <span class="input-group-btn">
                                                        <button type="button" @click="addRow('nominees')" class="btn btn-default btn-adddetail"><i class="fa fa-plus" aria-hidden="true"></i></button>
                                                    </span>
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



                            <div class="btn-group" v-if="modalTitle=='Delete Account'">
                                <div >
                                    <label class="control-label"> Are you sure want to delete this account.
                                    </label>

                                    <button class="btn btn-default" @click="deleteFinclosure" > Ok</button>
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
                this.model = $.extend({}, {}, this.defaultModel);
            },
            showPopUp: function () {
                this.errors={};
                this.reset();
                this.modalTitle = 'Add Holding Account';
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
        type: 'bank_account',
        bank_account:{},
        demat_account:{},
        mutual_fund:{},
        locker:{},
        delete_joint_account_holders:[],
        delete_nominees:[],
    };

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
            editAccount: function (params, index) {

                //this.model.;
                this.edit(params, index);
                this.modalTitle = 'Edit Account';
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
            this.delete(url);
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