


                    <table border="1" class="table table-bordered table-responsive">
                        <tbody>
                        <tr>
                            <td>
                                <div class="text-center"><h4 class=" text-center form-heading-top"><input v-model="selected_account_type" type="radio" value="bank_accounts">&nbsp;Bank Accounts</h4></div>
                            </td>
                        </tr>
                        <tr v-if="selected_account_type=='bank_accounts'">
                            <td>
                                <div class="form-group">
                                    <label class=" control-label col-md-3">Bank Name:</label>
                                    <div class="col-md-9">
                                        <input type="text" v-model="bank_account.name" name="bank-name" placeholder="Bank Name:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Branch Address:</label>
                                    <div class="col-md-9">
                                        <input type="text" v-model="bank_account.address" name="Branch Address" placeholder="Branch Address:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Branch Contact No:</label>
                                    <div class="col-md-9">
                                        <input type="text" v-model="bank_account.contact" name="Branch Contact No" placeholder="Branch Contact No:" class="form-control">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3">Branch Email ID:</label>
                                    <div class="col-md-9">
                                        <input type="text" v-model="bank_account.email" name="Branch Email ID" placeholder="Branch Email ID:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Account No:</label>
                                    <div class="col-md-9">
                                        <input type="text" v-model="bank_account.account_number" name="Account No" placeholder="Account No:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Name of Account Holder:</label>
                                    <div class="col-md-9">
                                        <input type="text" v-model="bank_account.holder_name" name="Name of Account Holder" placeholder="Name of Account Holder:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Account Type:</label>
                                    <div class="col-md-9">
                                        <select class="form-control" v-model="bank_account.account_type">
                                            <option>Select Account</option>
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
                                        <input type="text" v-model="bank_account.ifsc" name="Branch IFSC Code" placeholder="Branch IFSC Code:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class=" col-md-offset-3 col-md-9">
                                        <p>Joint Account Holders, if any:</p>
                                        <div v-for="(joint_account, index) in bank_account.joint_account_holders">
                                            <input type="text" v-model="bank_account.joint_account_holders[index].name">
                                            <button type="button" @click="removeJointAccount(joint_account.joint_account_id, index, 'bank')" class="btn btn-default">X</button>
                                        </div>

                                        <button type="button" @click="addJointAccount('bank')" class="btn btn-default">Add Detail</button>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Nominee Updated</label>
                                    <div class="col-md-9">
                                        <label class="checkbox-inline"><input type="radio" value="1" v-model="bank_radio"> YES</label>
                                        <label class="checkbox-inline"><input type="radio" value="0" v-model="bank_radio"> NO</label>
                                        <div v-for="(nominee,index) in bank_account.nominees">
                                            <input type="text" v-model="bank_account.nominees[index].name"><button type="button" @click="removeNominee(nominee.nominee_id, index, 'bank')" class="btn btn-default">X</button>
                                        </div>
                                        <button type="button" @click="addNominee('bank')" class="btn btn-default" v-if="bank_radio==1">Add Detail</button>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        </tbody>
                    </table>






