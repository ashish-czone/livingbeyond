<!-------------this is not blade template thats why vue is woking with out '@' sign ---------------->
<fieldset>

    <div class="row">
        <div class="col-md-12">
            <!------ SELECT WITH OTHER ------->
            <div class="form-group">
                <label class="control-label col-md-3" for="bank">Name of the Bank:</label>
                <div class="col-md-9">

                    <select class="form-control" id="bank" v-model="model.fixed_deposit.bank_name">
                        <option value="">Select Bank</option>
                        <option v-for="(bank, key) in banks" v-bind:value="bank.financial_account_id">{{ bank.name }}</option>
                        <option value="0">Other</option>
                    </select>

                </div>
            </div>
            <div class="form-group" v-if="model.fixed_deposit.bank_name=='0'">
                <label class="control-label col-md-3" for="bank_name">Other: </label>
                <div class="col-md-9">
                    <input v-model="model.fixed_deposit.other_bank" type="text" name="" placeholder="Other" class="form-control" id="bank_name">
                </div>
            </div>
            <!------ SELECT WITH OTHER ------->
            <div class="form-group">
                <label class="control-label col-md-3" for="certificate">Certificate/ Deposit No:</label>
                <div class="col-md-9">
                    <input v-model="model.fixed_deposit.deposit_number" type="text" name="certificate" placeholder="Certificate/ Deposit No:" class="form-control" id="certificate" required>
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-md-3" for="depositeholder">Name of Deposit Holder:</label>
                <div class="col-md-9">
                    <input v-model="model.fixed_deposit.holder_name" type="text" name="depositeholder" placeholder="Name of Deposit Holder:" class="form-control" id="depositeholder">
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-md-3" for="date">Date of Booking:</label>
                <div class="col-md-9">
                    <input v-model="model.fixed_deposit.booking_date" type="text" name="date" placeholder="Date of Booking:" class="form-control" id="date">
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-md-3" for="date">Date of Maturity:</label>
                <div class="col-md-9">
                    <input v-model="model.fixed_deposit.maturity_date" type="text" name="date" placeholder="Date of Maturity:" class="form-control" id="date">
                </div>
            </div>
            <!----  NOMINEES ----->
            <div v-for="(nominee,index) in model.nominees" class="form-group">
                <label v-if="index==(model.nominees.length-1)" class="control-label col-md-3" for="nomineeupdate">Nominee Updated:</label>

                <div class="col-md-9" v-bind:class="[index<(model.nominees.length-1) ? 'col-md-offset-3' : '']">
                    <div class="input-group">
                        <input type="text" v-model="model.nominees[index].name" class="form-control form-add" placeholder="Nominee Updated:">
                    <span class="input-group-btn">
                        <button v-if="index<(model.nominees.length-1)" type="button" @click="removeRow(nominee.investment_nominee_id, index, 'nominees')" class="btn btn-default btn-cancle"><i class="fa fa-minus"></i> </button>
                        <button v-if="index==(model.nominees.length-1)" type="button" @click="addRow('nominees', {name: ''})" class="btn btn-default btn-adddetail">+</button>

                    </span>
                    </div>
                </div>
            </div>
            <!----  NOMINEE ----->
            <div class="form-group">
                <label class="control-label col-md-3" for="amount">Amount:</label>
                <div class="col-md-9">
                    <input v-model="model.fixed_deposit.amount" type="text" name="amount" placeholder="Amount:" class="form-control" id="amount">
                </div>
            </div>
            <!----------  MODES   ---------->
            <div class="form-group">
                <label class="control-label col-md-3">Mode: </label>
                <div class="col-md-9">
                    <label for="online" class="radio-inline">
                        <input type="radio" value="online" id="online" v-model="model.mode.mode_type">
                        Online
                    </label>
                    <label for="physical" class="radio-inline">
                        <input type="radio" value="physical" id="physical" v-model="model.mode.mode_type">
                        Physical
                    </label>
                </div>
            </div>
            <div class="form-group margin-top" v-if="model.mode.mode_type=='physical'">
                <label class="control-label col-md-3" for="nameofthebank">Stored At/ With:</label>
                <div class="col-md-9">
                    <select class="form-control" v-model="model.mode.physical_account_type">
                        <option value="">Select Account Type</option>
                        <option value="financial_account">Bank Locker</option>
                        <option value="consultant">Consultant</option>
                        <option value="stored_other">Other</option>
                    </select>

                    <select v-if="model.mode.physical_account_type=='financial_account'" class="form-control margin-top" @change="setFinancialAccount(model.mode, $event)">
                        <option value="0">Select Locker/Vault</option>
                        <option v-bind:selected="locker.financial_account_id==model.mode.financial_account" v-for="locker in lockers" v-bind:value="locker.financial_account_id">{{ locker.bank_locker_agency }}</option>
                    </select>

                    <select v-if="model.mode.physical_account_type=='consultant'" class="form-control margin-top" v-model="model.mode.consultant">
                        <option value="0">Select Consultant</option>
                        <option v-bind:selected="consultant.financial_account_id==model.mode.financial_account" v-for="consultant in consultants" v-bind:value="consultant.consultant_id">{{ consultant.name }}</option>
                    </select>

                    <input v-if="model.mode.physical_account_type=='stored_other'" placeholder="Other" type="text" class="form-control margin-top"  v-model="model.mode.stored_other">
                </div>
            </div>
            <!----------  MODES   ---------->
            <!-----------   FILES   ----------->
            <div class="form-group">
                <label class="control-label col-md-3">Attachments:</label>
                <div class="col-md-3">
                    <label class="input-group-btn">
                        <span class="btn btn-default btn-image">
                        <input ref="fileInput" type="file" style="display: none;" multiple />
                           Browse image
                        </span>
                    </label>
                </div>
            </div>
            <!-----------   FILES   ----------->
        </div>
    </div>
</fieldset>