

<div class="form-group">
                                    <label class=" control-label col-md-3">Bank Name:</label>
                                    <div class="col-md-9">
                                        <input type="text" v-model="model.bank_account.name" name="bank-name" placeholder="Bank Name:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Branch Address:</label>
                                    <div class="col-md-9">
                                        <input type="text" v-model="model.bank_account.address" name="Branch Address" placeholder="Branch Address:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Branch Contact No:</label>
                                    <div class="col-md-9">
                                        <input type="text" v-model="model.bank_account.contact" name="Branch Contact No" placeholder="Branch Contact No:" class="form-control">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3">Branch Email ID:</label>
                                    <div class="col-md-9">
                                        <input type="text" v-model="model.bank_account.email" name="Branch Email ID" placeholder="Branch Email ID:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Account No:</label>
                                    <div class="col-md-9">
                                        <input type="text" v-model="model.account_number" name="Account No" placeholder="Account No:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Name of Account Holder:</label>
                                    <div class="col-md-9">
                                        <input type="text" v-model="model.holder_name" name="Name of Account Holder" placeholder="Name of Account Holder:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Account Type:</label>
                                    <div class="col-md-9">
                                        <select class="form-control" v-model="model.bank_account.account_type">
                                            <option value="">Select Account</option>
                                            <option value="savings">Savings</option>
                                            <option value="current">Current</option>
                                            <option value="overdraft">Overdraft</option>
                                            <option value="cash_credit">Cash Credit</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Branch IFSC Code:</label>
                                    <div class="col-md-9">
                                        <input type="text" v-model="model.bank_account.ifsc" name="Branch IFSC Code" placeholder="Branch IFSC Code:" class="form-control">
                                    </div>
                                </div>








