<div v-if="model.type=='mutual_fund'">

                                <div class="form-group">
                                    <label class="control-label col-md-3">Name of the Organisation:</label>
                                    <div class="col-md-9">
                                        <input type="text" v-model="model.organisation_name" name="Name of the Organisation" placeholder="Name of the Organisation:" class="form-control">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3">Folio No/Investment Account No:</label>
                                    <div class="col-md-9">
                                        <input type="text" v-model="model.account_number" name="Folio No/Investment Account No" placeholder="Folio No/Investment Account No:" class="form-control">
                                    </div>
                                </div>

</div>