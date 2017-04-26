        <div class="row">
            <div class="col-md-12 add-holding-margin-top">
                <div class="form-group">
                    <label class="control-label col-md-4" for="name-of-the-bank">Name of the Bank/ Vault Agency</label>
                    <div class="col-md-8">
                        <input type="text" v-model="model.locker.bank_locker_agency" name="name-of-the-bank" placeholder="Name of the Bank/Vault Agency" class="form-control" id="name-of-the-bank">
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-4" for="locker-no">Locker/ Vault No.</label>
                    <div class="col-md-8">
                        <input type="text" v-model="model.account_number" name="locker-no" placeholder="Locker/Vault No." class="form-control" id="locker-no">
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-4" for="addres">Address</label>
                    <div class="col-md-8">
                        <input type="text" v-model="model.locker.address" name="Address" placeholder="Address" class="form-control" id="addres">
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-md-4"></label>
                    <div class="col-md-3">
                        <input type="text" v-model="model.locker.city" placeholder="City" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <input type="text" v-model="model.locker.state" placeholder="State" class="form-control">
                    </div>
                    <div class="col-md-2">
                        <input type="text" v-model="model.locker.pin" placeholder="Pin" class="form-control">
                    </div>
                </div>
            </div>
        </div>

