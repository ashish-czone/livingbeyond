<div class="row">
    <div class="col-md-12 add-holding-margin-top">
        <div class="form-group">
            <label class="control-label col-md-4" for="name-of-organisation">Name of the Organisation:</label>
            <div class="col-md-8">
                <input type="text" v-model="model.mutual_fund.organisation_name" name="name-of-organisation" placeholder="Name of the Organisation:" class="form-control"
                       id="name-of-organisation">
            </div>
        </div>

        <div class="form-group">
            <label class="control-label col-md-4" for="folio-no">Folio No/ Investment Account No.:</label>
            <div class="col-md-8">
                <input type="text" v-model="model.account_number" name="folio-no" placeholder="Folio No/Investment Account No:" class="form-control" id="folio-no">
            </div>
        </div>
    </div>
</div>
