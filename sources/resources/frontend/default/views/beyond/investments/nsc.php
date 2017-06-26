<fieldset>
    <div class="row">
        <div class="col-md-12 nopadding">
            <div class="form-group">
                <label class="control-label col-md-3" for="nameoftheholder">Name of the Holder</label>
                <div class="col-md-9">
                    <input type="text" v-model="model.nsc.holder_name" placeholder="Name of the Holder" class="form-control" id="nameoftheholder">
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-md-3" for="certificateno">Certificate No.</label>
                <div class="col-md-9">
                    <input type="text" v-model="model.nsc.certificate_number" placeholder="Certificate No." class="form-control" id="certificateno">
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-md-3" for="certificateamount">Certificate Amount</label>
                <div class="col-md-9">
                    <input type="text" v-model="model.nsc.amount" placeholder="Certificate Amount" class="form-control" id="certificateamount">
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-md-3" for="dateofmaturity">Date of Maturity</label>
                <div class="col-md-9">
                   <!-- <input type="date" v-model="model.nsc.date_of_maturity" class="form-control">-->
                    <datepicker input-class="form-control" placeholder="Select Date" format="dd/MM/yyyy" v-model="model.nsc.date_of_maturity"></datepicker>
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-md-3" for="issuinginstitution">Issuing Institution</label>
                <div class="col-md-9">
                    <input type="text" v-model="model.nsc.issuing_institution" placeholder="Issuing Institution" class="form-control" id="issuinginstitution">
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-md-3" for="sumassured">Issuing Institution Address</label>
                <div class="col-md-9">
                    <input type="text" v-model="model.nsc.issuing_institution_address" placeholder="Issuing Institution Address" class="form-control" id="sumassured">
                </div>
                <label class="control-label col-md-3"></label>
                <div class="col-md-3 margin-top-city">
                    <input type="text" v-model="model.nsc.city" placeholder="City" class="form-control">
                </div>
                <div class="col-md-3 margin-top">
                    <input type="text" v-model="model.nsc.state" placeholder="State" class="form-control">
                </div>
                <div class="col-md-3 margin-top">
                    <input type="text" v-model="model.nsc.pin" placeholder="Pin" class="form-control">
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