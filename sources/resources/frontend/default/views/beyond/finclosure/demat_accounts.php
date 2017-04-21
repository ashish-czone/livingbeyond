    <div class="row">
        <div class="col-md-12 add-holding-margin-top">
        <div class="form-group">
            <label class="control-label col-md-4" for="depository">Depository</label>
            <div class="col-md-8">
                <select v-model="model.demat_account.depository" class="form-control" id="depository">
                    <option value="">Select</option>
                    <option value="NSDL">NSDL</option>
                    <option value="CDSL">CDSL</option>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label class="control-label col-md-4" for="depository-participant-name">Depository Participant Name</label>
            <div class="col-md-8">
                <input type="text" v-model="model.demat_account.depository_participant" name="depository-participant-name" placeholder="Depository Participant Name" class="form-control" id="depository-participant-name">
            </div>
        </div>
        <div class="form-group">
            <label class="control-label col-md-4" for="dp-id">Depository Participant ID</label>
            <div class="col-md-8">
                <input type="text" v-model="model.demat_account.depository_participant_id" name="dp-id" placeholder="Depository Participant ID" class="form-control" id="dp-id">
            </div>
        </div>
        <div class="form-group">
            <label class="control-label col-md-4" for="demat-account">Demat A/c No.</label>
            <div class="col-md-8">
                <input  type="text" v-model="model.account_number" name="demat-account" placeholder="Demat A/c No." class="form-control" id="demat-account">
            </div>
        </div>
        <div class="form-group">
            <label class="control-label col-md-4" for="name-of-account-holder">Name of the Account Holder</label>
            <div class="col-md-8">
                <input type="text" v-model="model.holder_name" name="name-of-account-holder" placeholder="Name of the Account Holder" class="form-control" id="name-of-account-holder">
            </div>
        </div>
        </div>
    </div>