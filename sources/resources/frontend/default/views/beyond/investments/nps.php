<fieldset>
    <div class="row">
        <div class="col-md-12 nopadding">
            <div class="form-group">
                <label class="control-label col-md-3" for="accountholder">Name	of the Account holder</label>
                <div class="col-md-9">
                    <input type="text" v-model="model.nps.holder_name" placeholder="Name of Account Holder" class="form-control" id="accountholder">
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-md-3" for="permanentretirement">Permanent Retirement Account No.(PRAN)</label>
                <div class="col-md-9">
                    <input type="text" v-model="model.nps.permanent_retirement_account_number" placeholder="Permanent Retirement Account No.(PRAN)" class="form-control" id="permanentretirement">
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-md-3" for="pensionfundmanager">Pension Fund Manager</label>
                <div class="col-md-9">
                    <input type="text" v-model="model.nps.pension_fund_manager" placeholder="Pension Fund Manager" class="form-control" id="pensionfundmanager">
                </div>
            </div>

            <div class="form-group">
                <label class="control-label col-md-3" for="accumulated">Accumulated Balance</label>
                <div class="col-xm-12 col-sm-12 col-md-9">
                    <div class="col-xs-12 col-sm-10 col-md-4 nopadding">
                        <input type="text" class="form-control form-add" v-model="model.nps.accumulated_balance" id="accumulated" placeholder="Accumulated Balance">
                    </div>
                    <div class="col-xs-12 col-sm-2 col-md-2 nopadding">
                       <span class="as-on-date"> As On Date </span>
                    </div>
                    <div class="col-xs-12 col-sm-2 col-md-6 nopadding">
                        <datepicker input-class="form-control" placeholder="Select Date" format="dd/MM/yyyy" v-model="model.nps.as_on_date"></datepicker>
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