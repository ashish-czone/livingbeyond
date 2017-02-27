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
                                <!--
                                <div class="form-group">

                                        <label class="control-label col-md-3">Joint Account Holders, if any:</label>

                                        <div  class="col-md-9" v-for="(joint_account, index) in model.joint_account_holders">
                                            <input type="text" v-model="model.joint_account_holders[index].name">
                                            <button type="button" @click="removeJointAccount(joint_account.joint_account_id, index, 'demat')" class="btn btn-default">X</button>
                                        </div>

                                        <button type="button" @click="addJointAccount('demat')" class="btn btn-default">Add Detail</button>
                                    </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3">Nominee Updated</label>
                                    <div class="col-md-9">
                                        <label class="checkbox-inline"><input type="radio" value="1" v-model="demat_radio"> YES</label>
                                        <label class="checkbox-inline"><input type="radio" value="0" v-model="demat_radio"> NO</label>
                                        <div v-for="(nominee,index) in model.nominees">
                                            <input type="text" v-model="model.nominees[index].name"><button type="button" @click="removeNominee(nominee.nominee_id, index, 'demat')" class="btn btn-default">X</button>
                                        </div>
                                        <button type="button" @click="addNominee('demat')" class="btn btn-default" v-if="demat_radio==1">Add Detail</button>
                                    </div>
                                </div>
                                -->


</div>