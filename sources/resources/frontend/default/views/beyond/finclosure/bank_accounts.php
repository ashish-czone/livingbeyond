<div class="row">
    <div class="col-md-12 add-holding-margin-top">
        <div class="form-group">
            <label class=" control-label col-md-4" for="bankname">Bank Name</label>
            <div class="col-md-8">
                <input type="text" v-model="model.bank_account.name" name="bank-name" placeholder="Bank Name" class="form-control" id="bankname">
            </div>
        </div>
        <div class="form-group">
            <label class="control-label col-md-4" for="branchaddress">Branch Address</label>
            <div class="col-md-8">
                <input type="text" v-model="model.bank_account.address" name="branch-address" placeholder="Branch Address" class="form-control" id="branchaddress">
            </div>
        </div>

        <div class="form-group">
            <label class="control-label col-md-4"></label>
            <div class="col-md-3">
                <input type="text" v-model="model.bank_account.city" placeholder="City" class="form-control">
            </div>
            <div class="col-md-3">
                <input type="text" v-model="model.bank_account.state" placeholder="State" class="form-control">
            </div>
            <div class="col-md-2">
                <input type="text" v-model="model.bank_account.pin" placeholder="Pin" class="form-control">
            </div>
        </div>

        <div class="form-group">
            <label class="control-label col-md-4" for="branchcontact">Branch Contact No.</label>
            <div class="col-md-8">
                <input type="text" v-model="model.bank_account.contact" name="branch-contact-no" placeholder="Branch Contact No." class="form-control" id="branchcontact">
            </div>
        </div>

        <div class="form-group">
            <label class="control-label col-md-4" for="branchemailid">Branch Email ID</label>
            <div class="col-md-8">
                <input type="text" v-model="model.bank_account.email" name="branch-email-id" placeholder="Branch Email ID" class="form-control" id="branchemailid">
            </div>
        </div>
        <div class="form-group">
            <label class="control-label col-md-4" for="accountno">Account No.</label>
            <div class="col-md-8">
                <input type="text" v-model="model.account_number" name="account-no" placeholder="Account No." class="form-control" id="accountno">
            </div>
        </div>
        <div class="form-group">
            <label class="control-label col-md-4" for="nameofaccountholder">Name of Account Holder</label>
            <div class="col-md-8">
                <input type="text" v-model="model.holder_name" name="name-of-account-holder" placeholder="Name of Account Holder" class="form-control" id="nameofaccountholder">
            </div>
        </div>
        <div class="form-group">
            <label class="control-label col-md-4" for="accounttype">Account Type</label>
            <div class="col-md-8">
                <select class="form-control" v-model="model.bank_account.account_type" id="accounttype">
                    <option value="0">Select Account Type</option>
                    <option value="savings">Savings</option>
                    <option value="current">Current</option>
                    <option value="overdraft">Overdraft</option>
                    <option value="cash_credit">Cash Credit</option>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label class="control-label col-md-4" for="branchifsccode">Branch IFSC Code</label>
            <div class="col-md-8">
                <input type="text" v-model="model.bank_account.ifsc" name="Branch IFSC Code" placeholder="Branch IFSC Code" class="form-control" id="branchifsccode">
            </div>
        </div>



    </div>

</div>


