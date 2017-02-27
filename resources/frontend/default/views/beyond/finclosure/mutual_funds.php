<div v-if="model.type=='mutual_fund'">

                                <div class="form-group">
                                    <label class="control-label col-md-3">Name of the Organisation:</label>
                                    <div class="col-md-9">
                                        <input type="text" v-model="model.organisation_name" name="Name of the Organisation" placeholder="Name of the Organisation:" class="form-control">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3">Folio No/Investment Account No:</label>
                                    <div class="col-md-9">
                                        <input type="text" v-model="model.account_number" name="Folio No/Investment Account No" placeholder="Folio No/Investment Account No:" class="form-control">
                                    </div>
                                </div>
                                <!--
                                <div class="form-group">
                                    <label class="control-label col-md-3">Nominee Updated</label>
                                    <div class="col-md-9">
                                        <label class="checkbox-inline"><input type="radio" value="1" v-model="mutual_radio"> YES</label>
                                        <label class="checkbox-inline"><input type="radio" value="0" v-model="mutual_radio"> NO</label>

                                        <div v-for="(nominee,index) in model.nominees">
                                            <input type="text" v-model="model.nominees[index].name"><button type="button" @click="removeNominee(nominee.nominee_id, index, 'mutual')" class="btn btn-default">X</button>
                                        </div>
                                        <button type="button" @click="addNominee('mutual')" class="btn btn-default" v-if="mutual_radio==1">Add Detail</button>
                                    </div>
                                </div>
                                -->


</div>