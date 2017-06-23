<!-------------this is not blade template thats why vue is woking with out '@' sign ---------------->
<fieldset >

    <div class="row">
        <div class="col-md-12 nopadding">

            <div class="form-group">
                <label class="control-label col-md-3" for="bank">Name of the Bank</label>
                <div class="col-md-9">

                    <select class="form-control" id="bank" v-model="model.recurring_deposit.bank_name">
                        <option v-bind:value="null">Select Bank</option>
                        <option v-for="(bank, key) in banks" v-bind:value="bank.financial_account_id">{{ bank.name+' - '+bank.account_number }}</option>
                        <option value="0">Other</option>
                    </select>

                </div>
            </div>

            <div class="form-group" v-if="model.recurring_deposit.bank_name=='0'">
                <label class="control-label col-md-3" for="bank_name">Other</label>
                <div class="col-md-9">
                    <input v-model="model.recurring_deposit.other_bank" type="text" name="" placeholder="Other" class="form-control" id="bank_name">
                </div>
            </div>

            <div class="form-group">
                <label class="control-label col-md-3" for="certificate">Certificate/Deposit No.</label>
                <div class="col-md-9">
                    <input v-model="model.recurring_deposit.deposit_number" type="text" name="certificate" placeholder="Certificate/Deposit No." class="form-control" id="certificate">
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-md-3" for="depositeholder">Name of Deposit Holder</label>
                <div class="col-md-9">
                    <input v-model="model.recurring_deposit.holder_name" type="text" name="depositeholder" placeholder="Name of Deposit Holder" class="form-control" id="depositeholder">
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-md-3" for="date">Date of Booking</label>
                <div class="col-md-9">
                    <!--<input type="date" v-model="model.recurring_deposit.booking_date" class="form-control">-->
                    <datepicker input-class="form-control" placeholder="Select Date" format="dd/MM/yyyy" v-model="model.recurring_deposit.booking_date"></datepicker>
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-md-3" for="date">Date of Maturity</label>
                <div class="col-md-9">
                    <!--<input type="date" v-model="model.recurring_deposit.maturity_date" class="form-control">-->
                    <datepicker input-class="form-control" placeholder="Select Date" format="dd/MM/yyyy" v-model="model.recurring_deposit.maturity_date"></datepicker>
                </div>
            </div>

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

            <div class="form-group">
                <label class="control-label col-md-3" for="amount">Amount</label>
                <div class="col-md-9">
                    <input v-model="model.recurring_deposit.amount" type="text" name="amount" placeholder="Amount" class="form-control" id="amount">
                </div>
            </div>

            <!----------  MODES   ---------->
            <div class="form-group">
                <label class="control-label col-md-3">Mode</label>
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
                <label class="control-label col-md-3" for="nameofthebank">Stored At/ With</label>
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