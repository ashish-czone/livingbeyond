<div v-if="model.type=='locker'">
                                <div class="form-group">
                                    <label class="control-label col-md-3">Name of the Bank/Vault Agency:</label>
                                    <div class="col-md-9">
                                        <input type="text" v-model="model.bank_model_agency" name="Name of the Bank/Vault Agency" placeholder="Name of the Bank/Vault Agency:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">model/Vault No:</label>
                                    <div class="col-md-9">
                                        <input type="text" v-model="model.account_number" name="model/Vault No" placeholder="model/Vault No:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Address:</label>
                                    <div class="col-md-9">
                                        <input type="text" v-model="model.address" name="Address" placeholder="Address:" class="form-control">
                                    </div>
                                </div>
                                <!--
                                <div class="form-group">
                                    <label class="control-label col-md-3">Nominee Updated</label>
                                    <div class="col-md-9">
                                        <label class="checkbox-inline"><input type="radio" value="1" v-model="model_radio"> YES</label>
                                        <label class="checkbox-inline"><input type="radio" value="0" v-model="model_radio"> NO</label>
                                        <div v-for="(nominee,index) in model.nominees">
                                            <input type="text" v-model="model.nominees[index].name"><button type="button" @click="removeNominee(nominee.nominee_id, index, 'model')" class="btn btn-default">X</button>
                                        </div>
                                        <button type="button" @click="addNominee('model')" class="btn btn-default" v-if="model_radio==1">Add Detail</button>
                                    </div>
                                </div>
                                -->


</div>