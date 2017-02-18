
                    <table border="1" class="table table-bordered table-responsive">
                        <tbody>
                        <tr>
                            <td>
                                <div class="text-center"><h4 class="form-heading-top"><input v-model="selected_account_type" type="radio" value="demat_accounts">&nbsp;DEMAT Account</h4></div>
                            </td>
                        </tr>
                        <tr v-if="selected_account_type=='demat_accounts'">
                            <td>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Depository:</label>
                                    <div class="col-md-9">
                                        <input type="text" v-model="demat_account.depository" name="Depository" placeholder="Depository:" class="form-control">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3">Depository Participant (DP) Name:</label>
                                    <div class="col-md-9">
                                        <input type="text" v-model="demat_account.depository_participant" name="Depository Participant (DP) Name" placeholder="Depository Participant (DP) Name:" class="form-control">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3">DP ID:</label>
                                    <div class="col-md-9">
                                        <input type="text" v-model="demat_account.depository_participant_id" name="DP ID" placeholder="DP ID:" class="form-control">
                                    </div>
                                </div>


                                <div class="form-group">
                                    <label class="control-label col-md-3">Demat A/c No:</label>
                                    <div class="col-md-9">
                                        <input  type="text" v-model="demat_account.account_number" name="Demat A/c No" placeholder="Demat A/c No:" class="form-control">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3">Name of the Account Holder:</label>
                                    <div class="col-md-9">
                                        <input type="text" v-model="demat_account.holder_name" name="Name of the Account Holder" placeholder="Name of the Account Holder:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class=" col-md-offset-3 col-md-9">
                                        <p>Joint Account Holders, if any:</p>

                                        <div v-for="(joint_account, index) in demat_account.joint_account_holders">
                                            <input type="text" v-modal="demat_account.joint_account_holders[index].name">
                                            <button type="button" @click="removeJointAccount(joint_account.joint_account_id, index, 'bank')" class="btn btn-default">X</button>
                                        </div>

                                        <button type="button" @click="addJointAccount('demat')" class="btn btn-default">Add Detail</button>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Nominee Updated</label>
                                    <div class="col-md-9">
                                        <label class="checkbox-inline"><input type="radio" value="1" v-model="demat_radio"> YES</label>
                                        <label class="checkbox-inline"><input type="radio" value="0" v-model="demat_radio"> NO</label>
                                        <div v-for="(nominee,index) in demat_account.nominees">
                                            <input type="text" v-model="demat_account.nominees[index].name"><button type="button" @click="removeNominee(nominee.nominee_id, index, 'demat')" class="btn btn-default">X</button>
                                        </div>
                                        <button type="button" @click="addNominee('demat')" class="btn btn-default" v-if="demat_radio==1">Add Detail</button>
                                    </div>
                                </div>

                            </td>
                        </tr>

                        </tbody>
                    </table>
