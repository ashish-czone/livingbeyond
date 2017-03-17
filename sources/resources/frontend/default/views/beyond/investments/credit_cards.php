<fieldset>
    <div class="row">
        <div class="col-md-12">
            <!------ SELECT WITH OTHER ------->
            <div class="form-group">
                <label class="control-label col-md-3" for="bank">Name of Issuer Bank:</label>
                <div class="col-md-9">

                    <select class="form-control" id="bank" v-model="model.credit_card.issuer_bank">
                        <option value="">Select Bank</option>
                        <option v-for="(bank, key) in banks" v-bind:value="bank.financial_account_id">{{ bank.name }}</option>
                        <option value="0">Other</option>
                    </select>
                </div>
            </div>

            <div class="form-group" v-if="model.credit_card.issuer_bank=='0'">
                <label class="control-label col-md-3" for="bank_name">Other: </label>
                <div class="col-md-9">
                    <input v-model="model.credit_card.issuer_other_bank" type="text" placeholder="Other" class="form-control" id="bank_name">
                </div>
            </div>

            <!------ SELECT WITH OTHER ------->

            <div class="form-group">
                <label class="control-label col-md-3" for="creditcardno">Credit Card No.:</label>
                <div class="col-md-9">
                    <input type="text" v-model="model.credit_card.credit_card_number" placeholder="Credit Card No.:" class="form-control" id="creditcardno" required>
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-md-3" for="creditcardtype">Credit Card Type:</label>
                <div class="col-md-9">
                    <input type="text" v-model="model.credit_card.card_type" placeholder="Credit Card Type:" class="form-control" id="creditcardtype">
                </div>
            </div>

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