<fieldset>
    <div class="row">
        <div class="col-md-12 nopadding">
        <div class="form-group">
            <label class="control-label col-md-3" for="typeofinvestment">Type of Investment</label>
            <div class="col-md-9">
                <input type="text" v-model="model.other.type_of_investment" placeholder="Type of Investment" class="form-control" id="typeofinvestment">
            </div>
        </div>
        <div class="form-group">
            <label class="control-label col-md-3" for="investorname">Investor Name</label>
            <div class="col-md-9">
                <input type="text" v-model="model.other.investor_name" placeholder="Investor Name" class="form-control" id="investorname">
            </div>
        </div>
        <div class="form-group">
            <label class="control-label col-md-3" for="documentno">Document No.</label>
            <div class="col-md-9">
                <input type="text" v-model="model.other.document_number" placeholder="Document No." class="form-control" id="documentno">
            </div>
        </div>
        <div class="form-group">
            <label class="control-label col-md-3" for="investmentamount">Investment Amount</label>
            <div class="col-md-9">
                <input type="text" v-model="model.other.amount" placeholder="Investment Amount" class="form-control" id="investmentamount">
            </div>
        </div>
        <div class="form-group">
            <label class="control-label col-md-3" for="dateofmaturity">Date of Maturity, if any</label>
            <div class="col-md-9">
                <!--<input type="date" v-model="model.other.date_of_maturity" class="form-control">-->
                <datepicker input-class="form-control" placeholder="Select Date" format="dd/MM/yyyy" v-model="model.other.date_of_maturity"></datepicker>
            </div>
        </div>
            <!----  NOMINEES ----->
            <div v-for="(nominee,index) in model.nominees" class="form-group my-finance">
                <label v-if="index=='0'" class="control-label col-md-3" for="nominee-update">Nominee Updated</label>
                <div class="col-xs-12 col-sm-12 col-md-9" v-bind:class="[index?'col-md-offset-3':'']">

                    <div class="col-xs-6 col-sm-4 col-md-3 nopadding">
                    <span class="input-group-btn" v-if="index=='0'">
                    <button type="button" @click="addRow('nominees', {name: ''})" class="btn btn-default btn-block btn-adddetail-radius" >Add <i class="fa fa-plus"></i></button>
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