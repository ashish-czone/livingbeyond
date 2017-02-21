@extends('theme.layouts.inner_layout')
@section('content')

<section id="login">
    <div class="container">
        <div class="row" id="user-details-grid">
            <?php
            //-- including common side menu
            echo view('core.users.side_menu');
            //--
            ?>

            <div class="col-md-9" id="finclosure">

                <div v-if="errors">
                    <div v-for="(error,index) in errors">
                        <p v-if="error"> @{{ error[0] }}</p>
                    </div>
                </div>

                <form method="POST" class="form-horizontal" @submit.prevent="saveFinclosure">
                    <div class="col-md-12"> <h3 class="heading">HOLDING ACCOUNTS</h3></div>
                    <!--<div>
                        <label>Choose Account Type</label>
                        <select>
                            <option>Bank Account</option>
                            <option>Demat Account</option>
                            <option>Onlie Invetment/Mutual Fands</option>
                            <option>Lockers</option>
                        </select>
                    </div>-->
                        @include('beyond.finclosure.bank_accounts')
                        @include('beyond.finclosure.demat_accounts')
                        @include('beyond.finclosure.mutual_funds')
                        @include('beyond.finclosure.lockers')

                    <div class="col-md-3">
                        <div class="form-group">
                            <button type="submit" class="btn btn-default btn-block js-submit">Submit</button>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
</section>

@stop
@section('script')

<script>
   var app = new Vue({
       el:'#finclosure',
       data: {
           save_url: '{!! route('finclosure.save'); !!}',
           selected_account_type: '',
           bank_account: {name:'', address:'', contact:'', email:'', account_number:'', holder_name:'', account_type:'', ifsc:'', joint_account_holders:[], nominees:[]},
           demat_account: {depository:'', depository_participant:'', depository_participant_id:'' , account_number:'', holder_name:'', joint_account_holders:[], nominees:[]},
           mutual_fund: {organisation_name:'', account_number:'', nominees:[]},
           locker: {bank_locker_agency:'', account_number:'', address:'', nominees:[]},
           bank_radio: 0,
           demat_radio: 0,
           mutual_radio: 0,
           locker_radio: 0,
           errors: {},

       }, //end of data

       methods: {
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
                       this.$http.post(this.save_url, data).then(function(response){
                           //success
                           console.log('success => ',response);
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
                       break;
                   case 'demat':
                       this.demat_account.nominees.splice(index, 1);
                       break;
                   case 'mutual':
                       this.mutual_fund.nominees.splice(index, 1);
                       break;
                   case 'locker':
                       this.locker.nominees.splice(index, 1);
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
               switch (from) {
                   case 'bank':
                       this.bank_account.joint_account_holders.splice(index, 1);
                       break;
                   case 'demat':
                       this.demat_account.joint_account_holders.splice(index, 1);
                       break;
               }
           }, // end of removeJointAccount
       }// end of methods
   });

    //# sourceURL=finclosure.js
</script>

@stop
<!-----DOCUMENT END------>