<fieldset>
    <div class="row">
        <div class="col-md-12">
            <!----------  MODES   ---------->
            <div class="form-group">
                <label class="control-label col-md-3">
                    Mode:
                </label>
                <div class="col-md-9">
                    <label class="radio-inline" for="demat">
                        <input type="radio" value="online" id="demat" v-model="model.mode.mode_type">Demat
                    </label>
                    <label class="radio-inline" for="physical">
                        <input type="radio" value="physical" id="physical" v-model="model.mode.mode_type">Physical
                    </label>
                </div>
            </div>

            <div class="form-group" v-if="model.mode.mode_type=='online'">
                <label class="control-label col-md-3" for="nameofthebank">Demat:</label>
                <div class="col-md-9">
                    <select class="form-control" v-model="model.mode.financial_account" id="nameofthebank">
                        <option value="0">
                            Select Demat
                        </option>
                        <option v-for="demat in demats" v-bind:value="demat.financial_account_id">
                            {{ demat.depository_participant }}
                        </option>
                    </select>
                </div>
            </div>

            <div class="form-group" v-if="model.mode.mode_type=='physical'">
                <label class="control-label col-md-3" for="stored">Stored At/ With:</label>
                <div class="col-md-9">
                    <select class="form-control" v-model="model.mode.physical_account_type" id="stored">
                        <option value="">Select Account Type</option>
                        <option value="financial_account">Bank Locker</option>
                        <option value="consultant">Consultant</option>
                        <option value="stored_other">Other</option>
                    </select>

                    <select v-if="model.mode.physical_account_type=='financial_account'" class="form-control margin-top" @change="setFinancialAccount(model.mode, $event)">
                        <option value="0">
                            Select Locker/Vault
                        </option>
                        <option v-bind:selected="locker.financial_account_id==model.mode.financial_account" v-for="locker in lockers" v-bind:value="locker.financial_account_id">
                            {{ locker.bank_locker_agency }}
                        </option>
                    </select>

                    <select v-if="model.mode.physical_account_type=='consultant'" class="form-control margin-top" v-model="model.mode.consultant">
                        <option value="0">
                            Select Consultant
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
                    Name of the Corporate:
                </label>
                <div class="col-md-9">
                    <input type="text" v-model="model.bond_debenture.bond_debenture_name" id="nameofthecorporate" placeholder="Name of the Corporate:" class="form-control" required >
                </div>
            </div>


            <div v-for="(certi,index) in model.certificates">
                <div class="form-group">
                    <label class="control-label col-md-3" for="certificatedeposit">
                        Certificate/Deposit No.:
                    </label>
                    <div class="col-md-9">
                        <input type="hidden" class="form-control" name="certificatedeposit"  id="certificatedeposit" placeholder="Certificate/ Deposit No.:">
                        <input type="text" v-model="model.certificates[index].certificate_number" name="certificatedeposit" class="form-control" placeholder="Certificate/ Deposit No.:">
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-md-3" for="certificateamount">
                        Certificate Amount:
                    </label>
                    <div class="col-md-9">
                        <div class="input-group">
                            <input type="hidden" class="form-control form-add" name="certificateamount" id="certificateamount">
                            <input type="text" v-model="model.certificates[index].amount" name="certificateamount" class="form-control form-add" placeholder="Certificate Amount:">
                        <span class="input-group-btn">
                                <button v-if="index==(model.certificates.length-1)" @click="addRow('certificates', {certificate_number: '', amount: ''})" type="button" class="btn btn-default btn-adddetail">
                                    <i class="fa fa-plus"></i>
                                </button>
                            <button v-if="index<(model.certificates.length-1)" @click="removeRow(certi.certificate_id,index,'certificates')" type="button" class="btn btn-default btn-cancle">
                                <i class="fa fa-minus"></i>
                            </button>
                        </span>
                        </div>
                    </div>

                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-md-3" for="nameofdepositholder">
                    Name of Deposit Holder:
                </label>
                <div class="col-md-9">
                    <input type="text" v-model="model.bond_debenture.holder_name" id="nameofdepositholder" placeholder="Name of Deposit Holder:" class="form-control">
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-md-3" for="dateofbooking">
                    Date of Booking:
                </label>
                <div class="col-md-9">
                    <input type="text" v-model="model.bond_debenture.booking_date" id="dateofbooking" placeholder="Date of Booking:" class="form-control">
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-md-3" for="dateofmaturity">
                    Date of Maturity:
                </label>
                <div class="col-md-9">
                    <input type="text" v-model="model.bond_debenture.maturity_date" id="dateofmaturity" placeholder="Date of Maturity:" class="form-control">
                </div>
            </div>

            <!----  NOMINEES ----->

            <div v-for="(nominee,index) in model.nominees" class="form-group">
                <label v-if="index<(model.nominees.length-1)" class="control-label col-md-3" for="nomineeupdate">
                    Nominee Updated:
                </label>

                <div class="col-md-9" v-bind:class="[index==(model.nominees.length-1) ? 'col-md-offset-3' : '']">
                    <div class="input-group">
                        <input type="text" v-model="model.nominees[index].name" class="form-control form-add" placeholder="Nominee Updated:">
                    <span class="input-group-btn">
                        <button v-if="index<(model.nominees.length-1)" type="button" @click="removeRow(nominee.investment_nominee_id, index, 'nominees')" class="btn btn-default btn-cancle">
                            <i class="fa fa-minus"></i>
                        </button>
                        <button v-if="index==(model.nominees.length-1)" type="button" @click="addRow('nominees', {name: ''})" class="btn btn-default btn-adddetail">
                            <i class="fa fa-plus"></i>
                        </button>
                    </span>
                    </div>
                </div>
            </div>
            <!----  NOMINEES ----->

            <!-----------   FILES   ----------->
            <div class="form-group">
                <label class="control-label col-md-3">Attachments:</label>
                <div class="col-md-9">
                    <div class="input-group">

                        <input ref="fileInput" type="file" multiple />
                    </div>
                </div>
            </div>
            <!-----------   FILES   ----------->
        </div>
    </div>
</fieldset>