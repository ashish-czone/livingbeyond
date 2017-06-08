<fieldset>
    <div class="row">
<div class="col-md-12 nopadding">
        <div class="form-group">
            <label class="control-label col-md-3" for="typeofpf">Type of PF</label>
            <div class="col-md-9">
                <select v-model="model.pf.pf_type" class="form-control" id="typeofpf">
                    <option value="">Select Type of PF</option>
                    <option value="epf">EPF</option>
                    <option value="ppf">PPF</option>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label class="control-label col-md-3" for="nameofaccountholder">Name of Account Holder</label>
            <div class="col-md-9">
                <input type="text" v-model="model.pf.holder_name" placeholder="Name of Account Holder" class="form-control" id="nameofaccountholder">
            </div>
        </div>
        <div class="form-group">
            <label class="control-label col-md-3" for="name-of-account-holder">PF Membership No.</label>
            <div class="col-md-9">
                <input type="text" v-model="model.pf.pf_membership_number" placeholder="PF Membership No." class="form-control" id="name-of-account-holder">
            </div>
        </div>
        <div class="form-group">
            <label class="control-label col-md-3" for="dateofcommencement">Date of Commencement of PF Membership</label>
            <div class="col-md-9">
               <!-- <input type="date" v-model="model.pf.date_of_commencement_of_pf_membership" placeholder="Date of Commencement of PF Membership" class="form-control" id="dateofcommencement">-->
                <datepicker input-class="form-control" placeholder="Select Date" format="dd/MM/yyyy" v-model="model.pf.date_of_commencement_of_pf_membership"></datepicker>
            </div>
        </div>
        <div class="form-group">
            <label class="control-label col-md-3" for="epsmembershipno">EPS Membership No.</label>
            <div class="col-md-9">
                <input type="text" v-model="model.pf.eps_membership_number" placeholder="EPS Membership No." class="form-control" id="epsmembershipno">
            </div>
        </div>
        <div class="form-group">
            <label class="control-label col-md-3" for="universalaccountno">Universal Account No.</label>
            <div class="col-md-9">
                <input type="text" v-model="model.pf.universal_account_number" placeholder="Universal Account No." class="form-control" id="universalaccountno">
            </div>
        </div>

    <div class="form-group">
        <label class="control-label col-md-3" for="accumulated">Accumulated Balance</label>
        <div class="col-xm-12 col-sm-12 col-md-9">
            <div class="col-xs-12 col-sm-10 col-md-4 nopadding">
                <input type="text" class="form-control form-add" v-model="model.pf.accumulated_balance" id="accumulated" placeholder="Accumulated Balance">
            </div>
            <div class="col-xs-12 col-sm-2 col-md-2 nopadding">
                <span class="as-on-date">As On Date</span>
            </div>
            <div class="col-xs-12 col-sm-2 col-md-6 nopadding">
                <datepicker input-class="form-control" placeholder="Select Date" format="dd/MM/yyyy" v-model="model.pf.as_on_date"></datepicker>
            </div>

        </div>
    </div>

    <!----  NOMINEES ----->
    <div v-for="(nominee,index) in model.nominees" class="form-group my-finance">
        <label v-if="index=='0'" class="control-label col-md-3" for="nominee-update">Nominee Updated</label>
        <div class="col-xs-12 col-sm-12 col-md-9" v-bind:class="[index?'col-md-offset-3':'']">

            <div class="col-xs-6 col-sm-4 col-md-3 nopadding">
                <span class="input-group-btn" v-if="index=='0'">
            <button type="button" @click="addRow('nominees', {name: ''})" class="btn btn-default btn-block btn-adddetail-radius" > Add <i class="fa fa-plus"></i></button>
        </span>
            </div>

            <div class="col-xs-12 col-sm-12 col-md-12 nopadding">
                <div class="input-group">
                    <input type="text" v-model="model.nominees[index].name" class="form-control form-add" placeholder="Nominee Updated" id="nominee-update">
                <span class="input-group-btn">

                        <button type="button" @click="removeRow(nominee.investment_nominee_id, index, 'nominees')" class="btn btn-default btn-cancle"><i class="fa fa-minus"></i></button>
                    </span>
                </div>
            </div>


        </div>

    </div>
    <!----  NOMINEES ----->

</div>
    </div>
</fieldset>