    <fieldset>
        <div class="row">
            <div class="col-md-12 nopadding">
                <div class="form-group">
                    <label class="control-label col-md-3" for="nameofthecompany">
                        Name of the Company
                    </label>
                    <div class="col-md-9">
                        <input type="text" v-model="model.equity_shares_unlisted.company_name" placeholder="Name of the Company" class="form-control" id="nameofthecompany">
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-3" for="corporateidentificationno">
                        Corporate Identification No.
                    </label>
                    <div class="col-md-9">
                        <input type="text" v-model="model.equity_shares_unlisted.corporate_identification_number" placeholder="Corporate Identification No.(CIN)" class="form-control" id="corporateidentificationno">
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-3" for="noofsharesheld">
                        No. of Shares Held
                    </label>
                    <div class="col-md-9">
                        <input type="text" v-model="model.equity_shares_unlisted.number_of_shares_held" placeholder="No. of Shares Held" class="form-control" id="noofsharesheld">
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-3" for="share-certificate">
                        Share Certificate Nos
                    </label>
                    <div class="col-md-9">
                        <input type="text" v-model="model.equity_shares_unlisted.share_certificate_number" placeholder="Share Certificate Nos" class="form-control" id="share-certificate">
                    </div>
                </div>

                <!----------  MODES   ---------->
                <div class="form-group">
                    <label class="control-label col-md-3">
                        Mode
                    </label>
                    <div class="col-md-9">
                        <label class="radio-inline" for="online">
                            <input type="radio" value="online" id="online" @click="resetMode" v-model="model.mode.mode_type">
                            Online
                        </label>
                        <label class="radio-inline" for="physical">
                            <input type="radio" value="physical" id="physical" @click="resetMode" v-model="model.mode.mode_type">
                            Physical
                        </label>
                    </div>
                </div>

                <div class="form-group margin-top" v-if="model.mode.mode_type=='physical'">
                    <label class="control-label col-md-3" for="nameofthebank">
                        Stored At/ With
                    </label>
                    <div class="col-md-9">
                        <select class="form-control" v-model="model.mode.physical_account_type">
                            <option v-bind:value="null">Select Type</option>
                            <option value="financial_account">Locker/Vault</option>
                            <option value="consultant">Service Provider Personnels</option>
                            <option value="stored_other">Other</option>
                        </select>

                        <select v-if="model.mode.physical_account_type=='financial_account'" class="form-control margin-top" @change="setFinancialAccount(model.mode, $event)">
                            <option value="0">
                                Select Locker/Vault
                            </option>
                            <option v-bind:selected="locker.financial_account_id==model.mode.financial_account" v-for="locker in lockers" v-bind:value="locker.financial_account_id">
                                {{ locker.bank_locker_agency+' - '+locker.account_number }}
                            </option>
                        </select>

                        <select v-if="model.mode.physical_account_type=='consultant'" class="form-control margin-top" v-model="model.mode.consultant">
                            <option value="0">Select Service Provider Personnels</option>
                            <option v-bind:selected="consultant.financial_account_id==model.mode.financial_account" v-for="consultant in consultants" v-bind:value="consultant.consultant_id">{{ consultant.name }}</option>
                        </select>

                        <input v-if="model.mode.physical_account_type=='stored_other'" placeholder="Other" type="text" class="form-control margin-top"  v-model="model.mode.stored_other">
                    </div>
                </div>
                <!----------  MODES   ---------->

            </div>
        </div>
    </fieldset>