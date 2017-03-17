<fieldset>
    <div class="row">
        <div class="col-md-12">
            <div class="form-group">
                <label class="control-label col-md-3" for="nameoftheholder">Name of the Holder:</label>
                <div class="col-md-9">
                    <input type="text" v-model="model.nsc.holder_name" placeholder="Name of the Holder:" class="form-control" id="nameoftheholder">
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-md-3" for="certificateno">Certificate No.:</label>
                <div class="col-md-9">
                    <input type="text" v-model="model.nsc.certificate_number" placeholder="Certificate No.:" class="form-control" id="certificateno" required>
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-md-3" for="certificateamount">Certificate Amount:</label>
                <div class="col-md-9">
                    <input type="text" v-model="model.nsc.amount" placeholder="Certificate Amount:" class="form-control" id="certificateamount">
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-md-3" for="dateofmaturity">Date of Maturity:</label>
                <div class="col-md-9">
                    <input type="text" v-model="model.nsc.date_of_maturity" placeholder="Date of Maturity:" class="form-control" id="dateofmaturity">
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-md-3" for="issuinginstitution">Issuing Institution:</label>
                <div class="col-md-9">
                    <input type="text" v-model="model.nsc.issuing_institution" placeholder="Issuing Institution:" class="form-control" id="issuinginstitution">
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-md-3" for="sumassured">Issuing Institution Address:</label>
                <div class="col-md-9">
                    <input type="text" v-model="model.nsc.issuing_institution_address" placeholder="Issuing Institution Address:" class="form-control" id="sumassured">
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