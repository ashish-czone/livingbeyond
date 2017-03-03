<fieldset>
    <div class="row">

        <div class="form-group">
            <label class="control-label col-md-3" for="nameofthecompany">Name of the Company:</label>
            <div class="col-md-9">
                <input type="text" v-model="model.equity_shares_unlisted.company_name" placeholder="Name of the Company:" class="form-control" id="nameofthecompany">
            </div>
        </div>
        <div class="form-group">
            <label class="control-label col-md-3" for="corporateidentificationno">Corporate Identification No(CIN):</label>
            <div class="col-md-9">
                <input type="text" v-model="model.equity_shares_unlisted.corporate_identification_number" placeholder="Corporate Identification No(CIN)" class="form-control" id="corporateidentificationno">
            </div>
        </div>
        <div class="form-group">
            <label class="control-label col-md-3" for="noofsharesheld">No of Shares Held:</label>
            <div class="col-md-9">
                <input type="text" v-model="model.equity_shares_unlisted.number_of_shares_held" placeholder="No of Shares Held:" class="form-control" id="noofsharesheld">
            </div>
        </div>
        <div class="form-group">
            <label class="control-label col-md-3" for="noofsharesheld">Share Certificate Nos:</label>
            <div class="col-md-9">
                <input type="text" v-model="model.equity_shares_unlisted.share_certificate_number" placeholder="Share Certificate Nos:" class="form-control" id="noofsharesheld">
            </div>
        </div>

        <!----------  MODES   ---------->
        <div class="form-group">
            <label class="control-label col-md-3">Mode: </label>
            <div class="col-md-9">
                <input type="radio" value="online" id="online" v-model="model.equity_shares_unlisted.mode_type"><label for="online">Online</label>
                <input type="radio" value="physical" id="physical" v-model="model.equity_shares_unlisted.mode_type"><label for="physical">Physical</label>
            </div>
        </div>

        <div class="form-group margin-top" v-if="model.equity_shares_unlisted.mode_type=='physical'">
            <label class="control-label col-md-3" for="nameofthebank">Stored At/With</label>
            <div class="col-md-9">
                <select class="form-control" v-model="physical_account_type">
                    <option value="">Select Account Type</option>
                    <option value="locker">Bank Locker</option>
                    <option value="consultant">Consultant</option>
                    <option value="other">Other</option>
                </select>

                <select v-if="physical_account_type=='locker'" class="form-control" @change="setFinancialAccount(model.equity_shares_unlisted, $event)">
                    <option value="0">Select Locker/Vault</option>
                    <option v-for="locker in lockers" v-bind:value="locker.financial_account_id">{{ locker.bank_locker_agency }}</option>
                </select>

                <select v-if="physical_account_type=='consultant'" class="form-control" v-model="model.equity_shares_unlisted.consultant">
                    <option value="0">Select Consultant</option>
                    <option v-for="consultant in consultants" v-bind:value="consultant.consultant_id">{{ consultant.name }}</option>
                </select>

                <input v-if="physical_account_type=='other'" placeholder="Other" type="text" class="form-control"  v-model="model.equity_shares_unlisted.stored_other">
            </div>
        </div>
        <!----------  MODES   ---------->
    </div>
</fieldset>