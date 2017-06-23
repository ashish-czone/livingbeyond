<fieldset>
    <div class="row">
        <div class="col-md-12 nopadding">
            <div class="form-group">
                <label class="control-label col-md-3" for="nameoftheinsuranceco">Name of the Insurance Co.</label>
                <div class="col-md-9">
                    <input type="text" v-model="model.insurance_product.insurance_company_name" placeholder="Name of the Insurance Co." class="form-control" id="nameoftheinsuranceco">
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-md-3" for="nameoftheinsured">Name of the Insured</label>
                <div class="col-md-9">
                    <input type="text" v-model="model.insurance_product.insured_name" placeholder="Name of the Insured" class="form-control" id="nameoftheinsured">
                </div>
            </div>

            <div class="form-group">
                <label class="control-label col-md-3" for="policy-name">Policy Name</label>
                <div class="col-md-9">
                    <input type="text" v-model="model.insurance_product.policy_name" placeholder="Policy Name" class="form-control" id="policy-name">
                </div>
            </div>

            <div class="form-group">
                <label class="control-label col-md-3" for="policytype">Policy Type</label>
                <div class="col-md-9">
                    <input type="text" v-model="model.insurance_product.policy_type" placeholder="Policy Type" class="form-control" id="policytype">
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-md-3" for="policyno">Policy No.</label>
                <div class="col-md-9">
                    <input type="text" v-model="model.insurance_product.policy_number" placeholder="Policy No." class="form-control" id="policyno">
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-md-3" for="policycommencementdate">Policy Commencement Date</label>
                <div class="col-md-9">
                    <!--<input type="date" v-model="model.insurance_product.policy_commencement_date" class="form-control">-->
                 <datepicker input-class="form-control" placeholder="Select Date" format="dd/MM/yyyy" v-model="model.insurance_product.policy_commencement_date"></datepicker>
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-md-3" for="sumassured">Sum Assured</label>
                <div class="col-md-9">
                    <input type="text" v-model="model.insurance_product.sum_assured" placeholder="Sum Assured" class="form-control" id="sumassured">
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-md-3" for="issuingbranchaddress">Issuing Branch Address</label>
                <div class="col-md-9">
                    <input type="text" v-model="model.insurance_product.issuing_branch_address" placeholder="Issuing Branch Address" class="form-control" id="issuingbranchaddress">
                </div>

                <label class="control-label col-md-3"></label>
                <div class="col-md-3 margin-top-city">
                    <input type="text" v-model="model.insurance_product.city" placeholder="City" class="form-control">
                </div>
                <div class="col-md-3 margin-top">
                    <input type="text" v-model="model.insurance_product.state" placeholder="State" class="form-control">
                </div>
                <div class="col-md-3 margin-top">
                    <input type="text" v-model="model.insurance_product.pin" placeholder="Pin" class="form-control">
                </div>
            </div>
            <div class="form-group margin-top">
                <label class="control-label col-md-3" for="serviceproviderpersonnel">Service Provider Personnel</label>
                <div class="col-md-9">
                    <select class="form-control" id="serviceproviderpersonnel" v-model="model.insurance_product.service_provider_personnel">
                        <option v-bind:value="null">Select Service Provider Personnel</option>
                        <option v-for="consultant in consultants" v-bind:value="consultant.consultant_id">{{ consultant.name }}</option>
                        <option value="0">Other</option>
                    </select>

                </div>
            </div>
            <div  v-if="model.insurance_product.service_provider_personnel=='0'">
                <div class="form-group">
                    <label class="control-label col-md-3" for="issuingbranchaddress">Agent Name</label>
                    <div class="col-md-9">
                        <input type="text" v-model="model.insurance_product.agent_name" placeholder="Agent Name" class="form-control" >
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-3" for="issuingbranchaddress">Agent Code</label>
                    <div class="col-md-9">
                        <input type="text" v-model="model.insurance_product.agent_code" placeholder="Agent Code" class="form-control" >
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-3" for="issuingbranchaddress">Agent Contact</label>
                    <div class="col-md-9">
                        <input type="text" v-model="model.insurance_product.agent_contact" placeholder="Agent Contact" class="form-control" >
                    </div>
                </div>
            </div>
            <!----------  MODES   ---------->
            <div class="form-group">
                <label class="control-label col-md-3">Mode</label>
                <div class="col-md-9">
                    <label for="online" class="radio-inline">
                        <input type="radio" value="online" id="online" @click="resetMode" v-model="model.mode.mode_type">
                        Online
                    </label>
                    <label for="physical" class="radio-inline">
                        <input type="radio" value="physical" id="physical" @click="resetMode" v-model="model.mode.mode_type">
                        Physical
                    </label>
                </div>
            </div>
            <div class="form-group margin-top" v-if="model.mode.mode_type=='online'">
                <label class="control-label col-md-3" for="on-line">Online</label>
                <div class="col-md-9">
                    <select class="form-control" v-model="model.mode.online_account_type" id="on-line">
                        <option value="">Select</option>
                        <option value="demat_account">Demat Account</option>
                        <option value="mutual_fund">Online Mutual Fund</option>
                        <option value="bank_account">Bank Account</option>
                    </select>

                    <select v-if="model.mode.online_account_type=='demat_account'" class="form-control margin-top" @change="setFinancialAccount(model.mode, $event)">
                        <option v-bind:value="null">Select Demat</option>
                        <option v-bind:selected="demat.financial_account_id==model.mode.financial_account" v-for="demat in demats" v-bind:value="demat.financial_account_id">{{ demat.depository_participant+' - '+demat.account_number }}</option>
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
                    <select class="form-control" v-model="model.mode.physical_account_type">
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
                        <option v-for="consultant in consultants" v-bind:value="consultant.consultant_id">{{ consultant.name }}</option>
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