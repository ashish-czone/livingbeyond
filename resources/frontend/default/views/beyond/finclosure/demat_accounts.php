<div v-if="model.type=='demat_account'">
                                <div class="form-group">
                                    <label class="control-label col-md-3">Depository:</label>
                                    <div class="col-md-9">
                                        <input type="text" v-model="model.depository" name="Depository" placeholder="Depository:" class="form-control">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3">Depository Participant (DP) Name:</label>
                                    <div class="col-md-9">
                                        <input type="text" v-model="model.depository_participant" name="Depository Participant (DP) Name" placeholder="Depository Participant (DP) Name:" class="form-control">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3">DP ID:</label>
                                    <div class="col-md-9">
                                        <input type="text" v-model="model.depository_participant_id" name="DP ID" placeholder="DP ID:" class="form-control">
                                    </div>
                                </div>


                                <div class="form-group">
                                    <label class="control-label col-md-3">Demat A/c No:</label>
                                    <div class="col-md-9">
                                        <input  type="text" v-model="model.account_number" name="Demat A/c No" placeholder="Demat A/c No:" class="form-control">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3">Name of the Account Holder:</label>
                                    <div class="col-md-9">
                                        <input type="text" v-model="model.holder_name" name="Name of the Account Holder" placeholder="Name of the Account Holder:" class="form-control">
                                    </div>
                                </div>
</div>