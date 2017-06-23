<fieldset>
    <div class="row">
        <div class="col-md-12 nopadding">
            <div class="form-group">
                <label class="control-label col-md-3" for="nameoffundhouse">
                    Name of Fund House
                </label>
                <div class="col-md-9">
                    <input type="text" v-model="model.mutual_fund.fund_house_name" placeholder="Name of Fund House" class="form-control" id="nameoffundhouse">
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-md-3" for="nameofthescheme">
                    Name of the Scheme
                </label>
                <div class="col-md-9">
                    <input type="text" v-model="model.mutual_fund.scheme_name" placeholder="Name of the Scheme" class="form-control" id="nameofthescheme">
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-md-3" for="noofunitsheld">
                    No. of Units Held
                </label>
                <div class="col-md-9">
                    <input type="text" v-model="model.mutual_fund.units_held" placeholder="No. of Units Held" class="form-control" id="noofunitsheld">
                </div>
            </div>

            <!----------  MODES   ---------->
            <div class="form-group">
                <label class="control-label col-md-3">Mode </label>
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


            <div class="form-group margin-top" v-if="model.mode.mode_type=='online'">
                <label class="control-label col-md-3" for="nameofthebank">Online</label>
                <div class="col-md-9">
                    <select class="form-control" v-model="model.mode.online_account_type" id="nameofthebank">
                        <option v-bind:value="null">Select</option>
                        <option value="demat_account">Demat Account</option>
                        <option value="mutual_fund">Online Mutual Fund</option>
                        <option value="bank_account">Bank Account</option>
                    </select>

                    <select v-if="model.mode.online_account_type=='demat_account'" class="form-control margin-top" @change="setFinancialAccount(model.mode, $event)">
                        <option v-bind:value="null">Select Demat</option>
                        <option v-for="demat in demats" v-bind:selected="demat.financial_account_id==model.mode.financial_account" v-bind:value="demat.financial_account_id">{{ demat.depository_participant+' - '+demat.account_number }}</option>
                    </select>
                    <select v-if="model.mode.online_account_type=='mutual_fund'" class="form-control margin-top" @change="setFinancialAccount(model.mode, $event)">
                        <option value="0">Select Mutual Fund</option>
                        <option v-bind:selected="mf.financial_account_id==model.mode.financial_account" v-for="mf in mutual_funds" v-bind:value="mf.financial_account_id">{{ mf.organisation_name }}</option>
                    </select>

                    <select v-if="model.mode.online_account_type=='bank_account'" class="form-control margin-top" @change="setFinancialAccount(model.mode, $event)">
                        <option value="0">Select Bank Account</option>
                        <option v-bind:selected="bank.financial_account_id==model.mode.financial_account" v-for="bank in banks" v-bind:value="bank.financial_account_id">{{ bank.name+' - '+bank.account_number }}</option>
                    </select>
                </div>
            </div>

            <div class="form-group margin-top" v-if="model.mode.mode_type=='physical'">
                <label class="control-label col-md-3" for="nameofthebank">Stored At/ With</label>
                <div class="col-md-9">
                    <select class="form-control" v-model="model.mode.physical_account_type" id="nameofthebank">
                        <option v-bind:value="null">Select</option>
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

            <!----  NOMINEES ----->
            <div v-for="(nominee,index) in model.nominees" class="form-group my-finance">
                <label v-if="index=='0'" class="control-label col-md-3" for="nominee-update">Nominee Updated</label>
                <div class="col-xs-12 col-sm-12 col-md-9" v-bind:class="[index?'col-md-offset-3':'']">

                    <div class="col-xs-6 col-sm-4 col-md-3 nopadding">
                        <span class="input-group-btn" v-if="index=='0'">
                        <button type="button" @click="addRow('nominees', {name: ''})" class="btn btn-default btn-block btn-adddetail-radius" >
                            Add <i class="fa fa-plus"></i>
                        </button>
                        </span>
                    </div>

                    <div class="col-xs-12 col-sm-12 col-md-12 nopadding">
                    <div class="input-group">
                        <input type="text" v-model="model.nominees[index].name" class="form-control form-add" placeholder="Nominee Updated" id="nominee-update">
                        <span class="input-group-btn">
                        <button type="button" @click="removeRow(nominee.investment_nominee_id, index, 'nominees')" class="btn btn-default btn-cancle">
                            <i class="fa fa-minus"></i>
                        </button>
                        </span>
                    </div>
                    </div>


                </div>
            </div>
            <!----  NOMINEES ----->

        </div>
    </div>
</fieldset>