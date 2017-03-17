<fieldset>
    <div class="row">
        <div class="col-md-12">
        <div class="form-group">
            <label class="control-label col-md-3" for="typeofinvestment">Type of Investment:</label>
            <div class="col-md-9">
                <input type="text" v-model="model.other.type_of_investment" placeholder="Type of Investment:" class="form-control" id="typeofinvestment">
            </div>
        </div>
        <div class="form-group">
            <label class="control-label col-md-3" for="investorname">Investor Name:</label>
            <div class="col-md-9">
                <input type="text" v-model="model.other.investor_name" placeholder="Investor Name:" class="form-control" id="investorname">
            </div>
        </div>
        <div class="form-group">
            <label class="control-label col-md-3" for="documentno">Document No:</label>
            <div class="col-md-9">
                <input type="text" v-model="model.other.document_number" placeholder="Document No:" class="form-control" id="documentno" required>
            </div>
        </div>
        <div class="form-group">
            <label class="control-label col-md-3" for="investmentamount">Investment Amount:</label>
            <div class="col-md-9">
                <input type="text" v-model="model.other.amount" placeholder="Investment Amount:" class="form-control" id="investmentamount">
            </div>
        </div>
        <div class="form-group">
            <label class="control-label col-md-3" for="dateofmaturity">Date of Maturity, if any:</label>
            <div class="col-md-9">
                <input type="date" v-model="model.other.date_of_maturity" placeholder="Date of Maturity, if any:" class="form-control" id="dateofmaturity">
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