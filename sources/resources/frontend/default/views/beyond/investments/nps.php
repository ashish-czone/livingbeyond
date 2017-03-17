<fieldset>
    <div class="row">
        <div class="col-md-12">
            <div class="form-group">
                <label class="control-label col-md-3" for="accountholder">Name	of the Account holder:</label>
                <div class="col-md-9">
                    <input type="text" v-model="model.nps.holder_name" placeholder="Nameof Account Holder:" class="form-control" id="accountholder">
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-md-3" for="permanentretirement">Permanent Retirement Account No.(PRAN):</label>
                <div class="col-md-9">
                    <input type="text" v-model="model.nps.permanent_retirement_account_number" placeholder="Permanent Retirement Account No.(PRAN):" class="form-control" id="permanentretirement" required>
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-md-3" for="pensionfundmanager">Pension Fund Manager:</label>
                <div class="col-md-9">
                    <input type="text" v-model="model.nps.pension_fund_manager" placeholder="Pension Fund Manager:" class="form-control" id="pensionfundmanager">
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