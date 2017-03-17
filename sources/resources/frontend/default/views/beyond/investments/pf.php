<fieldset>
    <div class="row">
<div class="col-md-12">
        <div class="form-group">
            <label class="control-label col-md-3" for="typeofpf">Type of PF:</label>
            <div class="col-md-9">
                <select v-model="model.pf.pf_type" class="form-control" id="typeofpf">
                    <option value="">Select Type of PF</option>
                    <option value="epf">EPF</option>
                    <option value="ppf">PPF</option>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label class="control-label col-md-3" for="nameofaccountholder">Name of Account Holder:</label>
            <div class="col-md-9">
                <input type="text" v-model="model.pf.holder_name" placeholder="Name of Account Holder:" class="form-control" id="nameofaccountholder" required>
            </div>
        </div>
        <div class="form-group">
            <label class="control-label col-md-3" for="nameofaccountholder">PF Membership No:</label>
            <div class="col-md-9">
                <input type="text" v-model="model.pf.pf_membership_number" placeholder="Name of Account Holder:" class="form-control" id="nameofaccountholder">
            </div>
        </div>
        <div class="form-group">
            <label class="control-label col-md-3" for="dateofcommencement">Date of Commencement of PF Membership:</label>
            <div class="col-md-9">
                <input type="text" v-model="model.pf.date_of_commencement_of_pf_membership" placeholder="Date of Commencement of PF Membership:" class="form-control" id="dateofcommencement">
            </div>
        </div>
        <div class="form-group">
            <label class="control-label col-md-3" for="epsmembershipno">EPS Membership No:</label>
            <div class="col-md-9">
                <input type="text" v-model="model.pf.eps_membership_number" placeholder="EPS Membership No:" class="form-control" id="epsmembershipno">
            </div>
        </div>
        <div class="form-group">
            <label class="control-label col-md-3" for="universalaccountno">Universal Account No:</label>
            <div class="col-md-9">
                <input type="text" v-model="model.pf.universal_account_number" placeholder="Universal Account No:" class="form-control" id="universalaccountno">
            </div>
        </div>
        <!----  NOMINEES ----->
        <div v-for="(nominee,index) in model.nominees" class="form-group">
            <label v-if="index==(model.nominees.length-1)" class="control-label col-md-3" for="nomineeupdate">Nominee Updated:</label>

            <div class="col-md-9" v-bind:class="[index<(model.nominees.length-1) ? 'col-md-offset-3' : '']">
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