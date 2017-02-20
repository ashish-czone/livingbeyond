
                    <table border="1" class="table table-bordered table-responsive">
                        <tbody>
                        <tr>
                            <td>
                                <div class="text-center"><h4 class="form-heading-top"><input v-model="selected_account_type" type="radio" value="locker">&nbsp;LOCKERS/VAULTS</h4></div>
                            </td>
                        </tr>

                        <tr v-if="selected_account_type=='locker'">
                            <td>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Name of the Bank/Vault Agency:</label>
                                    <div class="col-md-9">
                                        <input type="text" v-model="locker.	bank_locker_agency" name="Name of the Bank/Vault Agency" placeholder="Name of the Bank/Vault Agency:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Locker/Vault No:</label>
                                    <div class="col-md-9">
                                        <input type="text" v-model="locker.account_number" name="Locker/Vault No" placeholder="Locker/Vault No:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Address:</label>
                                    <div class="col-md-9">
                                        <input type="text" v-model="locker.address" name="Address" placeholder="Address:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Nominee Updated</label>
                                    <div class="col-md-9">
                                        <label class="checkbox-inline"><input type="radio" value="1" v-model="locker_radio"> YES</label>
                                        <label class="checkbox-inline"><input type="radio" value="0" v-model="locker_radio"> NO</label>
                                        <div v-for="(nominee,index) in locker.nominees">
                                            <input type="text" v-model="locker.nominees[index].name"><button type="button" @click="removeNominee(nominee.nominee_id, index, 'locker')" class="btn btn-default">X</button>
                                        </div>
                                        <button type="button" @click="addNominee('locker')" class="btn btn-default" v-if="locker_radio==1">Add Detail</button>
                                    </div>
                                </div>
                            </td>
                        </tr>

                        </tbody>
                    </table>

