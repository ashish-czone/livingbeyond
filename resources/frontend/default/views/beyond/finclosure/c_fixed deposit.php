@extends('frontend.layouts.inner_layout')
@section('content')

<section id="login">
    <div class="container">
        <div class="row" id="user-details-grid">
            <?php
            //-- including common side menu
            echo view('users.side_menu');
            //--
            ?>
            <div class="col-md-9">
                <form method="POST" class="form-horizontal" @submit.prevent="saveObject">
                    <fieldset>
                        <div class="row">
                            <div class="col-md-12"> <h3 class="heading">C-Third</h3>
                            </div>
                            <div class="col-md-12">
                                <div class="text-center">
                                    <h4 class=" text-center form-heading-top">Fixed Deposits:</h4>
                                </div>
                            </div>
                            <div class="form-group margin-top">
                                <label class="control-label col-md-3">Name of the Bank:</label>
                                <div class="col-md-9">
                                    <select class="form-control">
                                        <option>Select Service Provider Type:</option>
                                        <option>Savings</option>
                                        <option>Current</option>
                                        <option>Overdraft</option>
                                        <option>Cash Credit</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3">Certificate/Deposit No:</label>
                                <div class="col-md-9">
                                    <input type="text" name="Certificate/Deposit No" placeholder="Certificate/Deposit No:" class="form-control">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3">Name of Deposit Holder:</label>
                                <div class="col-md-9">
                                    <input type="text" name="Name of Deposit Holder" placeholder="Name of Deposit Holder" class="form-control">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3">Date of Maturity:</label>
                                <div class="col-md-9">
                                    <input type="text" name="Date of Maturity" placeholder="Date of Maturity:" class="form-control">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3">Nominee Updated</label>
                                <div class="col-md-9">
                                    <label class="checkbox-inline"><input type="checkbox"> YES</label>
                                    <label class="checkbox-inline"><input type="checkbox"> NO</label>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3">Amount:</label>
                                <div class="col-md-9">
                                    <input type="text" name="Amount" placeholder="Amount:" class="form-control">
                                </div>
                            </div>
                            <div class="form-group margin-top">
                                <label class="control-label col-md-3">Name of the Bank:</label>
                                <div class="col-md-9">
                                    <select class="form-control">
                                        <option>Select Service Provider Type:</option>
                                        <option>Savings</option>
                                        <option>Current</option>
                                        <option>Overdraft</option>
                                        <option>Cash Credit</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </fieldset>

                    <fieldset>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="text-center">
                                    <h4 class=" text-center form-heading-top">Corporate Deposits:</h4>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3">
                                    Mode:
                                </label>
                                <div class="col-md-9">
                                    <select class="form-control">
                                        <option>Select Service Provider Type:</option>
                                        <option>Savings</option>
                                        <option>Current</option>
                                        <option>Overdraft</option>
                                        <option>Cash Credit</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="Name of the Corporate">Name of the Corporate:</label>
                                <div class="col-md-9">
                                    <input type="text" id="Name of the Corporate" placeholder="Name of the Corporate:" class="form-control">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="Certificate/Deposit No">
                                    Certificate/Deposit No:
                                </label>
                                <div class="col-md-9">
                                    <div class="form-group multiple-form-group input-group">
                                        <div class="input-group-btn input-group-select">
                                            <input type="hidden" class="input-group-select-val" name="Certificate/Deposit No" value="Certificate/Deposit No" id="Certificate/Deposit No">
                                        </div>
                                        <input type="text" name="Certificate/Deposit No" class="form-control">
                        <span class="input-group-btn">
                            <button type="button" class="btn btn-success btn-add">+</button>
                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="Certificate Amount">
                                    Certificate Amount:
                                </label>
                                <div class="col-md-9">
                                    <div class="form-group multiple-form-group input-group">
                                        <div class="input-group-btn input-group-select">
                                            <input type="hidden" class="input-group-select-val" name="Certificate/Deposit No" value="Certificate/Deposit No" id="Certificate Amount">
                                        </div>
                                        <input type="text" name="Certificate/Deposit No" class="form-control">
                        <span class="input-group-btn">
                            <button type="button" class="btn btn-success btn-add">+</button>
                        </span>
                                    </div>
                                </div>

                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="Name of Deposit Holder"> Name of Deposit Holder:</label>
                                <div class="col-md-9">
                                    <input type="text" id="Name of Deposit Holder" placeholder="Name of Deposit Holder:" class="form-control">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3">Date of Booking:</label>
                                <div class="col-md-9">
                                    <input type="text" id="Date of Booking" placeholder="Date of Booking:" name="Date of Booking" class="form-control">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="Date of Maturity">Date of Maturity:</label>
                                <div class="col-md-9">
                                    <input type="text" id="Date of Maturity" name="Date of Maturity" placeholder="Date of Maturity:" class="form-control">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3">Nominee Updated</label>
                                <div class="col-md-9">
                                    <label class="checkbox-inline"><input type="checkbox"> YES</label>
                                    <label class="checkbox-inline"><input type="checkbox"> NO</label>
                                </div>
                            </div>
                        </div>
                    </fieldset>

                    <fieldset>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="text-center">
                                    <h4 class=" text-center form-heading-top">Bonds/Debentures:</h4>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3">
                                    Mode:
                                </label>
                                <div class="col-md-9">
                                    <select class="form-control">
                                        <option>Select Service Provider Type:</option>
                                        <option>Savings</option>
                                        <option>Current</option>
                                        <option>Overdraft</option>
                                        <option>Cash Credit</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="Name of the Corporate">Name of the Corporate:</label>
                                <div class="col-md-9">
                                    <input type="text" id="Name of the Corporate" placeholder="Name of the Corporate:" class="form-control">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="Certificate/Deposit No">
                                    Certificate/Deposit No:
                                </label>
                                <div class="col-md-9">
                                    <div class="form-group multiple-form-group input-group">
                                        <div class="input-group-btn input-group-select">
                                            <input type="hidden" class="input-group-select-val" name="Certificate/Deposit No" value="Certificate/Deposit No" id="Certificate/Deposit No">
                                        </div>
                                        <input type="text" name="Certificate/Deposit No" class="form-control">
                        <span class="input-group-btn">
                            <button type="button" class="btn btn-success btn-add">+</button>
                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="Certificate Amount">
                                    Certificate Amount:
                                </label>
                                <div class="col-md-9">
                                    <div class="form-group multiple-form-group input-group">
                                        <div class="input-group-btn input-group-select">
                                            <input type="hidden" class="input-group-select-val" name="Certificate/Deposit No" value="Certificate/Deposit No" id="Certificate Amount">
                                        </div>
                                        <input type="text" name="Certificate/Deposit No" class="form-control">
                        <span class="input-group-btn">
                            <button type="button" class="btn btn-success btn-add">+</button>
                        </span>
                                    </div>
                                </div>

                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="Name of Deposit Holder"> Name of Deposit Holder:</label>
                                <div class="col-md-9">
                                    <input type="text" id="Name of Deposit Holder" placeholder="Name of Deposit Holder:" class="form-control">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3">Date of Booking:</label>
                                <div class="col-md-9">
                                    <input type="text" id="Date of Booking" placeholder="Date of Booking:" name="Date of Booking" class="form-control">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="Date of Maturity">Date of Maturity:</label>
                                <div class="col-md-9">
                                    <input type="text" id="Date of Maturity" name="Date of Maturity" placeholder="Date of Maturity:" class="form-control">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3">Nominee Updated</label>
                                <div class="col-md-9">
                                    <label class="checkbox-inline"><input type="checkbox"> YES</label>
                                    <label class="checkbox-inline"><input type="checkbox"> NO</label>
                                </div>
                            </div>
                        </div>
                    </fieldset>

                    <fieldset>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="text-center">
                                    <h4 class=" text-center form-heading-top">Recurring Deposits:</h4>
                                </div>
                            </div>
                            <div class="form-group margin-top">
                                <label class="control-label col-md-3">Name of the Bank:</label>
                                <div class="col-md-9">
                                    <select class="form-control">
                                        <option>Select Service Provider Type:</option>
                                        <option>Savings</option>
                                        <option>Current</option>
                                        <option>Overdraft</option>
                                        <option>Cash Credit</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3">Certificate/Deposit No:</label>
                                <div class="col-md-9">
                                    <input type="text" name="Certificate/Deposit No" placeholder="Certificate/Deposit No:" class="form-control">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3">Name of Deposit Holder:</label>
                                <div class="col-md-9">
                                    <input type="text" name="Name of Deposit Holder" placeholder="Name of Deposit Holder" class="form-control">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3">Date of Maturity:</label>
                                <div class="col-md-9">
                                    <input type="text" name="Date of Maturity" placeholder="Date of Maturity:" class="form-control">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3">Nominee Updated</label>
                                <div class="col-md-9">
                                    <label class="checkbox-inline"><input type="checkbox"> YES</label>
                                    <label class="checkbox-inline"><input type="checkbox"> NO</label>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3">Amount:</label>
                                <div class="col-md-9">
                                    <input type="text" name="Amount" placeholder="Amount:" class="form-control">
                                </div>
                            </div>
                            <div class="form-group margin-top">
                                <label class="control-label col-md-3">Name of the Bank:</label>
                                <div class="col-md-9">
                                    <select class="form-control">
                                        <option>Select Service Provider Type:</option>
                                        <option>Savings</option>
                                        <option>Current</option>
                                        <option>Overdraft</option>
                                        <option>Cash Credit</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </fieldset>

                    <fieldset>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="text-center">
                                    <h4 class=" text-center form-heading-top">Equity Shares – Listed:</h4>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="Name of the Share">Name of the Share:</label>
                                <div class="col-md-9">
                                    <input type="text" name="Name of the Share" placeholder="Name of the Share:" class="form-control" id="Name of the Share">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="No of Shares held">No of Shares held:</label>
                                <div class="col-md-9">
                                    <input type="text" name="No of Shares held" placeholder="No of Shares held:" class="form-control" id="No of Shares held">
                                </div>
                            </div>

                            <div class="form-group margin-top">
                                <label class="control-label col-md-3" for="Demat A/c No">Demat A/c No:</label>
                                <div class="col-md-9">
                                    <select class="form-control" id="Demat A/c No">
                                        <option>Select Service Provider Type:</option>
                                        <option>Savings</option>
                                        <option>Current</option>
                                        <option>Overdraft</option>
                                        <option>Cash Credit</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </fieldset>

                    <fieldset>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="text-center">
                                    <h4 class=" text-center form-heading-top">Equity Shares – Privately held in Unlisted Companies</h4>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="Name of the Company">Name of the Company:</label>
                                <div class="col-md-9">
                                    <input type="text" name="Name of the Company:" placeholder="Name of the Company:" class="form-control" id="No of Shares held">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="Corporate Identification No(CIN)">Corporate Identification No(CIN):</label>
                                <div class="col-md-9">
                                    <input type="text" name="Corporate Identification No(CIN)" placeholder="Corporate Identification No(CIN)" class="form-control" id="Corporate Identification No(CIN)">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="No of Shares Held">No of Shares Held:</label>
                                <div class="col-md-9">
                                    <input type="text" name="No of Shares Held" placeholder="No of Shares Held:" class="form-control" id="No of Shares Held">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="No of Shares Held">Share Certificate Nos:</label>
                                <div class="col-md-9">
                                    <input type="text" name="Share Certificate Nos" placeholder="Share Certificate Nos:" class="form-control" id="Share Certificate Nos">
                                </div>
                            </div>

                            <div class="form-group margin-top">
                                <label class="control-label col-md-3" for="Demat A/c No">Stored At/With:</label>
                                <div class="col-md-9">
                                    <select class="form-control" id="Demat A/c No">
                                        <option>Select Service Provider Type:</option>
                                        <option>Savings</option>
                                        <option>Current</option>
                                        <option>Overdraft</option>
                                        <option>Cash Credit</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </fieldset>

                    <fieldset>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="text-center">
                                    <h4 class=" text-center form-heading-top">Mutual Funds</h4>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="Name of Fund House">Name of Fund House:</label>
                                <div class="col-md-9">
                                    <input type="text" name="Name of Fund House" placeholder="Name of Fund House:" class="form-control" id="Name of Fund House">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="Name of the Scheme">Name of the Scheme:</label>
                                <div class="col-md-9">
                                    <input type="text" name="Name of the Scheme" placeholder="Name of the Scheme:" class="form-control" id="Name of the Scheme">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="No of Units Held">No of Units Held:</label>
                                <div class="col-md-9">
                                    <input type="text" name="No of Units Held" placeholder="No of Units Held:" class="form-control" id="No of Units Held">
                                </div>
                            </div>
                            <div class="form-group margin-top">
                                <label class="control-label col-md-3" for="Mode">Name of Issuer Bank:</label>
                                <div class="col-md-9">
                                    <select class="form-control" id="Mode">
                                        <option>Select Online/Demat/Physical</option>
                                        <option>Savings</option>
                                        <option>Current</option>
                                        <option>Overdraft</option>
                                        <option>Cash Credit</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="Nominee Updated">Nominee Updated</label>
                                <div class="col-md-9">
                                    <label class="checkbox-inline" for="yes"><input type="checkbox" id="yes"> YES</label>
                                    <label class="checkbox-inline" for="yes"><input type="checkbox" id="yes"> NO</label>
                                </div>
                            </div>
                        </div>
                    </fieldset>

                    <fieldset>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="text-center">
                                    <h4 class=" text-center form-heading-top">Credit Cards:</h4>
                                </div>
                            </div>
                            <div class="form-group margin-top">
                                <label class="control-label col-md-3" for="Name of Issuer Bank">Name of Issuer Bank:</label>
                                <div class="col-md-9">
                                    <select class="form-control" id="Name of Issuer Bank">
                                        <option>Select Online/Demat/Physical</option>
                                        <option>Savings</option>
                                        <option>Current</option>
                                        <option>Overdraft</option>
                                        <option>Cash Credit</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3" for="Credit Card No:">Credit Card No:</label>
                                <div class="col-md-9">
                                    <input type="text" name="No of Units Held" placeholder="Credit Card No:" class="form-control" id="Credit Card No">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="Credit Card Type:">Credit Card Type:</label>
                                <div class="col-md-9">
                                    <input type="text" name="Credit Card Type" placeholder="Credit Card Type:" class="form-control" id="Credit Card Type">
                                </div>
                            </div>

                        </div>
                    </fieldset>

                    <fieldset>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="text-center">
                                    <h4 class=" text-center form-heading-top">Loans Given:</h4>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="Borrower Name">Borrower Name:</label>
                                <div class="col-md-9">
                                    <input type="text" name="Borrower Name" placeholder="Borrower Name:" class="form-control" id="Borrower Name">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="Amount Due">Amount Due:</label>
                                <div class="col-md-9">
                                    <input type="text" name="Amount Due" placeholder="Amount Due:" class="form-control" id="Amount Due">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3" for="Date of Giving Loan">Date of Giving Loan:</label>
                                <div class="col-md-9">
                                    <input type="text" name="Date of Giving Loan" placeholder="Date of Giving Loan:" class="form-control" id="Date of Giving Loan">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3" for="Rate of Interest ...... p.a./p.m">Rate of Interest ...... p.a./p.m.</label>
                                <div class="col-md-9">
                                    <input type="text" name="Rate of Interest ...... p.a./p.m." placeholder="Rate of Interest ...... p.a./p.m" class="form-control" id="Rate of Interest ...... p.a./p.m">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="Interest Calculation Method">Interest Calculation Method:</label>
                                <div class="col-md-9">
                                    <input type="text" name="Interest Calculation Method" placeholder="Interest Calculation Method:" class="form-control" id="Interest Calculation Method">
                                </div>
                            </div>
                        </div>
                    </fieldset>

                    <div class=" col-md-offset-3 col-md-3">
                        <div class="form-group margin-top">
                            <button type="submit" class="btn btn-default btn-block js-submit">Submit</button>
                        </div></div>

                </form>
            </div>

        </div>
    </div>
</section>

@stop
@section('script')

<script>
    var app = new Vue({
        el:"#user-details-grid",
        data: {
            user: {!! $user !!},
    children: {!! $user->children !!},
    confidants: {!! $user->confidants !!},
    confidant: {name:'',email:'',address:'',phone:'',notify_confidant:'no'},
    errors: {child:false,confidant:false,father:'',mother:'',spouse:'',deliver_info_post_death:'',revist_interval:''},
    saveUrl: '{!! route("user.store") !!}',
        deleteUrl: '{!! route("user.delete") !!}',
        addChild: '',

    },
    methods: {
        add_child: function(){
            this.errors.child = false;
            if(this.addChild)
            {
                var child = {user_id: {!! $user->id !!},child: this.addChild}
        this.children.push(child);
        this.addChild = '';
        return 0;
    }
    this.errors.child = true;
    }, // end of add child

    add_confidant: function(){
        this.confidants.push(this.confidant);

    }, // end of add confidant method

    saveObject: function(){
        this.user.confidants = this.confidants;
        this.user.children = this.children;

        if(!this.user.confidants.length)
        {
            // atleast one confidant is required
            return false;
        }

        this.$http.post(this.saveUrl, this.user).then(function(response){
            // SUCCESS
            console.log("success= ", response);

            if(response.body.success==1)
            {
                this.user = response.body.user;
                this.confidants = response.body.user.confidants;
                this.children = response.body.user.children;
                this.clearAll();
            }

        }, function(response){
            // FAILUARE
            console.log("failed= ", response);
            this.errors = response.body;

        });
    }, // end of saveObject

    removeChild: function(id, index){
        //console.log(id, '-----', index);
        var data = {id: id, user_id: {!! $user->id !!}, delete: 'child'}
    this.$http.post(this.deleteUrl, data).then(function(response){
        console.log(response);
        if(response.body.success == 1)
        {
            this.children.splice(index, 1);
        }
    }, function(response){
        console.log("Error: ", response);
    });

    }, //end of removeChild

    removeConfidant: function(id, index){

        //console.log(id, '-----', index);
        var data = {id: id, user_id: {!! $user->id !!}, delete: 'confidant'}
    this.$http.post(this.deleteUrl, data).then(function(response){
        console.log(response);
        if(response.body.success == 1)
        {
            this.confidants.splice(index, 1);
        }
    }, function(response){
        console.log("Error: ", response);
    });

    }, // removeConfidant

    clearAll: function(){
        this.confidant.name = ''
        this.confidant.email = ''
        this.confidant.address = ''
        this.confidant.phone = ''
        this.confidant.notify_confidant = 'no'
        this.addChild = ''
        this.errors = {child: false,confidant: false,father: '',mother: '',spouse: '',deliver_info_post_death: '',revist_interval: ''}

    } // end of clearAll

    }// end of methods of vue instance
    });
    //# sourceURL=userpage.js
</script>

@stop
<!-----DOCUMENT END------>