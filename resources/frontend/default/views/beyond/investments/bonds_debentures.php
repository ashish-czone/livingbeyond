<fieldset>
    <div class="row">
        <!--<div class="col-md-12">
            <div class="text-center">
                <h4 class=" text-center form-heading-top">Bonds/Debentures:</h4>
            </div>
        </div>-->
        <div class="form-group">
            <label class="control-label col-md-3" for="mode">
                Mode:
            </label>
            <div class="col-md-9">
                <select class="form-control" id="mode">
                    <option>Select Service Provider Type:</option>
                    <option>Savings</option>
                    <option>Current</option>
                    <option>Overdraft</option>
                    <option>Cash Credit</option>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label class="control-label col-md-3" for="nameofthecorporate">Name of the Corporate:</label>
            <div class="col-md-9">
                <input type="text" id="nameofthecorporate" placeholder="Name of the Corporate:" class="form-control" name="nameofthecorporate">
            </div>
        </div>
        <div class="form-group">
            <label class="control-label col-md-3" for="certificatedeposit">
                Certificate/Deposit No:
            </label>
            <div class="col-md-9">
                <div class="form-group multiple-form-group input-group">
                    <div class="input-group-btn input-group-select">
                        <input type="hidden" class="input-group-select-val" name="certificatedeposit" value="certificatedeposit" id="Certificate/Deposit No">
                    </div>
                    <input type="text" name="certificatedeposit" class="form-control">
                    <span class="input-group-btn">
                            <button type="button" class="btn btn-success btn-add">+</button>
                        </span>
                </div>
            </div>
        </div>
        <div class="form-group">
            <label class="control-label col-md-3" for="certificateamount">
                Certificate Amount:
            </label>
            <div class="col-md-9">
                <div class="form-group multiple-form-group input-group">
                    <div class="input-group-btn input-group-select">
                        <input type="hidden" class="input-group-select-val" name="certificateamount"  id="certificateamount">
                    </div>
                    <input type="text" name="certificateamount" class="form-control">
                    <span class="input-group-btn">
                            <button type="button" class="btn btn-success btn-add">+</button>
                        </span>
                </div>
            </div>

        </div>
        <div class="form-group">
            <label class="control-label col-md-3" for="nameofdepositholder"> Name of Deposit Holder:</label>
            <div class="col-md-9">
                <input type="text" name="nameofdepositholder" id="nameofdepositholder" placeholder="Name of Deposit Holder:" class="form-control">
            </div>
        </div>
        <div class="form-group">
            <label class="control-label col-md-3" for="dateofbooking">Date of Booking:</label>
            <div class="col-md-9">
                <input type="text" id="dateofbooking" placeholder="Date of Booking:" name="dateofbooking" class="form-control">
            </div>
        </div>
        <div class="form-group">
            <label class="control-label col-md-3" for="dateofmaturity">Date of Maturity:</label>
            <div class="col-md-9">
                <input type="text" id="dateofmaturity" name="dateofmaturity" placeholder="Date of Maturity:" class="form-control">
            </div>
        </div>
        <div class="form-group">
            <label class="control-label col-md-3">Nominee Updated</label>
            <div class="col-md-9">
                <label class="checkbox-inline" for="yes"><input type="checkbox" id="yes"> YES</label>
                <label class="checkbox-inline" for="no"><input type="checkbox" id="no"> NO</label>
            </div>
        </div>
    </div>
</fieldset>