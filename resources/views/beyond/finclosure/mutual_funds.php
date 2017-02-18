
                    <table border="1" class="table table-bordered table-responsive">
                        <tbody>
                        <tr>
                            <td>
                                <div class="text-center"><h4 class="form-heading-top"><input v-model="selected_account_type" type="radio" value="mutual_funds">&nbsp;ONLINE MUTUAL FUND INVESTMENT ACCOUNTS</h4></div>
                            </td>
                        </tr>

                        <tr v-if="selected_account_type=='mutual_funds'">
                            <td>

                                <div class="form-group">
                                    <label class="control-label col-md-3">Name of the Organisation:</label>
                                    <div class="col-md-9">
                                        <input type="text" v-model="mutual_fund.orgainsation_name" name="Name of the Organisation" placeholder="Name of the Organisation:" class="form-control">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3">Folio No/Investment Account No:</label>
                                    <div class="col-md-9">
                                        <input type="text" v-model="mutual_fund.account_number" name="Folio No/Investment Account No" placeholder="Folio No/Investment Account No:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Nominee Updated</label>
                                    <div class="col-md-9">
                                        <label class="checkbox-inline"><input type="radio" value="1" v-model="mutual_radio"> YES</label>
                                        <label class="checkbox-inline"><input type="radio" value="0" v-model="mutual_radio"> NO</label>

                                        <div v-for="(nominee,index) in mutual_fund.nominees">
                                            <input type="text" v-model="mutual_fund.nominees[index].name"><button type="button" @click="removeNominee(nominee.nominee_id, index, 'mutual')" class="btn btn-default">X</button>
                                        </div>
                                        <button type="button" @click="addNominee('mutual')" class="btn btn-default" v-if="mutual_radio==1">Add Detail</button>
                                    </div>
                                </div>
                            </td>
                        </tr>

                        </tbody>
                    </table>

