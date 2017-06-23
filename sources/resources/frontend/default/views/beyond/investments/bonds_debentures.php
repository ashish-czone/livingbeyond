<fieldset>
    <div class="row">
        <div class="col-md-12 nopadding">
            <!----------  MODES   ---------->
            <div class="form-group">
                <label class="control-label col-md-3">
                    Mode:
                </label>
                <div class="col-md-9">
                    <label class="radio-inline" for="demat">
                        <input type="radio" value="online" id="demat" @click="resetMode" v-model="model.mode.mode_type">Demat
                    </label>
                    <label class="radio-inline" for="physical">
                        <input type="radio" value="physical" id="physical" @click="resetMode" v-model="model.mode.mode_type">Physical
                    </label>
                </div>
            </div>

            <div class="form-group" v-if="model.mode.mode_type=='online'">
                <label class="control-label col-md-3" for="nameofthebank">Demat</label>
                <div class="col-md-9">
                    <select class="form-control" v-model="model.mode.financial_account" id="nameofthebank">
                        <option v-bind:value="null">
                            Select Demat
                        </option>
                        <option v-for="demat in demats" v-bind:value="demat.financial_account_id">
                            {{ demat.depository_participant+' - '+demat.account_number }}
                        </option>
                    </select>
                </div>
            </div>

            <div class="form-group" v-if="model.mode.mode_type=='physical'">
                <label class="control-label col-md-3" for="stored">Stored At/ With</label>
                <div class="col-md-9">
                    <select class="form-control" v-model="model.mode.physical_account_type" id="stored">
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
                        <option value="0">
                            Select Service Provider Personnels
                        </option>
                        <option v-bind:selected="consultant.financial_account_id==model.mode.financial_account" v-for="consultant in consultants" v-bind:value="consultant.consultant_id">
                            {{ consultant.name }}
                        </option>
                    </select>

                    <input v-if="model.mode.physical_account_type=='stored_other'" placeholder="Other" type="text" class="form-control margin-top"  v-model="model.mode.stored_other">
                </div>
            </div>
            <!----------  MODES   ---------->

            <div class="form-group">
                <label class="control-label col-md-3" for="nameofthecorporate">
                    Name of the Corporate
                </label>
                <div class="col-md-9">
                    <input type="text" v-model="model.bond_debenture.bond_debenture_name" id="nameofthecorporate" placeholder="Name of the Corporate" class="form-control" >
                </div>
            </div>



            <div class="form-group">
                    <label class="control-label col-md-3" for="certificate-deposit">
                        Certificate/Deposit No.
                    </label>
                    <div class="col-md-9">
                        <input type="text" v-model="model.bond_debenture.certificate_number" class="form-control" id="certificate-deposit" placeholder="Certificate/ Deposit No.">

                    </div>
                </div>

            <div class="form-group">
                    <label class="control-label col-md-3" for="certificate-amount">
                        Certificate Amount
                    </label>
                    <div class="col-md-9">
                            <input type="text" v-model="model.bond_debenture.amount" name="certificate-amount" class="form-control" placeholder="Certificate Amount" id="certificate-amount">
                    </div>

                </div>

            <div class="form-group">
                <label class="control-label col-md-3" for="nameofdepositholder">
                    Name of Deposit Holder
                </label>
                <div class="col-md-9">
                    <input type="text" v-model="model.bond_debenture.holder_name" id="nameofdepositholder" placeholder="Name of Deposit Holder" class="form-control">
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-md-3" for="dateofbooking">
                    Date of Booking
                </label>
                <div class="col-md-9">
                    <!--<input type="date" v-model="model.bond_debenture.booking_date" class="form-control">-->
                    <datepicker input-class="form-control" placeholder="Select Date" format="dd/MM/yyyy" v-model="model.bond_debenture.booking_date"></datepicker>
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-md-3" for="dateofmaturity">
                    Date of Maturity
                </label>
                <div class="col-md-9">
                    <!--<input type="date" v-model="model.bond_debenture.maturity_date" class="form-control">-->
                    <datepicker input-class="form-control" placeholder="Select Date"format="dd/MM/yyyy" v-model="model.bond_debenture.maturity_date"></datepicker>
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
        </div>
    </div>
</fieldset>