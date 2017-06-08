<fieldset>
    <div class="row">
        <div class="col-md-12 nopadding">
            <div class="form-group">
                <label class="control-label col-md-3" for="nameoftheshare">
                    Name of the Share
                </label>
                <div class="col-md-9">
                    <input type="text" v-model="model.equity_shares_listed.share_name" placeholder="Name of the Share" class="form-control" id="nameoftheshare">
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-md-3" for="noofsharesheld">No. of Shares held</label>
                <div class="col-md-9">
                    <input type="text" v-model="model.equity_shares_listed.number_of_shares_held" placeholder="No. of Shares held" class="form-control" id="noofsharesheld">
                </div>
            </div>
            <!------ SELECT WITH OTHER ------->
            <div class="form-group margin-top">
                <label class="control-label col-md-3" for="bank">
                    Demat Account
                </label>
                <div class="col-md-9">
                    <select class="form-control" id="bank" v-model="model.equity_shares_listed.demat_account_number">
                        <option v-bind:value="null">Select Demat</option>
                        <option v-for="(demat, key) in demats" v-bind:value="demat.financial_account_id">{{ demat.depository_participant+' - '+demat.account_number }}</option>
                        <option value="0">Other</option>
                    </select>
                </div>
            </div>
            <div class="form-group" v-if="model.equity_shares_listed.demat_account_number=='0'">
                <label class="control-label col-md-3" for="bank_name">
                    Other
                </label>
                <div class="col-md-9">
                    <input v-model="model.equity_shares_listed.demat_account_number_other" type="text" name="" placeholder="Other" class="form-control" id="bank_name">
                </div>
            </div>
            <!------ SELECT WITH OTHER ------->
        </div>
    </div>
</fieldset>