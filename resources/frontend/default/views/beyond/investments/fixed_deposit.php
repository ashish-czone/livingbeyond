<!-------------this is not blade template thats why vue is woking with out '@' sign ---------------->
<fieldset>

    <div class="row">
       <!-- <div class="col-md-12">
            <div class="text-center">
                <h4 class=" text-center form-heading-top">Fixed Deposits:</h4>
            </div>
        </div>-->
        <div class="form-group margin-top">
            <label class="control-label col-md-3" for="bank">Name of the Bank:</label>
            <div class="col-md-9">

                <select class="form-control" id="bank" v-model="model.fixed_deposit.bank_name">
                    <option value="">Select Bank</option>
                    <option v-for="(bank, key) in banks" v-bind:value="bank.financial_account_id">{{ bank.name }}</option>
                    <option value="other">Other</option>
                </select>

            </div>
        </div>

        <div class="form-group" v-if="model.fixed_deposit.bank_name=='other'">
            <label class="control-label col-md-3" for="bank_name">Other: </label>
            <div class="col-md-9">
                <input v-model="model.fixed_deposit.other_bank" type="text" name="" placeholder="Other" class="form-control" id="bank_name">
            </div>
        </div>

        <div class="form-group">
            <label class="control-label col-md-3" for="certificate">Certificate/Deposit No:</label>
            <div class="col-md-9">
                <input v-model="model.fixed_deposit.deposit_number" type="text" name="certificate" placeholder="Certificate/Deposit No:" class="form-control" id="certificate">
            </div>
        </div>
        <div class="form-group">
            <label class="control-label col-md-3" for="depositeholder">Name of Deposit Holder:</label>
            <div class="col-md-9">
                <input v-model="model.fixed_deposit.holder_name" type="text" name="depositeholder" placeholder="Name of Deposit Holder" class="form-control" id="depositeholder">
            </div>
        </div>
        <div class="form-group">
            <label class="control-label col-md-3" for="date">Date of Booking:</label>
            <div class="col-md-9">
                <input v-model="model.fixed_deposit.booking_date" type="text" name="date" placeholder="Date of Maturity:" class="form-control" id="date">
            </div>
        </div>
        <div class="form-group">
            <label class="control-label col-md-3" for="date">Date of Maturity:</label>
            <div class="col-md-9">
                <input v-model="model.fixed_deposit.maturity_date" type="text" name="date" placeholder="Date of Maturity:" class="form-control" id="date">
            </div>
        </div>
        <div class="form-group">
            <label class="control-label col-md-3">Nominee</label>
            <div class="col-md-9">
               <!-- <label class="checkbox-inline"><input type="radio" value="1">YES</label>
                <label class="checkbox-inline"><input type="radio" value="0">NO</label>-->
                <div v-for="(nominee,index) in model.nominees">
                    <input type="text" v-model="model.nominees[index].name"><button type="button" @click="removeRow(nominee.nominee_id, index, 'nominees')" class="btn btn-default">X</button>
                </div>
                <button type="button" @click="addRow('nominees')" class="btn btn-default">Add Detail</button>
            </div>
        </div>

        <div class="form-group">
            <label class="control-label col-md-3" for="amount">Amount:</label>
            <div class="col-md-9">
                <input v-model="model.fixed_deposit.amount" type="text" name="amount" placeholder="Amount:" class="form-control" id="amount">
            </div>
        </div>
        <div class="form-group">
            <label class="control-label col-md-3">Mode: </label>
            <div class="col-md-9">
                <input type="radio" value="online" id="online" v-model="model.fixed_deposit.mode"><label for="online">Online</label>
                <input type="radio" value="physical" id="physical" v-model="model.fixed_deposit.mode"><label for="physical">Physical</label>
            </div>
        </div>

        <div class="form-group margin-top" v-if="model.fixed_deposit.mode=='physical'">
            <label class="control-label col-md-3" for="nameofthebank">Stored At/With</label>
            <div class="col-md-9">
                <select class="form-control" v-model="model.fixed_deposit.locker">
                    <option value="">Select Locker/Vault</option>
                    <option v-for="locker in lockers" v-bind:value="locker.financial_account_id">{{ locker.bank_locker_agency }}</option>
                </select>
                <select class="form-control" v-model="model.fixed_deposit.consultant_id">
                    <option value="">Select Consultant</option>
                    <option v-for="consultant in consultants" v-bind:value="consultant.consultant">{{ consultant.name }}</option>
                </select>
                <input placeholder="Other" type="text" class="form-control"  v-model="model.fixed_deposit.other">
            </div>
        </div>
    </div>
</fieldset>